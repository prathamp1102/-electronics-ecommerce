<?php
session_start();
include("database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user_id is set
    if (!isset($_SESSION['user_id'])) {
        //echo "User is not logged in.";
        header("Location: login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $i_id = $_POST['i_id'];

    // Sanitize the inputs (basic example)
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $i_id = mysqli_real_escape_string($conn, $i_id);

    if (isset($_POST['add_to_cart'])) {
        // Check if the user already has an open cart
        $query = "SELECT * FROM cart_mast WHERE user_id='$user_id'";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            echo "Error fetching cart: " . mysqli_error($conn);
            exit();
        }

        if (mysqli_num_rows($result) == 0) {
            // No cart exists for this user, create a new one
            $insert_cart = "INSERT INTO cart_mast (user_id) VALUES ('$user_id')";
            if (mysqli_query($conn, $insert_cart)) {
                $cart_id = mysqli_insert_id($conn);
            } else {
                echo "Error creating cart: " . mysqli_error($conn);
                exit();
            }
        } else {
            // Cart exists, fetch the cart ID
            $cart = mysqli_fetch_assoc($result);
            $cart_id = $cart['cart_id'];
        }

        // Check if the product is already in the cart
        $check_product_in_cart = "SELECT * FROM cart_detail WHERE cart_id='$cart_id' AND i_id='$i_id'";
        $result = mysqli_query($conn, $check_product_in_cart);

        if (!$result) {
            echo "Error checking product in cart: " . mysqli_error($conn);
            exit();
        }

        if (mysqli_num_rows($result) > 0) {
            // If the product with the specified size is already in the cart, increase the quantity
            $update_quantity = "UPDATE cart_detail SET qnt = qnt + 1 WHERE cart_id='$cart_id' AND i_id='$i_id'";
            if (!mysqli_query($conn, $update_quantity)) {
                echo "Error updating quantity: " . mysqli_error($conn);
                exit();
            }
        } else {
            // If not, add the product to the cart
            $insert_product = "INSERT INTO cart_detail (cart_id, i_id, qnt) VALUES ('$cart_id', '$i_id', 1)";
            if (!mysqli_query($conn, $insert_product)) {
                echo "Error adding product to cart: " . mysqli_error($conn);
                exit();
            }
        }

        header("Location: cart.php?i_id=$i_id&status=added");
        exit();
    } elseif (isset($_POST['buy_now'])) {
        // Handle the buy now logic here
        // Create or fetch the cart
        $query = "SELECT * FROM cart_mast WHERE user_id='$user_id'";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            echo "Error fetching cart: " . mysqli_error($conn);
            exit();
        }

        if (mysqli_num_rows($result) == 0) {
            // No cart exists for this user, create a new one
            $insert_cart = "INSERT INTO cart_mast (user_id) VALUES ('$user_id')";
            if (mysqli_query($conn, $insert_cart)) {
                $cart_id = mysqli_insert_id($conn);
            } else {
                echo "Error creating cart: " . mysqli_error($conn);
                exit();
            }
        } else {
            // Cart exists, fetch the cart ID
            $cart = mysqli_fetch_assoc($result);
            $cart_id = $cart['cart_id'];
        }

        // Add the product to the cart and redirect to checkout
        $insert_product = "INSERT INTO cart_detail (cart_id, i_id, qnt) VALUES ('$cart_id', '$i_id', 1)";
        
        if (mysqli_query($conn, $insert_product)) {
            header("Location: checkout.php?cart_id=$cart_id");
            exit();
        } else {
            echo "Error processing your purchase: " . mysqli_error($conn);
            exit();
        }
    } else {
        echo "Invalid request.";
    }
} else {
    echo "Invalid request method.";
}
?>


