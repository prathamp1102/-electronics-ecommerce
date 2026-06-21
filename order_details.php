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

// Check if the order ID is provided
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo "<p style='color: red; text-align: center;'>Invalid Order ID.</p>";
    include("footer.php");
    ob_end_flush();
    exit();
}

$order_id = $_GET['order_id'];

// Fetch the order details
$order_query = "SELECT * FROM order_mast WHERE order_id='$order_id' AND user_id='$user_id'";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

if (!$order) {
    echo "<p style='color: red; text-align: center;'>Order not found or you do not have permission to view it.</p>";
    include("footer.php");
    ob_end_flush();
    exit();
}

// Fetch the items in the order
$order_items_query = "
    SELECT od.quantity, od.price, im.i_name, im.i_img1 
    FROM order_detail od 
    JOIN item im ON od.i_id = im.i_id 
    WHERE od.order_id='$order_id'
";
$order_items_result = mysqli_query($conn, $order_items_query);

?>

<style>
    .order-details-section {
        margin-top: 40px;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .order-details-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .order-details-title {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
    }

    .personal-details, .order-items {
        margin-top: 20px;
    }

    .personal-details p {
        margin: 5px 0;
    }

    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .order-items-table th, .order-items-table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .order-items-table th {
        background-color: #f8f8f8;
        font-weight: bold;
    }

    .product-image {
        width: 50px;
        height: auto;
    }
</style>

<!-- Order Details Section -->
<section class="order-details-section">
    <div class="order-details-container">
        <h3 class="order-details-title">Order Details</h3>

        <!-- Personal Details -->
        <div class="personal-details">
            <h4>Personal Details</h4>
            <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
            <p><strong>Order Date:</strong> <?php echo date("d M Y, h:i A", strtotime($order['order_date'])); ?></p>
            <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
            <p><strong>Payment Option:</strong> <?php echo ucfirst(str_replace("_", " ", $order['payment_option'])); ?></p>     
        </div>

        <!-- Order Items -->
        <div class="order-items">
            <h4>Ordered Items</h4>
            <?php if (mysqli_num_rows($order_items_result) > 0): ?>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = mysqli_fetch_assoc($order_items_result)): ?>
                            <tr>
                                <td><img src="img/product/<?php echo $item['i_img1']; ?>" alt="Product Image" class="product-image"></td>
                                <td><?php echo $item['i_name']; ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No items found in this order.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include("footer.php");
ob_end_flush();
?>