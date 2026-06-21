<?php
session_start();
ob_start();
include("header.php");
include("database.php");

$cart_items = [];
$cart_id = null;
$total = 0;
$gst_rate = 0.18;
$grand_total = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Fetch the cart for the user
    $cart_query = "SELECT * FROM cart_mast WHERE user_id='$user_id'";
    $cart_result = mysqli_query($conn, $cart_query);
    
    if ($cart_result) {
        $cart = mysqli_fetch_assoc($cart_result);
        if ($cart) {
            
            if (isset($_GET['cart_id'])) {
            $cart_id = $cart['cart_id'];
            
            // Fetch all products in the cart
            $cart_detail_query = "
                SELECT cd.cart_detail_id, cd.qnt, im.i_name, im.i_price, im.i_img1, im.i_id 
                FROM cart_detail cd
                JOIN item im ON cd.i_id = im.i_id
                WHERE cd.cart_id='$cart_id'
            ";
            }
            if (isset($_GET['cart_detail_id'])) {
                $cart_detail_id = $_GET['cart_detail_id'];

                // Fetch the specific cart item based on cart_detail_id
                $cart_detail_query = "
                    SELECT cd.cart_detail_id, cd.qnt, im.i_name, im.i_price, im.i_img1, im.i_id 
                    FROM cart_detail cd
                    JOIN item im ON cd.i_id = im.i_id
                    WHERE  cd.cart_detail_id='$cart_detail_id'
                ";
            }
            $cart_detail_result = mysqli_query($conn, $cart_detail_query);
            
            if ($cart_detail_result) {
                while ($cart_detail = mysqli_fetch_assoc($cart_detail_result)) {
                    $item_total = $cart_detail['i_price'] * $cart_detail['qnt'];
                    $total += $item_total;
                    $cart_items[] = $cart_detail;
                }
                $gst = $total * $gst_rate;
                $grand_total = $total + $gst;
            }
        }
    }
}

// Handle the checkout form submission
// Handle the checkout form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $payment_option = $_POST['payment_option'];

    // Fetch user details (if not already fetched)
    $user_query = "SELECT email, name FROM user_mast WHERE user_id = '$user_id'";
    $user_result = mysqli_query($conn, $user_query);
    $user = mysqli_fetch_assoc($user_result);

    $email = $user['email'];
    $name = $user['name'];

    // Save order details into the database
    $order_query = "
        INSERT INTO order_mast (user_id, order_total, gst, grand_total, shipping_address, payment_option, order_date)
        VALUES ('$user_id', '$total', '$gst', '$grand_total', '$address, $city, $state, $zip', '$payment_option', NOW())";

    if (mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn); // Get the inserted order ID

        // Insert billing details into `bill_mast`
        $billing_query = "
            INSERT INTO bill_mast (user_id, email, name, shipping_address, pincode, payment_option, total_amount, gst, grand_total)
            VALUES ('$user_id', '$email', '$name', '$address, $city, $state, $zip', '$zip', '$payment_option', '$total', '$gst', '$grand_total')";
        
        mysqli_query($conn, $billing_query);

        // Optional: Insert each cart item into an order_items table
        foreach ($cart_items as $cart_item) {
            $order_item_query = "
                INSERT INTO order_detail (order_id, i_id, quantity, price)
                VALUES ('$order_id', '{$cart_item['i_id']}', '{$cart_item['qnt']}', '{$cart_item['i_price']}')";
            mysqli_query($conn, $order_item_query);
        }

        // Clear the cart after order placement
        $clear_cart_query = "DELETE FROM cart_detail WHERE cart_id='$cart_id'";
        mysqli_query($conn, $clear_cart_query);

        // Redirect to the order history page
        header("Location: order_history.php?order_id=$order_id");
        exit();
    } else {
        echo "<p style='color: red;'>Failed to place the order: " . mysqli_error($conn) . "</p>";
    }
}

?>

<!-- Checkout Form Code here remains the same as in the original code -->



