<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>
  <style>
    .site-footer {
      background-color: #fb4a36; /* Themed footer color */
      color: #fbdac7;
      padding: 15px 0;
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      text-align: center;
      z-index: 1000;
      font-family: "Poppins", sans-serif;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
    }

    .footer-container p {
      margin: 0;
      font-size: 15px;
    }

    .footer-divider {
      color: #fdd9c9;
      font-size: 16px;
    }

    .footer-container strong {
      color: #fff;
      transition: color 0.3s ease;
    }

    .footer-container strong:hover {
      color: #fce9e2;
    }

    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        text-align: center;
        gap: 5px;
      }

      .footer-divider {
        display: none; /* Hide the divider on small screens */
      }
    }
  </style>
</head>
<body>
  <footer class="site-footer">
    <div class="footer-container">
      <p>&copy; 2025 All Rights Reserved.</p>
      <span class="footer-divider">|</span>
      <p>Authored by <strong>Sivlin Chhay</strong></p>
    </div>
  </footer>
</body>
</html>
