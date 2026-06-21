<?php
// Start a session and check if admin is logged in
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection file
include 'database.php';

// Handle Order Operations (Update Status, Delete)
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'update_status') {
        $order_detail_id = $_POST['order_detail_id'];
        $status = $_POST['status'];
        
        // Begin Transaction
        mysqli_begin_transaction($conn);
        try {
            // Update status in order_detail
            $sql = "UPDATE order_detail SET order_status='$status' WHERE order_detail_id='$order_detail_id'";
            mysqli_query($conn, $sql);

            // Optionally update status in order_mast (if required)
            $sql = "UPDATE order_mast 
                    SET payment_option = CASE WHEN '$status' = 'Delivered' THEN 'Paid' ELSE payment_option END
                    WHERE order_id = (SELECT order_id FROM order_detail WHERE order_detail_id = '$order_detail_id')";
            mysqli_query($conn, $sql);

            // Commit Transaction
            mysqli_commit($conn);

            $message = "Order status updated successfully!";
        } catch (Exception $e) {
            // Rollback in case of error
            mysqli_rollback($conn);
            $message = "Failed to update order status: " . $e->getMessage();
        }
    }

    if ($action == 'delete') {
        $order_detail_id = $_POST['order_detail_id'];

        // Begin Transaction
        mysqli_begin_transaction($conn);
        try {
            // Get the order_id from order_detail
            $result = mysqli_query($conn, "SELECT order_id FROM order_detail WHERE order_detail_id='$order_detail_id'");
            $order = mysqli_fetch_assoc($result);
            $order_id = $order['order_id'];

            // Delete from order_detail
            $sql = "DELETE FROM order_detail WHERE order_detail_id='$order_detail_id'";
            mysqli_query($conn, $sql);

            // Check if any other order_detail rows exist for this order_id
            $result = mysqli_query($conn, "SELECT COUNT(*) AS count FROM order_detail WHERE order_id='$order_id'");
            $count = mysqli_fetch_assoc($result)['count'];

            // If no more order_detail rows exist, delete from order_mast
            if ($count == 0) {
                $sql = "DELETE FROM order_mast WHERE order_id='$order_id'";
                mysqli_query($conn, $sql);
            }

            // Commit Transaction
            mysqli_commit($conn);

            $message = "Order deleted successfully!";
        } catch (Exception $e) {
            // Rollback in case of error
            mysqli_rollback($conn);
            $message = "Failed to delete order: " . $e->getMessage();
        }
    }
}

// Fetch all orders for display
$sql = "SELECT * FROM order_detail";
$result = mysqli_query($conn, $sql);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Orders</title>
    <link rel="stylesheet" href="admin.css"> <!-- Your admin styles here -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif; /* Modern font */
            background-color: #f4f4f4; /* Light gray background */
            color: #333; /* Dark text */
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        /* Main Title */
        h1 {
            font-size: 2.5rem; /* Larger font size */
            color: #007bff; /* Blue primary color */
            margin-bottom: 1rem; /* Spacing */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        /* Subtitles */
        h2 {
            font-size: 1.8rem; /* Slightly larger */
            color: #444; /* Darker gray */
            margin: 1rem 0; /* Vertical spacing */
        }

        /* Messages */
        p {
            color: #28a745; /* Success color */
            font-weight: bold;
            text-align: center;
            margin: 10px 0; /* Spacing */
        }

        /* Form Styles */
        form {
            background-color: #fff; /* White background */
            padding: 20px;
            border-radius: 12px; /* Rounded corners */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Larger shadow for depth */
            width: 100%;
            max-width: 800px; /* Increased max width for form */
            display: flex;
            flex-direction: column; /* Stack elements vertically */
        }

        form label {
            margin-bottom: 5px;
            font-size: 1rem; /* Standard label size */
            color: #555; /* Gray text */
        }

        form input[type="text"],
        form input[type="number"],
        form select {
            width: 100%; /* Full width */
            padding: 12px; /* Increased padding */
            margin-bottom: 15px; /* Spacing */
            border: 2px solid #ccc; /* Light border */
            border-radius: 8px; /* More pronounced rounding */
            font-size: 1rem; /* Standard font size */
            transition: border-color 0.3s; /* Smooth transition */
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form select:focus {
            border-color: #007bff; /* Change border color on focus */
        }

        /* Button Styles */
        form input[type="submit"] {
            background-color: #007bff; /* Blue primary color */
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.3s; /* Smooth transition */
        }

        form input[type="submit"]:hover {
            background-color: #0056b3; /* Darker shade on hover */
            transform: scale(1.05); /* Slight scale effect */
        }

        /* Card Styles */
        .card {
            background-color: #fff; /* White background */
            border-radius: 12px; /* Rounded corners */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Card shadow */
            padding: 20px;
            margin: 20px 0;
            width: 100%;
            max-width: 600px; /* Max width for card */
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 1rem; /* Standard font size */
        }

        table th,
        table td {
            padding: 12px; /* Increased padding */
            border: 1px solid #ddd; /* Light gray border */
            text-align: center;
        }

        table th {
            background-color: #007bff; /* Blue primary color for header */
            color: #fff; /* White text for header */
            border-radius: 8px 8px 0 0; /* Rounded top corners */
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9; /* Light gray for even rows */
        }

        table tr:hover {
            background-color: #f1f1f1; /* Slightly darker on hover */
        }

        /* Button styles within the table */
        table td form {
            display: flex; /* Use flexbox for alignment */
            justify-content: center; /* Center buttons */
        }

        table td form input[type="submit"] {
            background-color: #6c757d; 
            padding: 6px 10px;
            font-size: 0.9rem; 
            margin: 0 2px;
            border-radius: 4px; 
        }

        table td form input[type="submit"]:hover {
            background-color: #5a6268; /* Darker gray on hover */
        }

        table td form input[type="submit"][value="Delete"] {
            background-color: #dc3545; /* Danger color for delete */
        }

        table td form input[type="submit"][value="Delete"]:hover {
            background-color: #c82333; /* Darker shade on hover */
        }

        .back-button {
            margin-top: 20px;
            width: 100%;
            text-align: left; /* Align button to the left */
        }

        .back-button a {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            font-size: 1rem;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .back-button a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Admin - Manage Orders</h1>

    <!-- Display message if any -->
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>

    <!-- Display Orders -->
    <h2>Orders</h2>
    <table>
        <tr>
            <th>Order Detail ID</th>
            <th>Order ID</th>
            <th>Item ID</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Grand Total</th>
            <th>Action</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['order_detail_id'] ?></td>
                <td><?= $order['order_id'] ?></td>
                <td><?= $order['i_id'] ?></td>
                <td><?= $order['quantity'] ?></td>
                <td><?= $order['price'] ?></td>
                <td><?= $order['grand_total'] ?></td>
                <td>
                    <form action="manage_order.php" method="post">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="order_detail_id" value="<?= $order['order_detail_id'] ?>">
                        <select name="status" required>
                            <option value="Pending" <?= $order['order_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Shipped" <?= $order['order_status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="Delivered" <?= $order['order_status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                        <input type="submit" value="Update Status">
                    </form>
                    </br>
                    <form action="manage_order.php" method="post">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="order_detail_id" value="<?= $order['order_detail_id'] ?>">
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure?');">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Back to Home Button -->
    <div class="back-button">
        <a href="admin_index.php">Back to Home</a>
    </div>
</body>
</html>
