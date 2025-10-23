<?php
session_start();

include 'db_connection.php';
// Initialize search variable
$search = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
  $search = $conn->real_escape_string($_POST['search']);
}

?>
<?php
include 'sidebar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Staff Management</title>

  <!--poppins-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

  <link rel="stylesheet" href="assets/sidebar.css">
  <link rel="stylesheet" href="assets/admin_user.css">
  
  <style>
    /* =================== Add User Modal =================== */
#addUserModal .modal-container {
    width: 36rem;
    max-width: 90%;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

#addUserModal .modal-header {
    background: #fb7c5e;
    color: #fff;
    font-size: 1.5rem;
    font-weight: 600;
    padding: 12px;
    text-align: center;
    border-bottom: none;
    position: relative;
}

#addUserModal .modal-header h2 {
    margin: 0;
}

#addUserModal .modal-header .close-icon:hover {
    color: #ffd1c1;
    transform: scale(1.1);
}

#addUserModal .modal-content {
    padding: 18px 23px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

#addUserModal .input-group {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 5px;
}

#addUserModal .input-group .label {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 2px;
}

#addUserModal .input-group .input {
    width: 100%;
    padding: 8px;
    border-radius: 8px;
    border: 1.5px solid #f4a178;
    font-size: 14px;
    transition: all 0.3s ease;
}

#addUserModal .input-group .input:focus {
    border-color: #fb4a36;
    box-shadow: 0 0 0 2px rgba(251, 74, 54, 0.15);
    outline: none;
}

#addUserModal .input-group select.input {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 40px;
}

#addUserModal .toggle-password {
    position: absolute;
    right: 12px;
    top: 43px;
    font-size: 16px;
    color: #888;
    cursor: pointer;
    background: none;
    border: none;
    z-index: 2;
}

#addUserModal .toggle-password:hover {
    color: #fb4a36;
}

#addUserModal .input-group .input[type="password"] {
    padding-right: 40px;
}

#addUserModal .modal-footer {
    padding: 18px 24px;
    background: #fff;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    border-top: 1px solid #eee;
}

#addUserModal .modal-footer .button {
    padding: 10px 20px;
    font-size: 15px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

#addUserModal .modal-footer .button.cancel {
    background: #fbdac7;
    color: #fb4a36;
    border: 2px solid #fbdac7;
}

#addUserModal .modal-footer .button.cancel:hover {
    background: #fb4a36;
    color: #fff;
}

#addUserModal .modal-footer .button:not(.cancel) {
    background: #fb4a36;
    color: #fff;
}

#addUserModal .modal-footer .button:not(.cancel):hover {
    background: #fb7c5e;
    color: #fff;
    box-shadow: 0 4px 10px rgba(251, 74, 54, 0.3);
}

/* Responsive */
@media (max-width: 767px) {
    #addUserModal .modal-container {
        width: 95%;
    }
    
    #addUserModal .modal-content {
        padding: 15px;
    }
    
    #addUserModal .input-group {
        margin-bottom: 8px;
    }
}


/* =================== Edit User Modal =================== */
#editUserModal .modal-container {
    width: 38rem;
    max-width: 90%;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

#editUserModal .modal-header {
    background: linear-gradient(90deg, #fb7c5e, #fb4a36);
    color: #fff;
    font-size: 1.5rem;
    font-weight: 600;
    padding: 14px;
    text-align: center;
    border-bottom: none;
    position: relative;
}

#editUserModal .modal-header h2 {
    margin: 0;
}

#editUserModal .modal-header .close-icon {
    position: absolute;
    top: 12px;
    right: 16px;
    font-size: 28px;
    cursor: pointer;
    transition: all 0.3s ease;
}
#editUserModal .modal-header .close-icon:hover {
    color: #ffd1c1;
    transform: scale(1.1);
}

#editUserModal .modal-content {
    padding: 20px 25px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

#editUserModal .input-group {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 8px;
}

#editUserModal .input-group .label {
    font-size: 14px;
    font-weight: 500;
    color: #333;
    margin-bottom: 2px;
}

#editUserModal .input-group .input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1.5px solid #f4a178;
    font-size: 14px;
    transition: all 0.3s ease;
}

#editUserModal .input-group .input:focus {
    border-color: #fb4a36;
    box-shadow: 0 0 0 2px rgba(251, 74, 54, 0.15);
    outline: none;
}

#editUserModal .input-group .input[readonly] {
    background-color: #f9f9f9;
    cursor: not-allowed;
    color: #777;
}

#editUserModal .toggle-password {
    position: absolute;
    right: 12px;
    top: 43px;
    font-size: 16px;
    color: #888;
    cursor: pointer;
    background: none;
    border: none;
}

#editUserModal .toggle-password:hover {
    color: #fb4a36;
}