<style>
    .checkout-section {
        margin-top: 40px;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .checkout-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .checkout-title {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
    }

    .cart-summary-table, .address-payment-form {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-summary-table th, .cart-summary-table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .cart-summary-table th {
        background-color: #f8f8f8;
        font-weight: bold;
    }

    .product-image {
        width: 50px;
        height: auto;
    }

    .form-label {
        font-weight: bold;
        margin-top: 15px;
    }

    .form-input, .payment-option {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-bottom: 15px;
    }

    .address-input, .payment-option {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .checkout-button {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        font-size: 16px;
        cursor: pointer;
        border: none;
        border-radius: 4px;
    }

    .checkout-button:hover {
        background-color: #218838;
    }

    .payment-input-box {
    margin-top: 15px;
    padding: 10px;
    background-color: #f5f5f5;
    border: 1px solid #ddd;
    border-radius: 4px;
    }
</style>

<!-- Checkout Section -->
<section class="checkout-section">
    <div class="checkout-container">
        <h3 class="checkout-title">Checkout</h3>

        <?php if (count($cart_items) > 0): ?>
            <table class="cart-summary-table">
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
                    <?php foreach ($cart_items as $cart_item): ?>
                        <tr>
                            <td><img src="img/product/<?php echo $cart_item['i_img1']; ?>" alt="Product Image" class="product-image"></td>
                            <td><?php echo $cart_item['i_name']; ?></td>
                            <td>₹<?php echo $cart_item['i_price']; ?></td>
                            <td><?php echo $cart_item['qnt']; ?></td>
                            <td>₹<?php echo $cart_item['i_price'] * $cart_item['qnt']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <p><strong>Total: ₹<?php echo number_format($total, 2); ?></strong></p>
                <p>GST (18%): ₹<?php echo number_format($gst, 2); ?></p>
                <p><strong>Grand Total: ₹<?php echo number_format($grand_total, 2); ?></strong></p>
            </div>

            <!-- Address and Payment Form -->
            <form method="POST" action="" class="address-payment-form">
                <label for="address" class="form-label">Shipping Address</label>
                <form method="POST" action="">
                <input type="text" name="address" placeholder="Street Address" class="address-input" required>
                <input type="text" name="city" placeholder="City" class="address-input" required>
                <input type="text" name="state" placeholder="State" class="address-input" required>
                <input type="text" name="zip" placeholder="Zip Code" class="address-input" required>
                
                <label for="payment_option" class="form-label">Payment Option</label>
                <select name="payment_option" id="payment_option" required class="form-input" onchange="handlePaymentOptionChange()">
                    <option value="" disabled selected>Select Payment Option</option>
                    <option value="google_pay">Google Pay</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="cash_on_delivery">Cash on Delivery</option>
                </select>

                <!-- Dynamic Input Fields -->
                <div id="googlePayInput" class="payment-input-box" style="display: none;">
                    <label for="upi_id" class="form-label">UPI ID</label>
                    <input type="text" name="upi_id" id="upi_id" placeholder="Enter your UPI ID" class="form-input">
                </div>

                <div id="creditCardInput" class="payment-input-box" style="display: none;">
                    <label for="card_number" class="form-label">Card Number</label>
                    <input type="text" name="card_number" id="card_number" placeholder="Enter Card Number" class="form-input">
                    
                    <label for="expiry_date" class="form-label">Expiry Date</label>
                    <input type="text" name="expiry_date" id="expiry_date" placeholder="MM/YY" class="form-input">
                    
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="text" name="cvv" id="cvv" placeholder="CVV" class="form-input">
                </div>

                <div id="debitCardInput" class="payment-input-box" style="display: none;">
                    <label for="debit_card_number" class="form-label">Card Number</label>
                    <input type="text" name="debit_card_number" id="debit_card_number" placeholder="Enter Card Number" class="form-input">
                    
                    <label for="debit_expiry_date" class="form-label">Expiry Date</label>
                    <input type="text" name="debit_expiry_date" id="debit_expiry_date" placeholder="MM/YY" class="form-input">
                    
                    <label for="debit_cvv" class="form-label">CVV</label>
                    <input type="text" name="debit_cvv" id="debit_cvv" placeholder="CVV" class="form-input">
                </div>


                <script>
                    function handlePaymentOptionChange() {
                        const paymentOption = document.getElementById("payment_option").value;
                        const googlePayInput = document.getElementById("googlePayInput");
                        const creditCardInput = document.getElementById("creditCardInput");
                        const debitCardInput = document.getElementById("debitCardInput"); // New element

                        // Hide all input boxes initially
                        googlePayInput.style.display = "none";
                        creditCardInput.style.display = "none";
                        debitCardInput.style.display = "none";

                        // Display the relevant input box based on the selected payment option
                        if (paymentOption === "google_pay") {
                            googlePayInput.style.display = "block";
                        } else if (paymentOption === "credit_card") {
                            creditCardInput.style.display = "block";
                        } else if (paymentOption === "debit_card") { // New condition
                            debitCardInput.style.display = "block";
                        }
                    }

                    function validateForm(event) {
                        const paymentOption = document.getElementById("payment_option").value;

                        if (paymentOption === "google_pay") {
                            const upiId = document.getElementById("upi_id").value;
                            if (!upiId.includes("@")) {
                                alert("Please enter a valid UPI ID.");
                                event.preventDefault(); // Prevent form submission
                                return false;
                            }
                        } else if (paymentOption === "credit_card" || paymentOption === "debit_card") { // Shared logic
                            const cardNumber = paymentOption === "credit_card"
                                ? document.getElementById("card_number").value
                                : document.getElementById("debit_card_number").value;
                            const expiryDate = paymentOption === "credit_card"
                                ? document.getElementById("expiry_date").value
                                : document.getElementById("debit_expiry_date").value;
                            const cvv = paymentOption === "credit_card"
                                ? document.getElementById("cvv").value
                                : document.getElementById("debit_cvv").value;

                            // Validate card number (16 digits)
                            if (!/^\d{16}$/.test(cardNumber)) {
                                alert("Please enter a valid 16-digit card number.");
                                event.preventDefault();
                                return false;
                            }

                            // Validate expiry date (MM/YY format)
                            const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
                            if (!expiryRegex.test(expiryDate)) {
                                alert("Please enter a valid expiry date in MM/YY format.");
                                event.preventDefault();
                                return false;
                            }

                            // Check if the expiry date is in the past
                            const [month, year] = expiryDate.split("/");
                            const currentDate = new Date();
                            const expiryDateObj = new Date(`20${year}`, month - 1);
                            if (expiryDateObj < currentDate) {
                                alert("The card expiry date cannot be in the past.");
                                event.preventDefault();
                                return false;
                            }

                            // Validate CVV (3 digits)
                            if (!/^\d{3}$/.test(cvv)) {
                                alert("Please enter a valid 3-digit CVV.");
                                event.preventDefault();
                                return false;
                            }
                        }

                        return true; // Allow form submission if all validations pass
                    }

                    // Attach the validateForm function to the form's submit event
                    document.querySelector(".address-payment-form").addEventListener("submit", validateForm);
                </script>

                <button type="submit" class="checkout-button">Place Order</button>
            </form>

        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</section>

<?php
include("footer.php");
ob_end_flush();
?>
 