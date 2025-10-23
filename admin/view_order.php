<?php
session_start();
if (!isset($_SESSION['adminloggedin'])) {
  header("Location: ../login.php");
  exit();
}

include 'db_connection.php';
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : '';

if ($orderId) {
  $orderQuery = "SELECT * FROM orders WHERE order_id = ?";
  $stmt = $conn->prepare($orderQuery);
  $stmt->bind_param('i', $orderId);
  $stmt->execute();
  $orderResult = $stmt->get_result();
  $order = $orderResult->fetch_assoc();

  $itemsQuery = "SELECT itemName, quantity, price, total_price, image FROM order_items WHERE order_id = ?";
  $stmt = $conn->prepare($itemsQuery);
  $stmt->bind_param('i', $orderId);
  $stmt->execute();
  $itemsResult = $stmt->get_result();
} else {
  echo "Invalid order ID.";
  exit();
}
$paymentMode = $order['pmode'] ?? 'takeaway'; // Default to 'takeaway' if not set
$deliveryFee = ($paymentMode === 'takeaway') ? 0 : 130;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Orders</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <link rel="stylesheet" href="admin_orders.css">
  <link rel="stylesheet" href="view_order.css">
</head>

<body class="p-4">

  <div class="container">
    <h3 class="mb-4">Order #<?php echo $order['order_id']; ?> Details</h3>

    <!-- Order Info -->
    <div class="order-summary mb-4">
      <h4 class="mt-2">Order Summary</h4>
      <hr>
      <div class="summary-details">
        <p><strong>Date:</strong></p>
        <p><?php echo $order['order_date']; ?></p>
      </div>
      <div class="summary-details">
        <p><strong>Subtotal:</strong></p>
        <p>$ <?php echo number_format($order['sub_total'], 2); ?></p>
      </div>
      <div class="summary-details">
        <p><strong>Delivery Fee:</strong></p>
        <p>$ <?php echo number_format($deliveryFee, 2); ?></p>
      </div>
      <div class="summary-details">
        <p><strong>Total:</strong></p>
        <p>$ <?php echo number_format($order['grand_total'], 2); ?></p>
      </div>
      <div class="summary-details">
        <p><strong>Payment Mode:</strong></p>
        <p><?php echo ucfirst($order['pmode']); ?></p>
      </div>
      <div class="summary-details">
        <p><strong>Payment Status:</strong></p>
        <select class="form-select" id="paymentStatus" name="payment_status">
          <option value="Pending" <?php if ($order['payment_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
          <option value="Successful" <?php if ($order['payment_status'] == 'Successful') echo 'selected'; ?>>Successful</option>
          <option value="Rejected" <?php if ($order['payment_status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
        </select>
      </div>
    </div>

    <!-- Ordered Items -->
    <div class="mb-4">
      <h4 class="mt-2">Ordered Items</h4>
      <hr>
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Item</th>
            <th>Image</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($item = $itemsResult->fetch_assoc()) { ?>
            <tr>
              <td><?php echo $item['itemName']; ?></td>
              <td><img src="../uploads/<?php echo $item['image']; ?>" width="50"></td>
              <td><?php echo $item['quantity']; ?></td>
              <td>$ <?php echo number_format($item['price'], 2); ?></td>
              <td>$ <?php echo number_format($item['total_price'], 2); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Customer Info -->
    <div class="customer mb-4">
      <h4 class="mt-2">Customer Details</h4>
      <hr>
      <div class="customer-details">
        <div class="summary-details">
          <p><strong>Name:</strong></p>
          <p><?php echo $order['firstName'] . ' ' . $order['lastName']; ?></p>
        </div>
        <div class="summary-details">
          <p><strong>Email:</strong></p>
          <p><?php echo $order['email']; ?></p>
        </div>
        <div class="summary-details">
          <p><strong>Phone:</strong></p>
          <p><?php echo $order['phone']; ?></p>
        </div>
        <div class="summary-details">
          <p><strong>Address:</strong></p>
          <p><?php echo $order['address']; ?></p>
        </div>
        <div class="summary-details">
          <p><strong>Order Note:</strong></p>
          <p><?php echo $order['note']; ?></p>
        </div>
      </div>
    </div>

  </div>

  <script>
    document.getElementById('paymentStatus').addEventListener('change', function() {
      var paymentStatus = this.value;
      var orderId = <?php echo $order['order_id']; ?>;

      var xhr = new XMLHttpRequest();
      xhr.open('POST', 'update_payment_status.php', true);
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.onload = function() {
        if (xhr.status === 200) {
          alert('Payment status updated successfully');
        }
      };
      xhr.send('order_id=' + encodeURIComponent(orderId) + '&payment_status=' + encodeURIComponent(paymentStatus));
    });
  </script>

</body>
</html>