<?php
session_start();
include("database.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details from the database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM user_mast WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

// Check if the query was successful and the user exists
if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found.";
    exit();
}
$message="";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
   
    $name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $name);
    $new_email = mysqli_real_escape_string($conn, $new_email);
    $password = mysqli_real_escape_string($conn, $password);
    
    // Fetch the stored password hash
    $stored_password_hash = $user['password']; // Assuming you store the hashed password

    // Verify the provided password
    if (password_verify($password, $stored_password_hash)) {
        // Update email if password is correct
        $update_query = "UPDATE user_mast SET name='$name', email='$new_email' WHERE user_id='$user_id'";
        if (mysqli_query($conn, $update_query)) {
            $message = "Account details updated successfully!";
            // Re-fetch updated user details
            $result = mysqli_query($conn, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
            }
        } else {
            $message = "Error updating account details.";
        }
    } else {
        $message = "Incorrect password. Please try again.";
    }
}
// Update password if form is submitted and security questions are answered correctly
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $password = trim($_POST['password']);

    $password = mysqli_real_escape_string($conn, $password);
    $new_password = mysqli_real_escape_string($conn, $new_password);
    $confirm_password = mysqli_real_escape_string($conn, $confirm_password);

    // Check if the security answers match the stored hashed answers
    if (password_verify($password,$user['password'])){
        
        // Check if new passwords match
        if ($new_password === $confirm_password) {
            // Hash the new password
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update the password in the database
            $update_query = "UPDATE user_mast SET password='$new_password_hash' WHERE user_id='$user_id'";
            if (mysqli_query($conn, $update_query)) {
                $message = "Password updated successfully!";
            } else {
                $message = "Error updating password.";
            }
        } else {
            $message = "Passwords do not match!";
        }
    } else {
        $message = "Old password is incorrect..!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>
    <style>
        body {
            /*background: url('img/img6.jpg') no-repeat center center/cover;*/
            background: url('img/img7.jpg') no-repeat center center/cover;
            margin-top: 2%;
            font-family: Arial, sans-serif;
            color: white;
        }
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
            width: 30%;
            margin: 0 auto; /* Centers the h2 element horizontally */
            text-align: center; /* Centers the text within the h2 */
        }

        header h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            background-color: #f0f0f0; 
            color: black;     
        }
        nav a {
            color:white;
            text-decoration: none;
            font-size: 1.2rem;
            margin: 0 15px;
        }

        nav a:hover {
            text-decoration: underline;
        }
        .sec {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            text-align: center;
        }
        .sec h2 {
            margin-bottom: 20px;
            font-size: 2rem;
            border-bottom: 4px solid rgba(255, 255, 255, 0.5);
            padding-bottom: 10px;
        }
        .sec p {
            margin: 10px 0;
            font-size: 1.2rem;
        }
        button {
            padding: 12px 25px;
            margin: 10px 5px;
            font-size: 1rem;
            color: white;
            background-color: rgba(0, 0, 0, 0.7);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .form-section {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            margin-left: 37px;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 15px;
            width: 80%;
            max-width: 500px;
            box-shadow: inset -3px -3px rgba(0, 0, 0, 0.5);
        }
        .form-section label {
            font-size: 1.2rem;
            margin: 10px 0 10px 0;
        }
        .form-section input {
            padding: 10px;
            margin: 10px 0;
            width: 80%;
            border: none;
            outline: none;
            border-radius: 20px;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            font-size: 1rem;
            box-shadow: inset -3px -3px rgba(0, 0, 0, 0.5);
        }
        .form-section input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .form-section button {
            margin-top: 20px;
            padding: 10px 10px;
            background-color: rgba(0, 0, 0, 0.7);
            border-radius: 20px;
        }

        .form-section button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #submit {
            padding: 10px 20px;
            width: 50%;
            background-color: rgba(0, 0, 0, 0.5);
            box-shadow: inset -3px -3px rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            outline: none;
            border-radius: 20px;
            font-size: 1rem;
        }

        #submit:hover {
            cursor: pointer;
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body style="margin-top: 10%;">
    <header>
        <h2>Your Account</h2>
        <nav>
            <a href="index.php">Home</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <!-- Section for Updating User Info -->
        <section class="sec">
            <h2>Your Information</h2><br>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p><br>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p><br>
            <p><strong>Password:</strong>•••••••••</p><br>
            <button class="btn1" onclick="toggleForm('update-info-form')">Update Info</button>
            <button class="btn1" onclick="toggleForm('change-password-form')">Change Password</button>

            <!--<h3>Update Your Information</h3>
            <button class="show-form-btn" onclick="toggleForm('update-info-form')">Update Info</button>-->
            
            <!-- Update Info Form -->
            <form method="POST" id="update-info-form" class="form-section">
                <br><label for="name">Name:</label><br>
                <input type="text" id="name" name="name"  value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>

                <label for="email">New Email:</label>
                <input type="email" id="email" name="email"  value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>

                <label for="password">Current Password:</label>
                <input type="password" id="password"  name="password" required><br><br>

                <button type="submit"  name="update">Update</button><br>
            </form>
            <!--<h3>Change Your Password</h3>
            <button class="show-form-btn" onclick="toggleForm('change-password-form')">Change Password</button>-->

            <!-- Change Password Form -->
            <form method="POST" id="change-password-form" class="form-section">
                <br><h3>Verify Your Old Password</h3><br>
                <label for="password">Current Password:</label>
                <input type="password" id="password"  name="password" required><br><br>

                <h3>Enter Your New Password</h3><br>
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required><br><br>

                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password"  name="confirm_password" required><br><br>

                <button type="submit" name="change_password">Change Password</button>
            </form>
        </section>
    </div>
    <?php
    if($message){
        echo "<script type='text/javascript'>alert('$message');</script>";
    }
    ?>
    <script>
        // Function to toggle visibility of forms
        function toggleForm(formId) {
            var form = document.getElementById(formId);
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
</body>
</html>
