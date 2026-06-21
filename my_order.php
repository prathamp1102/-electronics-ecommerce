<?php
session_start();
ob_start();
include("header.php");
include("database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login page if user is not logged in
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user ID

// Fetch the user's order history along with item names from item_mast
$order_query = "
    SELECT 
        o.order_id, 
        o.order_date, 
        o.grand_total, 
        o.payment_option, 
        d.order_status, 
        GROUP_CONCAT(im.i_name SEPARATOR ', ') AS i_name 
    FROM order_mast o
    LEFT JOIN order_detail d ON o.order_id = d.order_id
    LEFT JOIN item im ON d.i_id = im.i_id
    WHERE o.user_id = '$user_id'
    GROUP BY o.order_id
    ORDER BY o.order_date DESC
";
$order_result = mysqli_query($conn, $order_query);

?>

<style>
    /* General styling */
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .order-history-section {
        margin-top: 40px;
        padding: 20px;
    }

    .order-history-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .order-history-title {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
        font-weight: bold;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .order-table th,
    .order-table td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .order-table th {
        background-color: #f8f8f8;
        font-weight: bold;
        color: #555;
    }

    .order-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .order-table tr:hover {
        background-color: #f1f1f1;
    }

    .view-details-link {
        color: #007bff;
        text-decoration: none;
        font-weight: bold;
    }

    .view-details-link:hover {
        text-decoration: underline;
        color: #0056b3;
    }

    p {
        text-align: center;
        color: #666;
        font-size: 16px;
    }
</style>

<!-- Order History Section -->
<section class="order-history-section">
    <div class="order-history-container">
        <h3 class="order-history-title">My Orders</h3>

        <?php if (mysqli_num_rows($order_result) > 0): ?>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Items</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment Option</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($order_result)): ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['i_name']); ?></td>
                            <td><?php echo date("d M Y, h:i A", strtotime($order['order_date'])); ?></td>
                            <td>₹<?php echo number_format($order['grand_total'], 2); ?></td>
                            <td><?php echo ucfirst(str_replace("_", " ", $order['payment_option'])); ?></td>
                            <td><?php echo ucfirst($order['order_status'] ?? "Pending"); ?></td>
                            <td>
                                <a href="order_details.php?order_id=<?php echo $order['order_id']; ?>" class="view-details-link">View Details</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have not placed any orders yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php
include("footer.php");
ob_end_flush();
?>
