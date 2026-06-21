<?php
// Start a session and check if admin is logged in
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection file
include 'database.php';

// Handle User Operations (Add, Edit, Delete)
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    /*if ($action == 'add') {
        $name = $_POST['u_name'];
        $email = $_POST['u_email'];
        $role = $_POST['u_role'];
        
        $sql = "INSERT INTO users (name, email, role) VALUES ('$name', '$email', '$role')";
        mysqli_query($conn, $sql);
        $message = "User added successfully!";
    }*/

    /*if ($action == 'edit') {
        $user_id = $_POST['user_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "UPDATE users SET name='$name', email='$email', password='$password' WHERE id='$id'";
        mysqli_query($conn, $sql);
        $message = "User updated successfully!";
    }*/

    if ($action == 'delete') {
        $user_id = $_POST['user_id']; // Ensure this matches the form input name
        
        // Perform delete operation
        $sql = "DELETE FROM user_mast WHERE user_id='$user_id'";
        mysqli_query($conn, $sql);
        $message = "User deleted successfully!";
    }
}

// Fetch all users for display
$sql = "SELECT * FROM user_mast";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Reset and global styles */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        /* Main Title */
        h1 {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Messages */
        p { color: #28a745; font-weight: bold; text-align: center; margin: 10px 0; }

        /* Form Styles */
        form {
            padding: 20px;
            border-radius: 12px;
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
        }

        form label {
            margin-bottom: 5px;
            font-size: 1rem;
            color: #555;
        }

        form input[type="text"],
        form input[type="email"],
        form select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.3s;
        }

        form input[type="submit"]:hover { background-color: #0056b3; transform: scale(1.05); }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 1rem;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background-color: #007bff;
            color: #fff;
            border-radius: 8px 8px 0 0;
        }

        table tr:nth-child(even) { background-color: #f9f9f9; }
        table tr:hover { background-color: #f1f1f1; }

        /* Button styles within the table */
        table td form {
            display: inline-block;
        }

        table td form input[type="submit"] {
            background-color: #6c757d;
            padding: 6px 10px;
            font-size: 0.9rem;
            margin: 0 2px;
            border-radius: 4px;
        }

        table td form input[type="submit"]:hover { background-color: #5a6268; }
        table td form input[type="submit"][value="Delete"] {
            background-color: #dc3545;
        }
        table td form input[type="submit"][value="Delete"]:hover {
            background-color: #c82333;
        }

        .back-button {
            margin-top: 20px;
            text-align: center;
        }

        .back-button {
            margin-top: 20px;
            text-align: left; /* Aligns the button to the left */
            width: 100%; /* Ensures it takes up the full width of the parent container */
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
    <h1>Admin - User Management</h1>

    <!-- Display message if any -->
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>

    <!--
    //Add/Edit User Form
    <h2><?php echo isset($_POST['edit_user']) ? 'Edit User' : 'Add New User'; ?></h2>
    <form action="manage_users.php" method="post">
        <input type="hidden" name="action" value="<?php echo isset($_POST['edit_user']) ? 'edit' : 'add'; ?>">
        
        <?php if (isset($_POST['edit_user'])): ?>
            <input type="hidden" name="u_id" value="<?= $_POST['u_id']; ?>">
        <?php endif; ?>
        
        <label for="name">Name:</label>
        <input type="text" name="u_name" value="<?= isset($_POST['u_name']) ? $_POST['u_name'] : ''; ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="u_email" value="<?= isset($_POST['u_email']) ? $_POST['u_email'] : ''; ?>" required>

        <label for="role">Role:</label>
        <select name="u_role" required>
            <option value="user" <?= isset($_POST['u_role']) && $_POST['u_role'] == 'user' ? 'selected' : ''; ?>>User</option>
            <option value="admin" <?= isset($_POST['u_role']) && $_POST['u_role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
        </select>

        <input type="submit" value="<?php echo isset($_POST['edit_user']) ? 'Update User' : 'Add User'; ?>">
    </form>-->

    <!-- Display Users -->
    <h2>Users</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Securityque1</th>
            <th>Securityque2</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['user_id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['password'] ?></td>
                <td><?= $user['securityque1'] ?></td>
                <td><?= $user['securityque2'] ?></td>
                <td>
                    

                    <!-- Delete Form -->
                    <form action="manage_user.php" method="post" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>"> <!-- Use correct `user_id` -->
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure?');">
                    </form>

                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="back-button">
        <a href="admin_index.php">Back to Home</a>
    </div>
</body>
</html>
