<?php
session_start();

include 'db_connection.php'; 

$statusFilter = isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '';
$searchOrderId = isset($_GET['searchOrderId']) ? $_GET['searchOrderId'] : '';

$query = "SELECT order_id, order_date, firstName, lastName, phone, grand_total, order_status, pmode, cancel_reason FROM orders";
$conditions = [];

if (!empty($statusFilter)) {
    $conditions[] = "order_status = '" . $conn->real_escape_string($statusFilter) . "'";
}

if (!empty($searchOrderId)) {
    $conditions[] = "order_id LIKE '%" . $conn->real_escape_string($searchOrderId) . "%'";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(' AND ', $conditions);
}

$query .= " ORDER BY order_id DESC";

$result = $conn->query($query);

?>
<?php
include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders</title>
    <!--poppins-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="assets/admin_orders.css">
    <style>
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

        .status-select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .status-select.status-pending {
            background: #fff3cd;
            color: #856404;
            border-color: #ffeaa7;
        }

        .status-select.status-processing {
            background: #cce7ff;
            color: #004085;
            border-color: #b3d7ff;
        }

        .status-select.status-ontheway {
            background: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }

        .status-select.status-completed {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        .status-select.status-cancelled {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .status-select:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(0,0,0,0.1);
        }
    </style>
   
</head>
<body>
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

    <div class="content">
        <div class="header">
            <button id="toggleSidebar" class="toggle-button">
                <i class="fas fa-bars"></i>
            </button>
            <h2><i class="fas fa-shopping-cart"></i> Orders</h2>
        </div>

        <div class="actions">
            <div>
            <button id="refreshButton" onclick="refreshPage()" title="Refresh">
                <i class="fas fa-sync-alt"></i>
            </button>
            </div>
            
            <div class="filter-orders">
                <select id="statusFilter" name="statusFilter" onchange="filterByStatus()">
                    <option value="">All Orders</option>
                    <option value="Pending">Pending</option>
                    <option value="On Process">Processing</option>
                    <option value="On Process">On the way </option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <input type="text" id="searchOrderId" placeholder="Search by Order ID" oninput="searchByOrderId()">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </div>

        <div class="table-container">
            <div class="table-body-container">
                <table>
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Total</th>
                        <th>Order Status</th>
                        <th>Payment Mode</th>
                        <th>Cancel Reason</th>
                        <th>Action</th>
                    </tr>
                <?php if ($result && $result->num_rows > 0){
                    while ($row = $result->fetch_assoc()){
                        $statusClass = '';
                        switch ($row['order_status']) {
                            case 'Pending':
                                $statusClass = 'status-pending';
                                break;
                            case 'Processing':
                                $statusClass = 'status-processing';
                                break;
                            case 'Completed':
                                $statusClass = 'status-completed';
                                break;
                            case 'Cancelled':
                                $statusClass = 'status-cancelled';
                                break;
                            case 'On the way':
                                $statusClass = 'status-ontheway';
                                break;
                        }
                        echo "<tr>
                            <td>" . $row['order_id'] . "</td>
                            <td>" . $row['order_date'] . "</td>
                            <td>" . $row['firstName'] . " " . $row['lastName'] . "</td>
                            <td>" . $row['phone'] . "</td>
                            <td>" . '$ ' . $row['grand_total'] . "</td>
                            <td>
                                <select onchange=\"updateOrderStatus(" . $row['order_id'] . ", this.value)\" class='status-select $statusClass'>
                                    <option value='Pending' " . ($row['order_status']=='Pending'?'selected':'') . ">Pending</option>
                                    <option value='Processing' " . ($row['order_status']=='Processing'?'selected':'') . ">Processing</option>
                                    <option value='On the way' " . ($row['order_status']=='On the way'?'selected':'') . ">On the way</option>
                                    <option value='Completed' " . ($row['order_status']=='Completed'?'selected':'') . ">Completed</option>
                                    <option value='Cancelled' " . ($row['order_status']=='Cancelled'?'selected':'') . ">Cancelled</option>
                                </select>
                            </td>
                            <td>" . $row['pmode'] . "</td>
                            <td>" . ($row['order_status'] == 'Cancelled' ? $row['cancel_reason'] : '-') . "</td>
                            <td><button id='viewbtn' onclick=\"viewOrderDetails(" . $row['order_id'] . ")\">View Details</button></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9' style='text-align: center;'>No Orders Found</td></tr>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal" id="orderDetailsModal">
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <div class="modal-header">
                <h2><i class="fas fa-receipt"></i> Order #<span id="modalOrderId"></span></h2>
                <span class="close-icon" onclick="closeOrderModal()">&times;</span>
            </div>
            <div class="modal-content">
                <div class="loading-spinner">
                    <div class="spinner"></div>
                </div>
                <div class="order-details-container" style="display: none;">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button secondary" onclick="closeOrderModal()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <?php
    include_once ('footer.php');
    ?>
    <script src="assets/sidebar.js" defer></script>
    <script>
    // Function to view order details in modal
    function viewOrderDetails(orderId) {
        // Show loading state
        document.getElementById('modalOrderId').textContent = orderId;
        document.querySelector('.order-details-container').style.display = 'none';
        document.querySelector('.loading-spinner').style.display = 'flex';
        
        document.getElementById('orderDetailsModal').classList.add('open');
        
        // Fetch order details from view_order.php with ajax parameter
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'view_order.php?orderId=' + orderId + '&ajax=true', true);
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.querySelector('.order-details-container').innerHTML = xhr.responseText;
                document.querySelector('.loading-spinner').style.display = 'none';
                document.querySelector('.order-details-container').style.display = 'block';
                
                // Set up event listeners for payment status
                const paymentStatus = document.getElementById('paymentStatus');
                if (paymentStatus) {
                    paymentStatus.addEventListener('change', function() {
                        updatePaymentStatus(orderId, this.value);
                    });
                }
            } else {
                document.querySelector('.loading-spinner').style.display = 'none';
                document.querySelector('.order-details-container').innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #fb4a36;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 16px;"></i>
                        <p>Error loading order details. Please try again.</p>
                    </div>
                `;
                document.querySelector('.order-details-container').style.display = 'block';
            }
        };
        
        xhr.onerror = function() {
            document.querySelector('.loading-spinner').style.display = 'none';
            document.querySelector('.order-details-container').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #fb4a36;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 16px;"></i>
                    <p>Error loading order details. Please try again.</p>
                </div>
            `;
            document.querySelector('.order-details-container').style.display = 'block';
        };
        
        xhr.send();
    }

    // Function to update payment status
    function updatePaymentStatus(orderId, status) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_payment_status.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                showNotification('Payment status updated successfully', 'success');
            } else {
                showNotification('Error updating payment status', 'error');
            }
        };
        
        xhr.send('order_id=' + encodeURIComponent(orderId) + '&payment_status=' + encodeURIComponent(status));
    }

    // Function to close the modal
    function closeOrderModal() {
        document.getElementById('orderDetailsModal').classList.remove('open');
    }

    // Close modal when clicking outside
    document.querySelector('.modal-overlay').addEventListener('click', closeOrderModal);

    // Function to show notification
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.padding = '12px 20px';
        notification.style.borderRadius = '8px';
        notification.style.color = 'white';
        notification.style.fontWeight = '500';
        notification.style.zIndex = '10000';
        notification.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        
        if (type === 'success') {
            notification.style.background = '#4caf50';
        } else {
            notification.style.background = '#f44336';
        }
        
        notification.textContent = message;
        document.body.appendChild(notification);
        
        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 500);
        }, 3000);
    }

    // Add CSS for spinner animation
    document.head.insertAdjacentHTML('beforeend', `
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            .loading-spinner {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 200px;
            }
            
            .spinner {
                width: 40px;
                height: 40px;
                border: 4px solid #f3f3f3;
                border-top: 4px solid #fb4a36;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
        </style>
    `);
    </script>
    <script>
        function filterByStatus() {
        var statusFilter = document.getElementById('statusFilter').value;
        var searchOrderId = document.getElementById('searchOrderId').value.trim();
        
        // Build URL with parameters
        var url = 'admin_orders.php?';
        if (statusFilter) {
            url += 'statusFilter=' + encodeURIComponent(statusFilter) + '&';
        }
        if (searchOrderId) {
            url += 'searchOrderId=' + encodeURIComponent(searchOrderId);
        }
        
        window.location.href = url;
    }

    function searchByOrderId() {
        filterByStatus(); // Call filterByStatus to update results based on search input
    }

    function refreshPage() {
        window.location.href = 'admin_orders.php'; // Reload the page
    }

    // Set the status filter select value based on the query parameter
    document.getElementById('statusFilter').value = "<?= isset($_GET['statusFilter']) ? $_GET['statusFilter'] : '' ?>";

    // Optional: Set the date filter value if you have a date filter
    if (document.getElementById('dateFilter')) {
        document.getElementById('dateFilter').value = "<?= isset($_GET['dateFilter']) ? $_GET['dateFilter'] : '' ?>";
    }

    // Set the search input value based on the query parameter
    document.getElementById('searchOrderId').value = "<?= isset($_GET['searchOrderId']) ? $_GET['searchOrderId'] : '' ?>";

    // Attach event listeners to filters
    document.getElementById('statusFilter').addEventListener('change', filterByStatus);
    if (document.getElementById('dateFilter')) {
        document.getElementById('dateFilter').addEventListener('change', filterByStatus);
    }
    document.getElementById('searchOrderId').addEventListener('input', searchByOrderId);
    document.getElementById('refreshButton').addEventListener('click', refreshPage);


    function updateOrderStatus(orderId, status) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'update_order_status.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showNotification('Order status updated to ' + status, 'success');
                    // Update the select class to reflect new status
                    const selectElement = document.querySelector(`select[onchange="updateOrderStatus(${orderId}, this.value)"]`);
                    if (selectElement) {
                        // Remove all status classes
                        selectElement.classList.remove('status-pending', 'status-processing', 'status-ontheway', 'status-completed', 'status-cancelled');
                        // Add new status class
                        selectElement.classList.add('status-' + status.toLowerCase().replace(' ', ''));
                    }
                } else {
                    showNotification(response.message || 'Error updating order status', 'error');
                    // Reload page to reset status
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                }
            } else {
                showNotification('Error updating order status', 'error');
                // Reload page to reset status
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        };
        
        xhr.onerror = function() {
            showNotification('Network error occurred', 'error');
            // Reload page to reset status
            setTimeout(() => {
                location.reload();
            }, 1500);
        };
        
        xhr.send('order_id=' + encodeURIComponent(orderId) + '&order_status=' + encodeURIComponent(status));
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