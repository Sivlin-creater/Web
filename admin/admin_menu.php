<?php
session_start();

include 'db_connection.php';
?>
<?php
include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Menu Management</title>

    <!--poppins-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="assets/sidebar.css">
    <link rel="stylesheet" href="assets/admin_menu.css">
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
            <h2><i class="fas fa-utensils"></i> Menu Management</h2>
        </div>
        <div class="modal-row">
            <div class="action-bar">
                <button onclick="openModal()"><i class="fas fa-plus"></i> &nbsp;Add New Category</button>
                <button onclick="openItemModal()"> <i class="fas fa-plus"></i> &nbsp;Add New Item</button>
                <button onclick="openViewCategoryModal()"> <i class="fas fa-eye"></i> &nbsp;View Categories</button>
                <div class="search-bar">
                    <!-- ============ Category Filter ============= -->
                    <select id="categoryFilter" onchange="filterCategories()">
                        <option value="">All Categories</option>
                        <?php
                        $sql = "SELECT catName FROM menucategory ORDER BY
                        CASE
                            WHEN catName = 'Breakfast' THEN 1
                            WHEN catName = 'Lunch' THEN 2
                            WHEN catName = 'Dinner' THEN 3
                            ELSE 4
                        END";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['catName']}'>{$row['catName']}</option>";
                        }
                        ?>
                    </select>

                    <!-- ============== Search bar =============== -->
                    <div class="search-container">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search item..." onkeyup="searchItems()">
                    </div>

                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-body-container">
                <table id="menuTable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Image</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Popular</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'db_connection.php';
                        $sql = "SELECT * FROM menuitem ORDER BY
                        CASE 
                            WHEN catName = 'Breakfast' THEN 1
                            WHEN catName = 'Lunch' THEN 2
                            WHEN catName = 'Dinner' THEN 3
                            ELSE 4
                        END, itemName ASC";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $isPopularChecked = $row['is_popular'] ? 'checked' : '';
                                echo "<tr data-category='{$row['catName']}'>
                        <td>{$row['itemName']}</td>
                        <td><img src='../uploads/{$row['image']}' alt='{$row['itemName']}' width='50'></td>
                        <td>{$row['description']}</td>
                        <td>$ {$row['price']}</td>
                        <td>{$row['catName']}</td>
                        <td>{$row['status']}</td>
                        <td>
                                <div class='toggler'>
                                    <input id='toggler-{$row['itemId']}' name='toggler-{$row['itemId']}' type='checkbox' value='1' $isPopularChecked onchange='togglePopular({$row['itemId']}, this)'>
                                    <label for='toggler-{$row['itemId']}'></label>
                                </div>
                        </td>
                        <td>
                            <div class='action-buttons'>
                                <button id='editbtn' onclick='openEditItemModal(this)' data-itemid='{$row['itemId']}' data-itemname='{$row['itemName']}' data-description='{$row['description']}' data-price='{$row['price']}' data-image='{$row['image']}' data-category='{$row['catName']}' data-status='{$row['status']}'><i class='fas fa-edit'></i></button>  
                            <button id='deletebtn' onclick=\"deleteItem('" . $row["itemId"] . "', this)\"><i class='fas fa-trash'></i></button>
                            </div>
                        </td>
                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align: center;'>No menu items found</td></tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>

    <div class="modal category-modal" id="categoryModal">
        <div class="modal-container">
            <form class="form" method="POST" action="add_category.php">
                <div class="modal-header">
                    <h2>Add New Category</h2>
                    <span class="close-icon" onclick="closeModal()">&times;</span>
                </div>
                <div class="modal-content">
                    <div class="input-group">
                        <input type="text" name="catName" id="catName" class="input" required>
                        <label for="catName" class="label">Category Name</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="button" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="button">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" id="itemModal">
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <form class="form" method="POST" action="add_item.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h2>Add New Item</h2>
                    <span class="close-icon" onclick="closeItemModal()">&times;</span>
                </div>
                <div class="modal-content">
                    <div class="input-group">
                        <input type="text" name="itemName" id="itemName" class="input" required>
                        <label for="itemName" class="label">Item Name</label>
                    </div>
                    <div class="input-group">
                        <input type="text" name="description" id="description" class="input" required>
                        <label for="description" class="label">Description</label>
                    </div>
                    <div class="input-group">
                        <select name="status" id="status" class="input" required>
                            <option value="">Status</option>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                        <label for="status" class="label">Status</label>
                    </div>

                    <div class="input-group">
                        <input type="number" name="price" id="price" class="input" required>
                        <label for="price" class="label">Price</label>
                    </div>
                    <div class="input-group">
                        <select name="catName" id="catName" class="input" required>
                            <option value="">Select Category</option>
                            <?php
                            $sql = "SELECT catName FROM menucategory ORDER BY
                            CASE
                                WHEN catName = 'Breakfast' THEN 1
                                WHEN catName = 'Lunch' THEN 2
                                WHEN catName = 'Dinner' THEN 3
                                ELSE 4
                            END";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['catName']}'>{$row['catName']}</option>";
                            }
                            ?>
                        </select>
                        <label for="catName" class="label">Category</label>
                    </div>
                    <div class="input-group">
                        <input type="file" name="image" id="image" class="input" accept="image/*" required>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="button" onclick="closeItemModal()">Cancel</button>
                    <button type="submit" class="button">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div class="modal" id="editItemModal">
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <form class="form" method="POST" action="edit_item.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h2>Edit Item</h2>
                    <span class="close-icon" onclick="closeEditItemModal()">&times;</span>
                </div>
                <div class="modal-content">
                    <input type="hidden" name="itemId" id="editItemId">
                    <input type="hidden" name="existingImage" id="editExistingImage">
                    <div class="input-group">
                        <input type="text" name="itemName" id="editItemName" class="input" required>
                        <label for="editItemName" class="label">Item Name</label>
                    </div>
                    <div class="input-group">
                        <input type="text" name="description" id="editDescription" class="input" required>
                        <label for="editDescription" class="label">Description</label>
                    </div>
                    <div class="input-group">
                        <select name="status" id="editStatus" class="input" required>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                        <label for="editStatus" class="label">Status</label>
                    </div>
                    <div class="input-group">
                        <input type="number" name="price" id="editPrice" class="input" required>
                        <label for="editPrice" class="label">Price</label>
                    </div>
                    <div class="input-group">
                        <select name="catName" id="editCatName" class="input" required>
                            <?php
                            $sql = "SELECT catName FROM menucategory ORDER BY
                            CASE
                                WHEN catName = 'Breakfast' THEN 1
                                WHEN catName = 'Lunch' THEN 2
                                WHEN catName = 'Dinner' THEN 3
                                ELSE 4
                            END";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['catName']}'>{$row['catName']}</option>";
                            }
                            ?>
                        </select>
                        <label for="editCatName" class="label">Category</label>
                    </div>

                    <div class="input-group">
                        <input type="file" name="image" id="editImage" class="input" accept="image/*">
                        <small>Leave empty if not changing</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="button" onclick="closeEditItemModal()">Cancel</button>
                    <button type="submit" class="button">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Categories Modal -->
    <div class="modal" id="viewCategoryModal">
        <div class="modal-overlay"></div>
        <div class="modal-container" style="background: #fef0e8;">
            <div class="modal-header" style=" border-bottom: 1px solid #ffc9b3">
                <h2>Categories</h2>
                <span class="close-icon" onclick="closeViewCategoryModal()">&times;</span>
            </div>
            <div class="modal-content">
                <div class="input-group">
                    <table id="categoryTable" style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT catName FROM menucategory ORDER BY
                            CASE 
                                WHEN catName = 'Breakfast' THEN 1
                                WHEN catName = 'Lunch' THEN 2
                                WHEN catName = 'Dinner' THEN 3
                                ELSE 4
                            END";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>{$row['catName']}</td>";
                                    echo "<td><button class='delete-btn' onclick=\"deleteCategory('{$row['catName']}')\"><i class='fas fa-trash'></i></button></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='2'>No categories found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #ffc9b3">
                <button type="button" class="button" onclick="closeViewCategoryModal()">Close</button>
            </div>
        </div>
    </div>

