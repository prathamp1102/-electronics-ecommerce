<?php
session_start();
include("header.php");
include("database.php");

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Fetch order details
    $order_query = "SELECT * FROM order_mast WHERE order_id='$order_id'";
    $order_result = mysqli_query($conn, $order_query);
    $order_detail = mysqli_fetch_assoc($order_result);

    if ($order_detail) {
        // Fetch order items
        $order_detail_query = "
            SELECT oi.*, im.i_name, im.i_img1, oi.quantity
            FROM order_detail oi
            JOIN item im ON oi.i_id = im.i_id
            WHERE oi.order_id='$order_id'
        ";
        $order_detail_result = mysqli_query($conn, $order_detail_query);

        // Initialize grand total calculation
        $overall_grand_total = 0;

        // Loop through each item to calculate grand total including GST
        while ($order_item = mysqli_fetch_assoc($order_detail_result)) {
            $item_total = $order_item['price'] * $order_item['quantity'];
            $item_gst = $item_total * 0.18; // 18% GST
            $item_grand_total = $item_total + $item_gst;
            $overall_grand_total += $item_grand_total;

            // Update grand total for each item in order_detail table
            $update_item_query = "
                UPDATE order_detail 
                SET grand_total = '$item_grand_total' 
                WHERE order_id = '$order_id' AND i_id = '{$order_item['i_id']}'
            ";
            mysqli_query($conn, $update_item_query);
        }

        // Update the grand total in the order_mast table
        $update_query = "UPDATE order_mast SET grand_total='$overall_grand_total' WHERE order_id='$order_id'";
        mysqli_query($conn, $update_query);

        // Display order details
        ?>

        <!-- Order History Section -->
        <section class="order-history-section">
            <div class="order-history-container">
                <h3 class="order-history-title">Your Order Details</h3>
                <div class="order-summary">
                    <p><strong>Order ID:</strong> <?php echo $order_detail['order_id']; ?></p>
                    <p><strong>Total Amount:</strong> ₹<?php echo $order_detail['order_total']; ?></p>
                    <p><strong>GST (18%):</strong> ₹<?php echo $order_detail['gst']; ?></p>
                    <p><strong>Grand Total:</strong> ₹<?php echo number_format($overall_grand_total, 2); ?></p>
                    <p><strong>Shipping Address:</strong> <?php echo $order_detail['shipping_address']; ?></p>
                    <p><strong>Payment Option:</strong> <?php echo ucfirst(str_replace('_', ' ', $order_detail['payment_option'])); ?></p>
                </div>

                <h4 class="order-items-title">Order Items:</h4>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Grand Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset the result pointer and loop through items to display them
                        mysqli_data_seek($order_detail_result, 0);
                        while ($order_item = mysqli_fetch_assoc($order_detail_result)): 
                            $item_total = $order_item['price'] * $order_item['quantity'];
                            $item_gst = $item_total * 0.18; // 18% GST
                            $item_grand_total = $item_total + $item_gst;
                        ?>
                            <tr>
                                <td><img src="img/product/<?php echo $order_item['i_img1']; ?>" alt="Product Image" class="product-image"></td>
                                <td><?php echo $order_item['i_name']; ?></td>
                                <td>₹<?php echo number_format($order_item['price'], 2); ?></td>
                                <td><?php echo $order_item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item_grand_total, 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- Display overall grand total -->
                <div class="overall-grand-total">
                    <p><strong>Overall Grand Total:</strong> ₹<?php echo number_format($overall_grand_total, 2); ?></p>
                </div>
            </div>
        </section>

        <?php
    } else {
        echo "<p>Order not found.</p>";
    }
} else {
    echo "<p>No order ID provided.</p>";
}

include("footer.php");
?>

<style>
    /* General Section Styling */
    .order-history-section {
        padding: 40px 20px;
        background-color: #f8f8f8;
        font-family: Arial, sans-serif;
    }

    .order-history-container {
        max-width: 900px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .order-history-title {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-bottom: 20px;
    }

    /* Order Summary Styling */
    .order-summary {
        margin-top: 20px;
    }

    .order-summary p {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
        margin-bottom: 10px;
    }

    .order-summary strong {
        color: #333;
    }

    /* Order Items Table Styling */
    .order-items-title {
        font-size: 22px;
        font-weight: bold;
        color: #333;
        margin-top: 30px;
    }

    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .order-items-table th,
    .order-items-table td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .order-items-table th {
        background-color: #f0f0f0;
        font-weight: bold;
        color: #444;
    }

    .order-items-table td img {
        width: 60px;
        height: auto;
        border-radius: 4px;
    }

    .order-items-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .order-items-table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Overall Grand Total Styling */
    .overall-grand-total {
        margin-top: 20px;
        text-align: right;
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    /* Mobile Responsive Design */
    @media (max-width: 768px) {
        .order-history-container {
            padding: 20px;
        }

        .order-items-table th, .order-items-table td {
            font-size: 14px;
            padding: 8px;
        }

        .order-items-table td img {
            width: 50px;
        }

        .overall-grand-total {
            font-size: 16px;
        }
    }
</style>