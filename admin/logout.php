<?php
session_start();

// Handle actual logout
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout Confirmation</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #fef0e8, #ffe6d9);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .logout-modal {
            background: #fff;
            padding: 40px 50px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 400px;
            width: 90%;
            position: relative;
            animation: slideFade 0.4s ease forwards;
            border: 2px solid #fb4a36;
        }

        .logout-modal::before {
            content: "⚠️";
            font-size: 50px;
            display: block;
            margin-bottom: 15px;
            color: #fb4a36;
        }

        .logout-modal h2 {
            color: #fb4a36;
            margin-bottom: 10px;
            font-size: 24px;
            font-weight: 600;
        }

        .logout-modal p {
            color: #555;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.4;
        }

        .logout-modal .buttons {
             display: flex;
            justify-content: center;
            gap: 15px;
        }

        .logout-modal button {
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 500;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .btn-logout {
            background: linear-gradient(135deg, #fb4a36, #ff6f4d);
            color: #fff;
        }

        .btn-logout:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(251,74,54,0.3);
        }

        .btn-cancel {
            background: #fef0e8;
            color: #fb4a36;
            border: 2px solid #fb4a36;
        }

        .btn-cancel:hover {
            background: #fb4a36;
            color: #fff;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(251,74,54,0.2);
        }

        @keyframes slideFade {
            from { opacity: 0; transform: translateY(-30px) scale(0.9); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Small floating glow animation for modal */
        .logout-modal::after {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 18px;
            background: linear-gradient(45deg, rgba(251,74,54,0.2), rgba(255,159,128,0.2), rgba(251,74,54,0.2));
            z-index: -1;
            filter: blur(15px);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 0.8; }
        }
    </style>
</head>
<body>
    <div class="logout-modal">
        <h2>Confirm Logout</h2>
        <p>Are you sure you want to logout from your account? Make sure you have saved all your work before leaving.</p>
        <div class="buttons">
            <button class="btn-logout" onclick="confirmLogout()">Yes, Logout</button>
            <button class="btn-cancel" onclick="cancelLogout()">Cancel</button>
        </div>
    </div>

    <script>
        function confirmLogout() {
            window.location.href = "<?php echo $_SERVER['PHP_SELF']; ?>?logout=true";
        }

        function cancelLogout() {
            window.history.back();
        }
    </script>
</body>
</html>
