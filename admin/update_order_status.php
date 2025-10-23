<?php
session_start();
if (!isset($_SESSION['adminloggedin'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = $_POST['order_id'] ?? '';
    $orderStatus = $_POST['order_status'] ?? '';
    $cancelReason = $_POST['cancel_reason'] ?? '';

    if (empty($orderId) || empty($orderStatus)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing data']);
        exit();
    }

    if ($orderStatus === 'Cancelled' && empty(trim($cancelReason))) {
        echo json_encode(['status' => 'error', 'message' => 'Cancellation reason is required']);
        exit();
    }

    $stmt = $conn->prepare("UPDATE orders SET order_status = ?, cancel_reason = ? WHERE order_id = ?");
    $stmt->bind_param('ssi', $orderStatus, $cancelReason, $orderId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Order status updated', 'order_status' => $orderStatus, 'cancel_reason' => $cancelReason]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update order status']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
