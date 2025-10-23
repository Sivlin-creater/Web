<?php
// admin_dashboard.php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['email']) || !isset($_SESSION['password']) || 
    $_SESSION['email'] !== 'admin@gmail.com' || $_SESSION['password'] !== '123') {
    header('Location: login.php');
    exit;
}
include_once 'db_connection.php';

date_default_timezone_set('Asia/Colombo');

// Function to calculate earnings
function calculateEarnings($conn, $dateColumn, $startDate, $endDate)
{
    $query = "SELECT SUM(grand_total) AS total FROM orders WHERE $dateColumn BETWEEN ? AND ? AND payment_status = 'successful'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0; // Return 0 if null
}

// Function to calculate total orders for a given period
function calculateTotalOrders($conn, $startDate, $endDate)
{
    $query = "SELECT COUNT(*) AS total_orders FROM orders WHERE order_date BETWEEN ? AND ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $startDate, $endDate);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total_orders'] ?? 0; // Return 0 if null
}

// Function to calculate total users
function calculateTotalUsers($conn)
{
    $query = "SELECT COUNT(*) AS total_users FROM users";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total_users'] ?? 0; // Return 0 if null
}

// Function to calculate total reservations
function calculateTotalReservations($conn)
{
    $query = "SELECT COUNT(*) AS total_reservations FROM reservations";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total_reservations'] ?? 0; // Return 0 if null
}

// Function to calculate percentage change
function calculateChange($current, $previous)
{
    // Calculate percentage change
    $change = $previous ? (($current - $previous) / $previous) * 100 : 0;

    // Constrain the value between -100 and 100
    if ($change < -100) {
        return -100;
    } elseif ($change > 100) {
        return 100;
    }

    // Return the formatted change with two decimal points
    return number_format($change, 2);
}


// Get total earnings from the beginning of time to today
$totalEarning = calculateEarnings($conn, 'order_date', '1970-01-01 00:00:00', date('Y-m-d') . ' 23:59:59');

// Get earnings for today
$todaysEarning = calculateEarnings($conn, 'order_date', date('Y-m-d') . ' 00:00:00', date('Y-m-d') . ' 23:59:59');

// Get total orders for today and yesterday
$todaysOrders = calculateTotalOrders($conn, date('Y-m-d') . ' 00:00:00', date('Y-m-d') . ' 23:59:59');
$yesterdaysOrders = calculateTotalOrders($conn, date('Y-m-d', strtotime('-1 day')) . ' 00:00:00', date('Y-m-d', strtotime('-1 day')) . ' 23:59:59');

// Get total orders for the current period
$currentStartDate = '1970-01-01 00:00:00'; // Or any appropriate start date
$currentEndDate = date('Y-m-d') . ' 23:59:59';
$totalOrders = calculateTotalOrders($conn, $currentStartDate, $currentEndDate);

// Get total orders for the previous period
$previousStartDate = date('Y-m-d', strtotime('-1 month')) . ' 00:00:00';
$previousEndDate = date('Y-m-d', strtotime('-1 day')) . ' 23:59:59';
$previousTotalOrders = calculateTotalOrders($conn, $previousStartDate, $previousEndDate);

// Get total users
$totalUsers = calculateTotalUsers($conn);
$previousTotalUsers = calculateTotalUsers($conn) - 100; // Example: 50 users ago; adjust as needed

// Get total reservations
$totalReservations = calculateTotalReservations($conn);
$previousTotalReservations = calculateTotalReservations($conn) - 100;




// Calculate percentage changes
$totalEarningChange = calculateChange($totalEarning, calculateEarnings($conn, 'order_date', '1970-01-01 00:00:00', date('Y-m-d', strtotime('-1 month')) . ' 23:59:59')); // Previous month earnings
$todaysEarningChange = calculateChange($todaysEarning, calculateEarnings($conn, 'order_date', date('Y-m-d', strtotime('-1 day')) . ' 00:00:00', date('Y-m-d', strtotime('-1 day')) . ' 23:59:59')); // Previous day earnings
$totalOrdersChange = calculateChange($totalOrders, $previousTotalOrders);
$totalUsersChange = calculateChange($totalUsers, $previousTotalUsers);
$totalReservationsChange = calculateChange($totalReservations, $previousTotalReservations);
$todaysOrdersChange = calculateChange($todaysOrders, $yesterdaysOrders);

