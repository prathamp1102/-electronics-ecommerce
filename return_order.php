<?php
session_start();
include("database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    echo "Order ID: " . htmlspecialchars($order_id);
} 
else {
    echo "No order ID received.";
}

if ($order_id) {
    $query = "SELECT * FROM order_mast WHERE order_id = '$order_id' AND user_id = '$user_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $update_query = "UPDATE order_detail SET order_status = 'Return' WHERE order_id = '$order_id'";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['message'] = "Order #$order_id has been marked for return successfully.";
        } else {
            $_SESSION['error'] = "Failed to process the return. Please try again.";
        }
    } else {
        $_SESSION['error'] = "Invalid order or you do not have permission to return this order.";
    }
} else {
    $_SESSION['error'] = "No order ID provided.";
}

header("Location: order_history.php");
exit();
?>