#editUserModal .input-group .input[type="password"] {
    padding-right: 40px;
}

#editUserModal .modal-footer {
    padding: 18px 24px;
    background: #fff;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

#editUserModal .modal-footer .button {
    padding: 10px 22px;
    font-size: 15px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

#editUserModal .modal-footer .button.cancel {
    background: #fbdac7;
    color: #fb4a36;
    border: 2px solid #fbdac7;
}

#editUserModal .modal-footer .button.cancel:hover {
    background: #fb4a36;
    color: #fff;
}

#editUserModal .modal-footer .button:not(.cancel) {
    background: #fb4a36;
    color: #fff;
}

#editUserModal .modal-footer .button:not(.cancel):hover {
    background: #fb7c5e;
    color: #fff;
    box-shadow: 0 4px 10px rgba(251, 74, 54, 0.3);
}

/* Responsive */
@media (max-width: 767px) {
    #editUserModal .modal-container {
        width: 95%;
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
      <h2><i class="fas fa-users"></i>&nbsp;Staff List</h2>
    </div>

    <div class="actions">
      <button onclick="openaddUserModal()"><i class="fas fa-user-plus"></i> &nbsp; Add Staff</button>
      <form method="POST" id="searchForm" class="search-bar">
        <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>

    <table id="userTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Date Created</th>
          <th>Email</th>
          <th>Name</th>
          <th>Contact</th>
          <th>Role</th>
          <th>Password</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Modify the SQL query to include search functionality
        $sql = "SELECT * FROM staff";
        if (!empty($search)) {
          $sql .= " WHERE email LIKE '%$search%' OR firstName LIKE '%$search%' OR lastName LIKE '%$search%'";
        }
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {

          while ($row = $result->fetch_assoc()) {
            $passwordMasked = str_repeat('*', strlen($row['password']));
            echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['createdAt']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['firstName']} {$row['lastName']}</td>
                      <td>{$row['contact']}</td>
                      <td>{$row['role']}</td>
                      <td>
                          <span class='password-masked'>{$passwordMasked}</span>
                          <span class='password-visible' style='display: none;'>{$row['password']}</span>
                          <i class='fas fa-eye-slash toggle-password' onclick='togglePassword(this)'></i>
                      </td>
                      <td>
                          <button id='editbtn' onclick='openEditUserModal(this)' data-email='{$row['email']}' data-firstname='{$row['firstName']}' data-lastname='{$row['lastName']}' data-contact='{$row['contact']}' data-role='{$row['role']}' data-password='{$row['password']}'><i class='fas fa-edit'></i></button>
                          <button id='deletebtn' onclick=\"deleteItem('{$row['email']}')\"><i class='fas fa-trash'></i></button>
                      </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='8' style='text-align: center;'>No Users Found</td></tr>";
        }
        $conn->close();
        ?>
      </tbody>
    </table>
  </div>

  <!-- Modal for adding users -->
  <div id="addUserModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-container" style="height: 40rem;">
      <form id="addUserForm" method="POST" action="add_staffs.php">
        <div class="modal-header">
          <h2>Add Staff</h2>
          <span class="close-icon" onclick="closeaddUserModal()">&times;</span>
        </div>
        <div class="modal-content">
          <div class="input-group">
            <label for="email" class="label">Email</label>
            <input type="email" name="email" id="email" class="input" required>
          </div>

          <div class="input-group">
            <label for="firstName" class="label">First Name</label>
            <input type="text" name="firstName" id="firstName" class="input" required>
          </div>

          <div class="input-group">
            <label for="lastName" class="label">last Name</label>
            <input type="text" name="lastName" id="lastName" class="input" required>
          </div>

          <div class="input-group">
            <label for="contact" class="label">Contact</label>
            <input type="text" name="contact" id="contact" class="input" required>
          </div>

          <div class="input-group">
            <label for="role" class="label">Role</label>
            <select name="role" id="role" class="input" required>
              <option value="">Role</option>
              <option value="admin">Admin</option>
              <option value="superadmin">Super Admin</option>
              <option value="delivery boy">Delivery Boy</option>
              <option value="waiter">Waiter</option>
            </select>
          </div>

          <div class="input-group">
            <label for="password" class="label">Password</label>
            <input type="password" name="password" id="Password" class="input" required>
            <span class="toggle-password" onclick="togglePasswordVisibility()">
              <i class="fas fa-eye-slash" id="passwordIcon"></i>
            </span>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="button" onclick="closeaddUserModal()">Cancel</button>
          <button type="submit" class="button">Save</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal for editing users -->
  <div id="editUserModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-container">
      <form id="editUserForm" method="POST" action="edit_staffs.php">
        <div class="modal-header">
          <h2>Edit User</h2>
          <span class="close-icon" onclick="closeEditUserModal()">&times;</span>
        </div>
        <div class="modal-content">
          <div class="input-group">
             <label for="editEmail" class="label">Email</label>
            <input type="email" name="email" id="editEmail" class="input" required readonly>
          </div>

          <div class="input-group">
            <label for="editFirstName" class="label">First Name</label>
            <input type="text" name="firstName" id="editFirstName" class="input" required>
          </div>

          <div class="input-group">
            <label for="editLastName" class="label">Last Name</label>
            <input type="text" name="lastName" id="editLastName" class="input" required>
          </div>

          <div class="input-group">
            <label for="editContact" class="label">Contact</label>
            <input type="text" name="contact" id="editContact" class="input" required>
          </div>

          <div class="input-group">
            <label for="editRole" class="label">Role</label>
            <select name="role" id="editRole" class="input" required>
              <option value="">Role</option>
              <option value="admin">Admin</option>
              <option value="superadmin">Super Admin</option>
              <option value="delivery boy">Delivery Boy</option>
            </select>
          </div>

          <div class="input-group">
            <label for="editPassword" class="label">Password</label>
            <input type="password" name="password" id="editPassword" class="input" required>
            <span class="toggle-password" onclick="toggleEditPasswordVisibility()">
              <i class="fas fa-eye-slash" id="editPasswordIcon"></i>
            </span>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="button" onclick="closeEditUserModal()">Cancel</button>
          <button type="submit" class="button">Save</button>
        </div>
      </form>
    </div>
  </div>
  <?php
    include_once ('footer.php');
    ?>
  <script src="assets/sidebar.js" defer></script>
  <script>
    const modal = document.querySelector('.modal');
    const buttons = document.querySelectorAll('.toggleButton');

    buttons.forEach(button => {
      button.addEventListener('click', () => {
        modal.classList.toggle('open');
      });
    });

    function togglePassword(element) {
      const passwordMasked = element.previousElementSibling.previousElementSibling;
      const passwordVisible = element.previousElementSibling;
      if (passwordMasked.style.display === 'none') {
        passwordMasked.style.display = 'inline';
        passwordVisible.style.display = 'none';
        element.classList.remove('fa-eye');
        element.classList.add('fa-eye-slash');
      } else {
        passwordMasked.style.display = 'none';
        passwordVisible.style.display = 'inline';
        element.classList.remove('fa-eye-slash');
        element.classList.add('fa-eye');
      }
    }

    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('Password');
      const passwordIcon = document.getElementById('passwordIcon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
      } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
      }
    }


    function openModal() {
      document.getElementById('addUserModal').classList.add('open');
    }

    function closeModal() {
      document.getElementById('addUserModal').classList.remove('open');
    }

    function openaddUserModal() {
      document.getElementById('addUserModal').classList.add('open');
    }

    function closeaddUserModal() {
      document.getElementById('addUserModal').classList.remove('open');
    }

    document.addEventListener('DOMContentLoaded', function() {
      const searchInput = document.querySelector('input[name="search"]');

      searchInput.addEventListener('keyup', function() {
        const searchQuery = searchInput.value;
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'search_staffs.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
          if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
            const response = xhr.responseText;
            document.querySelector('#userTable tbody').innerHTML = response;
          }
        };
        xhr.send('search=' + encodeURIComponent(searchQuery));
      });
    });

    function deleteItem(email) {
      if (confirm('Are you sure you want to delete this User?')) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "delete_staffs.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
          if (xhr.readyState == 4 && xhr.status == 200) {
            location.reload();
          }
        };
        xhr.send("email=" + encodeURIComponent(email));
      }
    }

    function toggleEditPasswordVisibility() {
      const passwordField = document.getElementById('editPassword');
      const passwordIcon = document.getElementById('editPasswordIcon');
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
      } else {
        passwordField.type = 'password';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
      }
    }


    function openModal() {
      document.getElementById('editUserModal').classList.add('open');
    }

    function closeModal() {
      document.getElementById('editUserModal').classList.remove('open');
    }


    function openEditUserModal(button) {
      // Get user data from data attributes
      const email = button.getAttribute('data-email');
      const firstName = button.getAttribute('data-firstname');
      const lastName = button.getAttribute('data-lastname');
      const contact = button.getAttribute('data-contact');
      const role = button.getAttribute('data-role');
      const password = button.getAttribute('data-password');

      // Set the values in the editUserForm
      document.getElementById('editEmail').value = email;
      document.getElementById('editFirstName').value = firstName;
      document.getElementById('editLastName').value = lastName;
      document.getElementById('editContact').value = contact;
      document.getElementById('editRole').value = role;
      document.getElementById('editPassword').value = password;

      // Open the modal
      document.getElementById('editUserModal').classList.add('open');
    }


    function closeEditUserModal() {
      document.getElementById('editUserModal').classList.remove('open');
    }
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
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