<!-- Delete Confirmation Modal It is from Trash-->
<div id="confirmModal" class="modal">
    <div class="modal-content">
        <p id="confirmText">Are you sure you want to delete this item?</p>
        <div class="modal-buttons">
            <button id="confirmYes">Yes</button>
            <button id="confirmNo">No</button>
        </div>
    </div>
</div>


    <script>
        function openViewCategoryModal() {
            document.getElementById('viewCategoryModal').classList.add('open');
        }

        function closeViewCategoryModal() {
            document.getElementById('viewCategoryModal').classList.remove('open');
        }

        function deleteCategory(catName) {
            if (confirm(`Are you sure you want to delete the category: ${catName}?`)) {
                // Perform AJAX request to delete the category from the database
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "delete_category.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        if (xhr.status === 200) {
                            alert("Category deleted successfully.");
                            // Reload the modal content or remove the row from the table
                            location.reload(); // Reload the page to reflect changes
                        } else {
                            alert("Failed to delete the category. Please try again.");
                        }
                    }
                };
                xhr.send("catName=" + encodeURIComponent(catName));
            }
        }
    </script>


    <?php
    include_once('footer.php');
    ?>
    <script>
        function togglePopular(itemId, checkbox) {
            var isPopular = checkbox.checked ? 1 : 0;

            // Create an AJAX request
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update_popular_status.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        console.log("Status updated successfully.");
                    } else {
                        console.error("Error updating status.");
                    }
                }
            };

            xhr.send("itemId=" + itemId + "&is_popular=" + isPopular);
        }
    </script>

    <script src="assets/sidebar.js" defer></script>
    <!-- // Make table header sticky when scrolling -->
    <script>
        function makeTableHeaderSticky() {
            const tableContainer = document.querySelector('.table-body-container');
            const thead = document.querySelector('#menuTable thead');
            
            if (tableContainer && thead) {
                tableContainer.addEventListener('scroll', function() {
                    const scrollTop = tableContainer.scrollTop;
                    if (scrollTop > 0) {
                        thead.style.boxShadow = '0 2px 4px rgba(0,0,0,0.1)';
                    } else {
                        thead.style.boxShadow = 'none';
                    }
                });
            }
        }

        // Call this function when page loads
        document.addEventListener('DOMContentLoaded', function() {
            makeTableHeaderSticky();
        });
    </script>
    <script>
        const modal = document.querySelector('.modal');
        const buttons = document.querySelectorAll('.toggleButton');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                modal.classList.toggle('open');
            });
        });
    </script>
    <script>
        function openModal() {
            document.getElementById('categoryModal').classList.add('open');
        }

        function closeModal() {
            document.getElementById('categoryModal').classList.remove('open');
        }

        function openItemModal() {
            document.getElementById('itemModal').classList.add('open');
        }

        function closeItemModal() {
            document.getElementById('itemModal').classList.remove('open');
        }

        function openEditItemModal(button) {
            // Get item details from data attributes
            var itemId = button.getAttribute('data-itemid');
            var itemName = button.getAttribute('data-itemname');
            var description = button.getAttribute('data-description');
            var price = button.getAttribute('data-price');
            var image = button.getAttribute('data-image');
            var category = button.getAttribute('data-category');
            var status = button.getAttribute('data-status');

            // Set the modal fields
            document.getElementById('editItemId').value = itemId;
            document.getElementById('editItemName').value = itemName;
            document.getElementById('editDescription').value = description;
            document.getElementById('editPrice').value = price;
            document.getElementById('editStatus').value = status;
            document.getElementById('editCatName').value = category;
            document.getElementById('editExistingImage').value = image; // Set the existing image name

            // Display the modal
            document.getElementById('editItemModal').classList.add('open');
        }

        function closeEditItemModal() {
            document.getElementById('editItemModal').classList.remove('open');
        }


        function filterCategories() {
            const category = document.getElementById('categoryFilter').value;
            const rows = document.querySelectorAll('#menuTable tbody tr');
            rows.forEach(row => {
                if (category === "" || row.dataset.category === category) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function editItem(itemId) {
            window.location.href = `edit_item.php?id=${itemId}`;
        }

        function deleteItem(itemId, rowElement) {
            const modal = document.getElementById('confirmModal');
            const confirmText = document.getElementById('confirmText');

            // Set the confirmation text
            confirmText.textContent = "Are you sure you want to delete this item?";

            // Show modal
            modal.classList.add('open');

            // Clone buttons to remove previous event listeners
            const yesBtnOld = document.getElementById('confirmYes');
            const noBtnOld = document.getElementById('confirmNo');

            yesBtnOld.replaceWith(yesBtnOld.cloneNode(true));
            noBtnOld.replaceWith(noBtnOld.cloneNode(true));

            const yesBtn = document.getElementById('confirmYes');
            const noBtn = document.getElementById('confirmNo');

            // When user clicks "Yes"
            yesBtn.addEventListener('click', () => {
                modal.classList.remove('open');

                fetch(`delete_item.php?id=${encodeURIComponent(itemId)}`)
                    .then(res => res.text())
                    .then(data => {
                        if (data.trim() === 'success') {
                            rowElement.closest('tr').remove();
                        } else {
                            alert('Failed to delete the item.');
                        }
                    })
                    .catch(err => alert('An error occurred.'));
            });

            // When user clicks "No"
            noBtn.addEventListener('click', () => {
                modal.classList.remove('open');
            });
        }
        function searchItems() {
    const searchValue = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#menuTable tbody tr');

    rows.forEach(row => {
        const itemName = row.querySelector('td:first-child').textContent.toLowerCase();
        if (itemName.includes(searchValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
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