<?php
session_start();
include("database.php");

// Check if the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch admin details from the database
$admin_id = $_SESSION['admin_id'];
$query = "SELECT * FROM admin_mast WHERE admin_id = '$admin_id'";
$result = mysqli_query($conn, $query);

// Check if the query was successful and the admin exists
if ($result && mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
} else {
    echo "Admin not found.";
    exit();
}

$message = "";
// Update admin info
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $name);
    $new_email = mysqli_real_escape_string($conn, $new_email);
    $password = mysqli_real_escape_string($conn, $password);

    // Verify the provided password
    $stored_password_hash = $admin['password'];
    if (password_verify($password, $stored_password_hash)) {
        $update_query = "UPDATE admin_mast SET name='$name', email='$new_email' WHERE admin_id='$admin_id'";
        if (mysqli_query($conn, $update_query)) {
            $message = "Admin details updated successfully!";
            $result = mysqli_query($conn, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                $admin = mysqli_fetch_assoc($result);
            }
        } else {
            $message = "Error updating admin details.";
        }
    } else {
        $message = "Incorrect password. Please try again.";
    }
}

// Change password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $password = trim($_POST['password']);

    $password = mysqli_real_escape_string($conn, $password);
    $new_password = mysqli_real_escape_string($conn, $new_password);
    $confirm_password = mysqli_real_escape_string($conn, $confirm_password);

    if (password_verify($password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE admin_mast SET password='$new_password_hash' WHERE admin_id='$admin_id'";
            if (mysqli_query($conn, $update_query)) {
                $message = "Password updated successfully!";
            } else {
                $message = "Error updating password.";
            }
        } else {
            $message = "Passwords do not match!";
        }
    } else {
        $message = "Old password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <style>
    /* Basic reset and global styles */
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
    header h2 {
        font-size: 2.5rem; /* Larger font size */
        color: #007bff; /* Blue primary color */
        margin-bottom: 1rem; /* Spacing */
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Soft shadow */
    }

    /* Navigation */
    nav a {
        color: #007bff; /* Blue primary color */
        text-decoration: none;
        font-size: 1.2rem;
        margin: 0 15px;
    }

    nav a:hover {
        text-decoration: underline;
    }

    /* Section Styles */
    .sec {
        background-color: #fff; /* White background */
        border-radius: 12px; /* Rounded corners */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Larger shadow for depth */
        padding: 20px;
        margin: 20px auto;
        width: 100%;
        max-width: 600px; /* Max width for section */
        text-align: center;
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

    form input[type="text"],
    form input[type="email"],
    form input[type="password"] {
        width: 100%; /* Full width */
        padding: 12px; /* Increased padding */
        margin-bottom: 15px; /* Spacing */
        border: 2px solid #ccc; /* Light border */
        border-radius: 8px; /* More pronounced rounding */
        font-size: 1rem; /* Standard font size */
        transition: border-color 0.3s; /* Smooth transition */
    }

    form input[type="text"]:focus,
    form input[type="email"]:focus,
    form input[type="password"]:focus {
        border-color: #007bff; /* Change border color on focus */
    }

    /* Button Styles */
    button, form button {
        background-color: #007bff; /* Blue primary color */
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s, transform 0.3s; /* Smooth transition */
    }

    button:hover, form button:hover {
        background-color: #0056b3; /* Darker shade on hover */
        transform: scale(1.05); /* Slight scale effect */
    }

    /* Message Alert */
    p {
        color: #28a745; /* Success color */
        font-weight: bold;
        text-align: center;
        margin: 10px 0; /* Spacing */
    }

    /* JavaScript-driven Toggle Form Visibility */
    #update-info-form, #change-password-form {
        display: none;
    }
</style>

</head>
<body>
    <header>
        <h2>Admin Profile</h2>
        <nav>
            <a href="admin_index.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <div class="container">
        <section class="sec">
            <h2>Welcome, <?php echo htmlspecialchars($admin['name']); ?></h2>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
            <button onclick="toggleForm('update-info-form')">Update Info</button>
            <button onclick="toggleForm('change-password-form')">Change Password</button>
        </section>
        <form method="POST" id="update-info-form" style="display:none;">
            <h3>Update Admin Info</h3>
            <input type="text" name="name" placeholder="New Name" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
            <input type="email" name="email" placeholder="New Email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
            <input type="password" name="password" placeholder="Current Password" required>
            <button type="submit" name="update">Update</button>
        </form>
        <form method="POST" id="change-password-form" style="display:none;">
            <h3>Change Password</h3>
            <input type="password" name="password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="change_password">Change Password</button>
        </form>
    </div>
    <?php if ($message) { echo "<script>alert('$message');</script>"; } ?>
    <script>
        function toggleForm(formId) {
            const form = document.getElementById(formId);
            form.style.display = form.style.display === "none" || !form.style.display ? "block" : "none";
        }
    </script>
</body>
</html>
