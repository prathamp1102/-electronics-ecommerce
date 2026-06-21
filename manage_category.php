<?php
// Start a session and check if admin is logged in
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection file
include 'database.php';

// Handle Category Operations (Add, Edit, Delete)
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $category_name = $_POST['category_name'];
    
        // Insert new category
        $sql = "INSERT INTO item_category (category_name)
                VALUES ('$category_name')";
        mysqli_query($conn, $sql);
    
        $message = "Category added successfully!";
    }

    if ($action == 'edit') {
        // Edit existing category
        $category_id = $_POST['category_id'];
        $category_name = $_POST['category_name'];

        $sql = "UPDATE item_category SET category_name='$category_name'
                WHERE category_id='$category_id'";
        mysqli_query($conn, $sql);
        $message = "Category updated successfully!";
    }

    if ($action == 'delete') {
        // Delete category
        $category_id = $_POST['category_id'];
        $sql = "DELETE FROM item_category WHERE category_id='$category_id'";
        mysqli_query($conn, $sql);
        $message = "Category deleted successfully!";
    }
}

// Fetch all categories for display
$sql = "SELECT * FROM item_category";
$result = mysqli_query($conn, $sql);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Categories</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Basic styling for page elements */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        h1, h2 {
            color: #007bff;
            margin-bottom: 1rem;
        }

        p {
            color: #28a745;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
        }

        form {
            padding: 20px;
            border-radius: 12px;
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
        }

        form label, form input[type="text"], form textarea {
            margin-bottom: 15px;
            font-size: 1rem;
            color: #555;
        }

        form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;

            transition: background-color 0.3s;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background-color: #007bff;
            color: #fff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table td form {
            display: flex;
            justify-content: center;
        }

        table td form input[type="submit"] {
            background-color: #6c757d;
            padding: 6px 10px;
            font-size: 0.9rem;
            margin: 0 2px;
            width: 70px;
            border-radius: 4px;
        }

        table td form input[type="submit"]:hover {
            background-color: #5a6268;
        }

        table td form input[type="submit"][value="Delete"] {
            background-color: #dc3545;
        }

        table td form input[type="submit"][value="Delete"]:hover {
            background-color: #c82333;
        }

        table tr:last-child,
        table th:last-child {
            width: 150px; /* Adjust width as needed */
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
    <h1>Admin - Category Management</h1>

    <!-- Display message if any -->
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>

    <!-- Add/Edit Category Form -->
    <h2><?php echo isset($_POST['edit_category']) ? 'Edit Category' : 'Add New Category'; ?></h2>
    <form action="manage_category.php" method="post">
        <input type="hidden" name="action" value="<?php echo isset($_POST['edit_category']) ? 'edit' : 'add'; ?>">
        
        <?php if (isset($_POST['edit_category'])): ?>
            <input type="hidden" name="category_id" value="<?= $_POST['category_id']; ?>">
        <?php endif; ?>
        
        <label for="category_name">Category Name:</label>
        <input type="text" name="category_name" value="<?= isset($_POST['category_name']) ? $_POST['category_name'] : ''; ?>" required><br>


        <input type="submit" value="<?php echo isset($_POST['edit_category']) ? 'Update Category' : 'Add Category'; ?>">

    </form>

    <!-- Display Categories -->
    <h2>Categories</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category['category_id'] ?></td>
                <td><?= $category['category_name'] ?></td>
                <td>
                    <!-- Edit Form -->
                    <form action="manage_category.php" method="post">
                        <input type="hidden" name="edit_category" value="true">
                        <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                        <input type="hidden" name="category_name" value="<?= $category['category_name'] ?>">
                        <input type="submit" value="Edit">
                    </form>

                    <!-- Delete Form -->
                    <form action="manage_category.php" method="post">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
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