// Ensure variables are defined
$todaysOrders = isset($todaysOrders) ? $todaysOrders : 0;
$todaysOrdersChange = isset($todaysOrdersChange) ? $todaysOrdersChange : 0;
$totalEarningChange = isset($totalEarningChange) ? $totalEarningChange : 0;
$todaysEarningChange = isset($todaysEarningChange) ? $todaysEarningChange : 0;
$totalOrdersChange = isset($totalOrdersChange) ? $totalOrdersChange : 0;
$totalUsersChange = isset($totalUsersChange) ? $totalUsersChange : 0;
$totalReservationsChange = isset($totalReservationsChange) ? $totalReservationsChange : 0;

// Function to get the count of orders by status
function getOrderStatusCounts($conn)
{
    $statuses = ['Pending', 'Processing', 'On the Way', 'Completed', 'Cancelled'];
    $statusCounts = [];
    foreach ($statuses as $status) {
        $query = "SELECT COUNT(*) AS count FROM orders WHERE order_status = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param('s', $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $statusCounts[$status] = $row['count'] ?? 0; // Return 0 if null
    }
    return $statusCounts;
}

// Get the status counts
$statusCounts = getOrderStatusCounts($conn);

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!--poppins-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --sidebar-width: 280px;
            --header-height: 80px;
            --transition: all 0.3s ease;
            --card-radius: 16px;
            --shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7fb;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        .admin-body {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            position: fixed;
            height: 100vh;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: var(--shadow);
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .profile-section {
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-section img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 15px;
        }

        .profile-section .info h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .profile-section .info p {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .sidebar-menu {
            padding: 15px 0;
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .menu-item {
            padding: 14px 25px;
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            font-weight: 400;
            position: relative;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            padding-left: 30px;
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid var(--success);
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: var(--transition);
        }

        /* Header */
        .admin-header {
            background: white;
            height: var(--header-height);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            margin-right: 20px;
            color: var(--gray);
            display: none;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 10px 15px 10px 45px;
            border: 1px solid var(--light-gray);
            border-radius: 30px;
            width: 280px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .admin-user {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: bold;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
        }

        .page-title {
            margin-bottom: 25px;
            font-size: 1.8rem;
            color: var(--dark);
            font-weight: 600;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .card-content h4 {
            font-size: 0.95rem;
            color: var(--gray);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .card-content h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .card-content p {
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        .positive {
            color: #28a745;
        }

        .negative {
            color: #dc3545;
        }

        .icon-top-right {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 2.5rem;
            opacity: 0.2;
            color: inherit;
        }

        canvas {
            width: 100% !important;
            height: 70px !important;
            margin-top: 15px;
        }

        /* Table and Chart Layout */
        .table-chart {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }

        .table, .bar-chart {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .table h2, .bar-chart h2 {
            margin-bottom: 20px;
            font-size: 1.4rem;
            color: var(--dark);
            font-weight: 600;
        }

        /* Table Styles */
        .latest-orders table {
            width: 100%;
            border-collapse: collapse;
        }

        .latest-orders th, .latest-orders td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .latest-orders th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--gray);
        }

        .latest-orders tr:hover {
            background-color: #f8f9fa;
        }

        .latest-orders button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .latest-orders button:hover {
            background: var(--secondary);
        }

        /* Review Container */
        .review-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        #chartContainer, .review-chart-container {
            background: white;
            border-radius: var(--card-radius);
            padding: 25px;
            box-shadow: var(--shadow);
        }

        #chartContainer h2, .review-chart-container h2 {
            margin-bottom: 20px;
            font-size: 1.4rem;
            color: var(--dark);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .table-chart, .review-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.active {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
            }
            
            .dashboard-cards {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
            
            .search-box input {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .admin-content {
                padding: 20px;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .admin-header {
                padding: 0 20px;
            }
            
            .search-box {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .card-content h3 {
                font-size: 1.7rem;
            }
            
            .latest-orders {
                overflow-x: auto;
            }
            
            .admin-header h2 {
                font-size: 1.3rem;
            }
        }

        /* the Reports dropdown  */
        .dropdown-content {
        display: none;
        padding-left: 20px;
        }
        .dropdown.active .dropdown-content {
        display: block;
        }
        .caret {
        transition: transform 0.3s ease;
        }
        .dropdown.active .caret {
        transform: rotate(180deg);
        }
    </style>
</head>

<body class="admin-body">

    <!-- sidebar -->
    <div class="sidebar">
        <button class="close-sidebar" id="closeSidebar">&times;</button>

        <!-- Profile Section -->
        <div class="profile-section">
            <img src="../uploads/<?php echo htmlspecialchars($admin_info['profile_image']); ?>" alt="Profile Picture">
            <div class="info">
                <h3>Welcome Back!</h3>
                <p><?php echo htmlspecialchars($admin_info['firstName']) . ' ' . htmlspecialchars($admin_info['lastName']); ?></p>
            </div>
        </div>

        <!-- Navigation Items -->

        <ul>
            <li><a href="index.php" class="active"><i class="fas fa-chart-line"></i> Overview</a></li>
            <li><a href="admin_menu.php"><i class="fas fa-utensils"></i> Menu Management</a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="reservations.php"><i class="fas fa-calendar-alt"></i> Reservations</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li class="dropdown">
                <a href="javascript:void(0)" class="drop-btn">
                    <i class="fas fa-file-alt"></i> Reports <i class="fas fa-caret-down caret"></i>
                </a>
                <ul class="dropdown-content">
                    <li><a href="report_top_selling.php"><i class="fas fa-hamburger"></i> Top Selling Items</a></li>
                    <li><a href="report_best_customers.php"><i class="fas fa-user-tie"></i> Best Customers</a></li>
                </ul>
            </li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="staffs.php"><i class="fas fa-users"></i> Staffs</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile Setting</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <main class="admin-main">
        <header class="admin-header">
          <div class="header-left">
              <button id="toggleSidebar" class="sidebar-toggle">
                  <i class="fas fa-bars"></i>
              </button>
              <h2><i class="fas fa-chart-line"></i> Dashboard Overview</h2>
              <div class="header-right">
                  <div class="search-box">
                      <i class="fas fa-search"></i>
                      <input type="text" placeholder="Search...">
                  </div>
              </div>
          </div>
        </header>

        <div class="admin-content">
          <div class="dashboard-cards">
            <!-- Total Earning Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Total Earning</h4>
                    <h3>Rs <?php echo number_format($totalEarning); ?></h3>
                    <p class="<?php echo $totalEarningChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $totalEarningChange > 0 ? '▲' : '▼'; ?> <?php echo abs($totalEarningChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-dollar-sign"></i>
                <canvas id="chart1"></canvas>
            </div>

            <!-- Today's Earning Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Today's Earning</h4>
                    <h3>Rs <?php echo number_format($todaysEarning); ?></h3>
                    <p class="<?php echo $todaysEarningChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $todaysEarningChange > 0 ? '▲' : '▼'; ?> <?php echo abs($todaysEarningChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-calendar-day"></i>
                <canvas id="chart2"></canvas>
            </div>

            <!-- Total Orders Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Total Orders</h4>
                    <h3><?php echo number_format($totalOrders); ?></h3> <!-- Display total orders -->
                    <p class="<?php echo $totalOrdersChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $totalOrdersChange > 0 ? '▲' : '▼'; ?> <?php echo abs($totalOrdersChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-shopping-cart"></i>
                <canvas id="chart5"></canvas>
            </div>

            <!-- Today's Orders Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Today's Orders</h4>
                    <h3><?php echo number_format($todaysOrders); ?></h3> <!-- Display today's orders -->
                    <p class="<?php echo $todaysOrdersChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $todaysOrdersChange > 0 ? '▲' : '▼'; ?> <?php echo abs($todaysOrdersChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-calendar-day"></i>
                <canvas id="chart6"></canvas>
            </div>

            <!-- Total User Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Total Users</h4>
                    <h3><?php echo number_format($totalUsers); ?></h3> <!-- Display total users -->
                    <p class="<?php echo $totalUsersChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $totalUsersChange > 0 ? '▲' : '▼'; ?> <?php echo abs($totalUsersChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-users"></i>
                <canvas id="chart3"></canvas>
            </div>

            <!-- Reservations Card -->
            <div class="card">
                <div class="card-content">
                    <h4>Total Reservations</h4>
                    <h3><?php echo number_format($totalReservations); ?></h3> <!-- Display total reservations -->
                    <p class="<?php echo $totalReservationsChange > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $totalReservationsChange > 0 ? '▲' : '▼'; ?> <?php echo abs($totalReservationsChange); ?>%
                    </p>
                </div>
                <i class="icon-top-right icon fas fa-calendar-check"></i>
                <canvas id="chart4"></canvas>
            </div>
        </div>

        <div class="table-chart">
            <div class="table">
                <?php
                // SQL query to get the latest 5 orders
                $sql = "SELECT order_id, firstName, lastName, order_status, grand_total 
        FROM orders 
        ORDER BY order_date DESC 
        LIMIT 6";
                $result = $conn->query($sql);

                // Check if there are results
                if ($result->num_rows > 0) {
                    echo '<div class="latest-orders">';
                    echo '<h2>Latest Orders</h2>';
                    echo '<table>';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>Order ID</th>';
                    echo '<th>Customer Name</th>';
                    echo '<th>Status</th>';
                    echo '<th>Total Amount</th>';
                    echo '<th>Actions</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';

                    // Output data for each row
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row["order_id"]) . '</td>';
                        echo '<td>' . htmlspecialchars($row["firstName"] . " " . $row["lastName"]) . '</td>';
                        echo '<td>' . htmlspecialchars($row["order_status"]) . '</td>';
                        echo '<td>$ ' . htmlspecialchars($row["grand_total"]) . '</td>';
                        echo '<td>';
                        echo '<button onclick=\'viewDetails(' . $row['order_id'] . ')\'>View Details</button>';
                        echo '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo "No orders found.";
                }

                $conn->close();
                ?>

            </div>
            <div class="bar-chart">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>

        <div class="review-container">
            <div id="chartContainer">
                <h2>Earnings</h2>
                <canvas id="earningsChart"></canvas>
            </div>
            <div class="review-chart-container">
                <h2>Ratings</h2>
                <canvas id="ratingsLineChart"></canvas>
            </div>
        </div>
        </div>
    </main>
   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('fetch_earnings.php')
                .then(response => response.json())
                .then(data => {
                    const ctx = document.getElementById('earningsChart').getContext('2d');

                    const dates = data.dates;
                    const categories = data.categories;
                    const earnings = data.earnings;

                    const datasets = categories.map((category, index) => ({
                        label: category,
                        data: earnings[category],
                        fill: true,
                        borderColor: `hsl(${index * 360 / categories.length}, 70%, 50%)`,
                        backgroundColor: `hsla(${index * 360 / categories.length}, 70%, 70%, 0.5)`,
                        tension: 0.1
                    }));

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: dates,
                            datasets: datasets
                        },
                        options: {
                            scales: {
                                x: {

                                    stacked: true,
                                    title: {
                                        display: true,
                                        text: 'Date'
                                    }
                                },
                                y: {
                                    color: '#fff',
                                    stacked: true,
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Earnings'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false,
                                }
                            }
                        }
                    });
                })
                .catch(error => console.error('Error fetching data:', error));
        });
    </script>
    <script>
        function viewDetails(orderId) {
            window.location.href = 'view_order.php?orderId=' + orderId;
        }
        const chartOptions = {
            maintainAspectRatio: false,
            legend: {
                display: false,
            },
            tooltips: {
                enabled: false,
            },
            elements: {
                point: {
                    radius: 0
                },
            },
            scales: {
                xAxes: [{
                    gridLines: false,
                    scaleLabel: false,
                    ticks: {
                        display: false
                    }
                }],
                yAxes: [{
                    gridLines: false,
                    scaleLabel: false,
                    ticks: {
                        display: false,
                        suggestedMin: 0,
                        suggestedMax: 10
                    }
                }]
            }
        };

        // Total Earning Chart
        var ctx1 = document.getElementById('chart1').getContext('2d');
        new Chart(ctx1, {
            type: "line",
            data: {
                labels: [1, 2, 1, 3, 5, 4, 7],
                datasets: [{
                    backgroundColor: "rgba(101, 116, 205, 0.1)",
                    borderColor: "rgba(101, 116, 205, 0.8)",
                    borderWidth: 2,
                    data: [1, 2, 1, 3, 5, 4, 7],
                }],
            },
            options: chartOptions
        });

        // Monthly Earning Chart
        var ctx2 = document.getElementById('chart2').getContext('2d');
        new Chart(ctx2, {
            type: "line",
            data: {
                labels: [2, 3, 2, 7, 6, 4, 5],
                datasets: [{
                    backgroundColor: "rgba(253, 108, 77, 0.1)",
                    borderColor: "rgba(253, 108, 77, 0.8)",
                    borderWidth: 2,
                    data: [2, 3, 2, 7, 6, 4, 5],
                }],
            },
            options: chartOptions
        });

        // Weekly Earning Chart
        var ctx3 = document.getElementById('chart3').getContext('2d');
        new Chart(ctx3, {
            type: "line",
            data: {
                labels: [3, 5, 7, 8, 6, 3, 5],
                datasets: [{
                    backgroundColor: "rgba(60, 142, 245, 0.1)",
                    borderColor: "rgba(60, 142, 245, 0.8)",
                    borderWidth: 2,
                    data: [3, 5, 7, 8, 6, 3, 5],
                }],
            },
            options: chartOptions
        });

        // Today's Earning Chart
        var ctx4 = document.getElementById('chart4').getContext('2d');
        new Chart(ctx4, {
            type: "line",
            data: {
                labels: [3, 5, 2, 8, 7, 3, 5],
                datasets: [{
                    backgroundColor: "rgba(80, 198, 168, 0.1)",
                    borderColor: "rgba(80, 198, 168, 0.8)",
                    borderWidth: 2,
                    data: [3, 5, 2, 8, 7, 3, 5],
                }],
            },
            options: chartOptions
        });

        // Total orders Chart
        var ctx4 = document.getElementById('chart5').getContext('2d');
        new Chart(ctx4, {
            type: "line",
            data: {
                labels: [3, 5, 2, 8, 7, 3, 5],
                datasets: [{
                    backgroundColor: "rgba(54, 162, 235, 0.1)", // Soft teal
                    borderColor: "rgba(54, 162, 235, 0.8)", // Darker teal
                    borderWidth: 2,
                    data: [3, 5, 2, 8, 7, 3, 5],
                }],
            },
            options: chartOptions
        });

        // Today's order Chart
        var ctx4 = document.getElementById('chart6').getContext('2d');
        new Chart(ctx4, {
            type: "line",
            data: {
                labels: [3, 5, 2, 8, 7, 3, 5],
                datasets: [{
                    backgroundColor: "rgba(255, 99, 132, 0.1)", // Soft pink
                    borderColor: "rgba(255, 99, 132, 0.8)", // Darker pink
                    borderWidth: 2,
                    data: [3, 5, 2, 8, 7, 3, 5],
                }],
            },
            options: chartOptions
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data from PHP
            const statusCounts = <?php echo json_encode($statusCounts); ?>;

            // Prepare data
            const labels = Object.keys(statusCounts);
            const data = Object.values(statusCounts);

            // Create the bar chart
            const ctx = document.getElementById('orderStatusChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Order Statuses',
                        data: data,
                        backgroundColor: [
                            'rgba(60, 142, 245, 0.4)', // Blue
                            'rgba(101, 116, 205, 0.4)', // Purple
                            'rgba(253, 108, 77, 0.4)', // orange
                            'rgba(80, 198, 168, 0.4)', // Green
                            'rgba(255, 0, 0, 0.4)' // Light Blue
                        ],
                        borderColor: [
                            'rgba(60, 142, 245, 0.8)',
                            'rgba(101, 116, 205, 0.8)',
                            'rgba(253, 108, 77, 0.8)',
                            'rgba(80, 198, 168, 0.8)',
                            'rgbargba(255, 0, 0, 0.8)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
    <script>
        // Fetch review data from the PHP script
        fetch('fetch_reviews.php')
            .then(response => response.json())
            .then(data => {
                // Process data for Chart.js
                const labels = [...new Set(data.map(item => item.review_date))]; // Extract unique dates
                const ratings = [1, 2, 3, 4, 5]; // Rating categories
                const datasets = ratings.map(rating => {
                    return {
                        label: `${rating} Star`,
                        data: labels.map(date => {
                            const entry = data.find(item => item.review_date === date && item.rating == rating);
                            return entry ? entry.count : 0;
                        }),
                        borderColor: getColorForRating(rating),
                        backgroundColor: getColorForRating(rating, 0.2),
                        fill: false,
                        tension: 0.1
                    };
                });

                // Create the line chart
                const ctx = document.getElementById('ratingsLineChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: datasets
                    },
                    options: {
                        scales: {
                            x: {
                                beginAtZero: true
                            },
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return tooltipItem.dataset.label + ': ' + tooltipItem.raw;
                                    }
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching review data:', error));

        // Function to get color for each rating
        function getColorForRating(rating, opacity = 1) {
            const colors = {
                1: 'rgba(255, 99, 132, ',
                2: 'rgba(54, 162, 235, ',
                3: 'rgba(75, 192, 192, ',
                4: 'rgba(255, 206, 86, ',
                5: 'rgba(153, 102, 255, '
            };
            return colors[rating] + opacity + ')';
        }
    </script>

    <!-- Top Selling and Best Customers Dropdown -->
    <script>
        document.querySelectorAll('.drop-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });
    </script>

</body>
</html>