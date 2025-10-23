<?php
session_start();
include 'db_connection.php';

// Initialize search variable
$search = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search = $conn->real_escape_string($_POST['search']);
}
?>
<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Top Selling Items</title>

  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

  <!-- Styles -->
  <link rel="stylesheet" href="assets/sidebar.css">
  <link rel="stylesheet" href="assets/admin_user.css">
  <style>
    /* Reports dropdown */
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
    img {
      border-radius: 5px;
    }
  </style>
</head>

<body>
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
            <li><a href="index.php"><i class="fas fa-chart-line"></i> Overview</a></li>
            <li><a href="admin_menu.php"><i class="fas fa-utensils"></i> Menu Management</a></li>
            <li><a href="admin_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="reservations.php"><i class="fas fa-calendar-alt"></i> Reservations</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li class="dropdown active">
                <a href="javascript:void(0)" class="drop-btn">
                    <i class="fas fa-file-alt"></i> Reports <i class="fas fa-caret-down caret"></i>
                </a>
                <ul class="dropdown-content">
                    <li><a href="report_top_selling.php" class="active"><i class="fas fa-hamburger"></i> Top Selling Items</a></li>
                    <li><a href="report_best_customers.php"><i class="fas fa-user-tie"></i> Best Customers</a></li>
                </ul>
            </li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="staffs.php"><i class="fas fa-users"></i> Staffs</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile Setting</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

<div class="content">
    <div class="header">
        <button id="toggleSidebar" class="toggle-button">
          <i class="fas fa-bars"></i></button>
        <h2><i class="fas fa-chart-line"></i> Top Selling Items</h2>
    </div>

    <div class="actions">
        <form method="POST" id="searchForm" class="search-bar">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
        <form method="POST" action="report_top_selling_pdf.php" style="display:inline;">
            <button type="submit" name="download_pdf"><i class="fas fa-file-pdf"></i> &nbsp; Save as PDF</button>
        </form>
    </div>

    <table id="itemsTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Price per Unit</th>
                <th>Total Sold</th>
                <th>Total Price</th>
                <th>Last Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch top selling items with total sold quantity and latest order date
            $sql = "SELECT m.itemName, m.catName, m.price, m.image, SUM(oi.quantity) AS total_sold, MAX(o.order_date) AS last_order_date
                    FROM menuitem m
                    JOIN order_items oi ON m.itemName = oi.itemName
                    JOIN orders o ON oi.order_id = o.order_id";

            if(!empty($search)){
                $sql .= " WHERE m.itemName LIKE '%$search%' OR m.catName LIKE '%$search%'";
            }

            $sql .= " GROUP BY m.itemName, m.catName, m.price, m.image
                      ORDER BY total_sold DESC";

            $result = $conn->query($sql);
            if($result->num_rows > 0){
                $counter = 1;
                while($row = $result->fetch_assoc()){
                    $total_price = $row['price'] * $row['total_sold'];
                    echo "<tr>
                        <td>{$counter}</td>
                        <td><img src='../uploads/{$row['image']}' alt='{$row['itemName']}' style='width:60px;height:60px;object-fit:cover;'></td>
                        <td>{$row['itemName']}</td>
                        <td>{$row['catName']}</td>
                        <td>$".number_format($row['price'], 2)."</td>
                        <td>{$row['total_sold']}</td>
                        <td>$".number_format($total_price, 2)."</td>
                        <td>".date('Y-m-d', strtotime($row['last_order_date']))."</td>
                    </tr>";
                    $counter++;
                }
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>No Items Found</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</div>

<script src="assets/sidebar.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>

<!-- Dropdown -->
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
