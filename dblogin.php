<?php
session_start();

// Retrieve the email and password from the form
$user_email = $_POST['email'];
$user_password = $_POST['password'];

// Establish a connection to the database
$servername = "localhost";
$username = "linproject";
$db_password = "linproject"; // Renamed this variable
$dbname = "restaurant_db";
$port = 3304;

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli($servername, $username, $db_password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the email and password match an admin or user
// Prepare the SQL query for users table
$sql_users = "SELECT * FROM users WHERE email = ? AND password = ?";
$stmt_users = $conn->prepare($sql_users);
$stmt_users->bind_param("ss", $user_email, $user_password);
$stmt_users->execute();
$result_users = $stmt_users->get_result();

// Prepare the SQL query for staff table
$sql_staff = "SELECT * FROM staff WHERE email = ? AND password = ?";
$stmt_staff = $conn->prepare($sql_staff);
$stmt_staff->bind_param("ss", $user_email, $user_password);
$stmt_staff->execute();
$result_staff = $stmt_staff->get_result();

try {
    // Check if the login details are correct for users
    if ($result_users->num_rows > 0) {
        // Store user email in session
        $_SESSION['email'] = $user_email;
        $_SESSION['userloggedin'] = true;

        echo '<script>alert("User is logged in!"); window.location.href="index.php";</script>';
        exit();
    } 
    // Check if the login details are correct for staff (admin or superadmin)
    else if ($result_staff->num_rows > 0) {
        $staff = $result_staff->fetch_assoc();
        if ($staff['role'] === 'superadmin' || $staff['role'] === 'admin') {
            // Store admin email and role in session
            $_SESSION['email'] = $user_email;
            $_SESSION['adminloggedin'] = true;
            $_SESSION['role'] = $staff['role']; // Store the role

            echo '<script>alert("Admin is logged in!"); window.location.href="admin/index.php";</script>';
            exit();
        } else {
            // If the role is not admin or superadmin, redirect to the login page with an error
            header('Location: login.php?error=not_authorized');
            exit();
        }
    } else {
        // Redirect to the login page with an error message
        header('Location: login.php?error');
        exit();
    }
} catch (Exception $e) {
    // Handle the error (e.g., log the error)
    header('Location: login.php?error');
    exit();
}

// Close the connection
$conn->close();
?>