<?php
session_start();
ob_start(); // Start output buffering
include("header.php");
include("database.php");

$cart_items = []; // Initialize an array to hold cart items

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Fetch the cart for the user
$cart_query = "SELECT * FROM cart_mast WHERE user_id='$user_id'";
$cart_result = mysqli_query($conn, $cart_query);

// Ensure the query executed successfully
if ($cart_result) {
    $cart = mysqli_fetch_assoc($cart_result);

    if ($cart) {
        $cart_id = $cart['cart_id'];

        // Fetch all products in the cart
        $cart_items_query = "
        SELECT cd.cart_detail_id, cd.qnt, im.i_name, im.i_price, im.i_img1, im.i_id 
        FROM cart_detail cd
        JOIN item im ON cd.i_id = im.i_id
        WHERE cd.cart_id='$cart_id'
        ";
        $cart_items_result = mysqli_query($conn, $cart_items_query);

        // Check if query was successful
        if ($cart_items_result) {
            // Initialize variables for total and GST calculation
            $total = 0;
            $gst_rate = 0.18; // 18% GST rate

            // Calculate total and GST if there are cart items
            if (mysqli_num_rows($cart_items_result) > 0) {
                while ($cart_item = mysqli_fetch_assoc($cart_items_result)) {
                    $item_total = $cart_item['i_price'] * $cart_item['qnt'];
                    $total += $item_total;

                    // Store the cart item in the array for later use
                    $cart_items[] = $cart_item;
                }
                $gst = $total * $gst_rate;
                $grand_total = $total + $gst;
            } else {
                // No items in the cart
                echo "<p>Your cart is empty.</p>";
            }
        } else {
            // Query failed, output error message
            echo "<p>Error fetching cart items: " . mysqli_error($conn) . "</p>";
        }
    } else {
        // No cart found for the user
        echo "<p>Your cart is empty.</p>";
    }
} else {
    // Cart query failed, output error message
    echo "<p>Error fetching cart: " . mysqli_error($conn) . "</p>";
}
}
// Handle update or delete operations
if (isset($_POST['update_cart'])) {
    $cart_detail_id = $_POST['cart_detail_id'];
    $new_quantity = $_POST['quantity'];

    // Update the quantity in the cart_detail table
    $update_query = "UPDATE cart_detail SET qnt='$new_quantity' WHERE cart_detail_id='$cart_detail_id'";
    if (mysqli_query($conn, $update_query)) {
        header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
        exit();
    } else {
        echo "<p style='color: red;'>Failed to update cart: " . mysqli_error($conn) . "</p>";
    }
}

if (isset($_POST['delete_item'])) {
    $cart_detail_id = $_POST['cart_detail_id'];

    // Delete the product from the cart_detail table
    $delete_query = "DELETE FROM cart_detail WHERE cart_detail_id='$cart_detail_id'";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
        exit();
    } else {
        echo "<p style='color: red;'>Failed to delete product: " . mysqli_error($conn) . "</p>";
    }
}

// Handle the "Buy All" action
if (isset($_POST['buy_all'])) {
    // Make sure to define $cart_id before using it here
    if (isset($cart_id)) {
        // Redirect to the checkout page with the cart ID
        header("Location: checkout.php?cart_id=$cart_id");
        exit();
    } else {
        echo "<p style='color: red;'>Error: Cart ID not found. Please try again.</p>";
    }
}


if (isset($_POST['buy_item'])) {
    $cart_detail_id = $_POST['cart_detail_id'];
    // Redirect to the checkout page with specific product details
    header("Location: checkout.php?cart_detail_id=$cart_detail_id");
    exit();
}

?>

<style>
   .cart-section {
        margin-top: 40px;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .cart-title {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .cart-table th, .cart-table td {
        padding: 15px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .cart-table th {
        background-color: #f8f8f8;
        font-weight: bold;
    }

    .product-image {
        width: 60px;
        height: auto;
    }
    .quantity-input {
        width: 60px;
        height: 30px;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    .update-button,
    .delete-button,
    .buy-button,
    .buy-all-button {
        padding: 6px 12px;
        font-size: 14px;
        cursor: pointer;
        color: #fff;
        border: none;
        border-radius: 4px;
    }
    .update-button {
        background-color: #28a745; /* Green */
    }
    .delete-button {
        background-color: #dc3545; /* Red */
    }
    .buy-button {
        background-color: #007bff; /* Blue */
    }
    .buy-all-button {
        padding: 10px 20px;
        font-size: 16px;
        background-color: #007bff; /* Blue */
        border: none;
        border-radius: 4px;
        color: #fff;
    }
    .update-button:hover {
        background-color: #218838;
    }
    .delete-button:hover {
        background-color: #c82333;
    }
    .buy-button:hover,
    .buy-all-button:hover {
        background-color: #0056b3;
    }
    .cart-summary {
        font-weight: bold;
        margin-top: 15px;
    }
</style>

<!-- Cart Items Section -->
<section class="cart-section">
    <div class="cart-container">
        <h3 class="cart-title">Your Cart</h3>
        <?php if (count($cart_items) > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $cart_item): ?>
                        <tr>
                            <td><img src="img/product/<?php echo $cart_item['i_img1']; ?>" alt="Product Image" class="product-image"></td>
                            <td style="width:40%;"><?php echo $cart_item['i_name']; ?></td>
                            <td>₹<?php echo $cart_item['i_price']; ?></td>
                            <td>
                                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                    <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $cart_item['qnt']; ?>" min="1" required class="quantity-input">
                                    <button type="submit" name="update_cart" class="update-button">Update</button>
                                </form>
                            </td>
                            <td>₹<?php echo $cart_item['i_price'] * $cart_item['qnt']; ?></td>
                            <td>
                                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                    <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                    <button type="submit" name="delete_item" class="delete-button">Delete</button>
                                </form>
                                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                    <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                    <button type="submit" name="buy_item" class="buy-button">Buy</button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-summary">
                <p>Total: ₹<?php echo number_format($total, 2); ?></p>
                <p>GST (18%): ₹<?php echo number_format($gst, 2); ?></p>
                <p><strong>Grand Total: ₹<?php echo number_format($grand_total, 2); ?></strong></p>
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                    <button type="submit" name="buy_all" class="buy-all-button">Buy All</button>
                </form>

            </div>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</section>

<?php
include("footer.php");
ob_end_flush(); // Flush the output buffer
?>
