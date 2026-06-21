<?php
// Start a session and check if admin is logged in
session_start();


if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Include database connection file
include 'database.php';

// Handle Product Operations (Add, Edit, Delete)
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $name = $_POST['i_name'];
        $cname = $_POST['i_company'];
        $price = $_POST['i_price'];
        $del_price = $_POST['i_price_bf_dis'];
        $category = $_POST['category_name'];
        $description = $_POST['i_description'];
        $availability = $_POST['i_availability'];
        $image1 = $_POST['i_img1'];
        $image2= $_POST['i_img2'];
        $image3 = $_POST['i_img3'];
        $image4 = $_POST['i_img4'];
        $image5 = $_POST['i_img5'];
    
        // Handle image uploads
        /*$targetDir = "img/product/";
    
        $image1 = $_FILES['i_img1']['name'];
        $targetFile1 = $targetDir . basename($image1);
        move_uploaded_file($_FILES['i_img1']['tmp_name'], $targetFile1);
    
        $image2 = $_FILES['i_img2']['name'];
        $targetFile2 = $targetDir . basename($image2);
        move_uploaded_file($_FILES['i_img2']['tmp_name'], $targetFile2);
    
        $image3 = $_FILES['i_img3']['name'];
        $targetFile3 = $targetDir . basename($image3);
        move_uploaded_file($_FILES['i_img3']['tmp_name'], $targetFile3);
    
        $image4 = $_FILES['i_img4']['name'];
        $targetFile4 = $targetDir . basename($image4);
        move_uploaded_file($_FILES['i_img4']['tmp_name'], $targetFile4);
    
        $image5 = $_FILES['i_img5']['name'];
        $targetFile5 = $targetDir . basename($image5);
        move_uploaded_file($_FILES['i_img5']['tmp_name'], $targetFile5);*/
    
        $sql = "INSERT INTO item (i_name, i_company, i_price, i_price_bf_dis, category_name, i_description, i_availability, i_img1, i_img2, i_img3, i_img4, i_img5)
                VALUES ('$name', '$cname', '$price', '$del_price', '$category', '$description', '$availability', '$image1', '$image2', '$image3', '$image4', '$image5')";
        mysqli_query($conn, $sql);
    
        $message = "Item added successfully!";
    }

    if ($action == 'edit') {
        // Edit existing product
        $id=$_POST['i_id'];
        $name = $_POST['i_name'];
        $cname = $_POST['i_company'];
        $price = $_POST['i_price'];
        $del_price = $_POST['i_price_bf_dis'];
        $category = $_POST['category_name'];
        $description = $_POST['i_description'];
        $availability = $_POST['i_availability'];
        $image1 = $_POST['i_img1'];
        $image2= $_POST['i_img2'];
        $image3 = $_POST['i_img3'];
        $image4 = $_POST['i_img4'];
        $image5 = $_POST['i_img5'];

        $sql = "UPDATE item SET i_name='$name', i_company='$cname', i_price='$price' , i_price_bf_dis='$del_price' , category_name='$category' , i_description='$description',i_availability='$availability' ,i_img1='$image1',i_img2='$image2',i_img3='$image3',i_img4='$image4',i_img5='$image5' 
        WHERE i_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Item updated successfully!";
    }

    if ($action == 'delete') {
        // Delete product
        $id = $_POST['i_id'];
        $sql = "DELETE FROM item WHERE i_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Item deleted successfully!";
    }
}
// Fetch all products for display
$sql = "SELECT * FROM item";
$result = mysqli_query($conn, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin (Add, Update, Delete Items)</title>
    <link rel="stylesheet" href="admin.css"> <!-- Your admin styles here -->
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
        h1 {
            font-size: 2.5rem; /* Larger font size */
            color: #007bff; /* Blue primary color */
            margin-bottom: 1rem; /* Spacing */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1); /* Soft shadow */
        }

        /* Subtitles */
        h2 {
            font-size: 1.8rem; /* Slightly larger */
            color: #444; /* Darker gray */
            margin: 1rem 0; /* Vertical spacing */
        }

        /* Messages */
        p {
            color: #28a745; /* Success color */
            font-weight: bold;
            text-align: center;
            margin: 10px 0; /* Spacing */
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

        form label {
            margin-bottom: 5px;
            font-size: 1rem; /* Standard label size */
            color: #555; /* Gray text */
        }

        form input[type="text"],
        form input[type="number"],
        form textarea,
        form select {
            width: 100%; /* Full width */
            padding: 12px; /* Increased padding */
            margin-bottom: 15px; /* Spacing */
            border: 2px solid #ccc; /* Light border */
            border-radius: 8px; /* More pronounced rounding */
            font-size: 1rem; /* Standard font size */
            transition: border-color 0.3s; /* Smooth transition */
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form textarea:focus,
        form select:focus {
            border-color: #007bff; /* Change border color on focus */
        }

        /* Button Styles */
        form input[type="submit"] {
            background-color: #007bff; /* Blue primary color */
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.3s; /* Smooth transition */
        }

        form input[type="submit"]:hover {
            background-color: #0056b3; /* Darker shade on hover */
            transform: scale(1.05); /* Slight scale effect */
        }

        /* Card Styles */
        .card {
            background-color: #fff; /* White background */
            border-radius: 12px; /* Rounded corners */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Card shadow */
            padding: 20px;
            margin: 20px 0;
            width: 100%;
            max-width: 600px; /* Max width for card */
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 1rem; /* Standard font size */
        }

        table th,
        table td {
            padding: 12px; /* Increased padding */
            border: 1px solid #ddd; /* Light gray border */
            text-align: center;
        }

        table th {
            background-color: #007bff; /* Blue primary color for header */
            color: #fff; /* White text for header */
            border-radius: 8px 8px 0 0; /* Rounded top corners */
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9; /* Light gray for even rows */
        }

        table tr:hover {
            background-color: #f1f1f1; /* Slightly darker on hover */
        }

        /* Image styles */
        table td img {
            max-width: 50px; /* Responsive image size */
            height: auto; /* Maintain aspect ratio */
            border-radius: 4px; /* Rounded corners */
        }

        /* Button styles within the table */
        table td form {
            display: flex; /* Use flexbox for alignment */
            justify-content: center; /* Center buttons */
        }

        table td form input[type="submit"] {
            background-color: #6c757d; 
            padding: 6px 10px;
            font-size: 0.9rem; 
            margin: 0 2px;
            border-radius: 4px; 
        }

        table td form input[type="submit"]:hover {
            background-color: #5a6268; /* Darker gray on hover */
        }

        table td form input[type="submit"][value="Delete"] {
            background-color: #dc3545; /* Danger color for delete */
        }


        table td form input[type="submit"][value="Delete"]:hover {
            background-color: #c82333; /* Darker shade on hover */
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
    <h1>Admin - Product Management</h1>

    <!-- Display message if any -->
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>

    <!-- Add/Edit Product Form -->
    <h2><?php echo isset($_POST['edit_product']) ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form action="manage_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="<?php echo isset($_POST['edit_product']) ? 'edit' : 'add'; ?>">
        
        <?php if (isset($_POST['edit_product'])): ?>
            <input type="hidden" name="i_id" value="<?= $_POST['i_id']; ?>">
        <?php endif; ?>
        
        <label for="name">Product Name:</label>
        <input type="text" name="i_name" value="<?= isset($_POST['i_name']) ? $_POST['i_name'] : ''; ?>" required><br>

        <label for="name">Company Name:</label>
        <input type="text" name="i_company" value="<?= isset($_POST['i_company']) ? $_POST['i_company'] : ''; ?>" required><br>

        <label for="price">Price:</label>
        <input type="number" name="i_price" value="<?= isset($_POST['i_price']) ? $_POST['i_price'] : ''; ?>" required><br>

        <label for="price">Old Price:</label>
        <input type="number" name="i_price_bf_dis" value="<?= isset($_POST['i_price_bf_dis']) ? $_POST['i_price_bf_dis'] : ''; ?>" required><br>

        <?php
        // Fetch all categories for the dropdown
        $categorySql = "SELECT * FROM item_category"; // Adjust table name as necessary
        $categoryResult = mysqli_query($conn, $categorySql);
        $categories = mysqli_fetch_all($categoryResult, MYSQLI_ASSOC);
        ?>

        <label for="category">Category:</label>
        <!--<input type="text" name="cate_name" value="<?= isset($_POST['category_name']) ? $_POST['category_name'] : ''; ?>" required><br>-->
        <select name="category_name" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['category_name']; ?>" <?= isset($_POST['category_name']) && $_POST['category_name'] == $category['category_name'] ? 'selected' : ''; ?>>
                    <?= $category['category_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description:</label>
        <textarea name="i_description" required><?= isset($_POST['i_description']) ? $_POST['i_description'] : ''; ?></textarea><br>

        <label for="availability">Availability:</label>
        <input type="text" name="i_availability" value="<?= isset($_POST['i_availability']) ? $_POST['i_availability'] : ''; ?>" required><br>

        <label for="image">Image 1:</label>
        <input type="text" name="i_img1" placeholder="category-name / image-name.xyz" value="<?= isset($_POST['i_img1']) ? $_POST['i_img1'] : ''; ?>" required><br>

        <label for="image">Image 2:</label>
        <input type="text" name="i_img2" placeholder="category-name / image-name.xyz" value="<?= isset($_POST['i_img2']) ? $_POST['i_img2'] : ''; ?>" required><br>

        <label for="image">Image 3:</label>
        <input type="text" name="i_img3" placeholder="category-name / image-name.xyz" value="<?= isset($_POST['i_img3']) ? $_POST['i_img3'] : ''; ?>" required><br>

        <label for="image">Image 4:</label>
        <input type="text" name="i_img4" placeholder="category-name / image-name.xyz" value="<?= isset($_POST['i_img4']) ? $_POST['i_img4'] : ''; ?>" required><br>

        <label for="image">Image 5:</label>
        <input type="text" name="i_img5" placeholder="category-name / image-name.xyz" value="<?= isset($_POST['i_img5']) ? $_POST['i_img5'] : ''; ?>" required><br>

        <input type="submit" value="<?php echo isset($_POST['edit_product']) ? 'Update Product' : 'Add Product'; ?>">
    </form>

    <!-- Display Products -->
    <h2>Products</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Company</th>
            <th>Category</th>
            <th>Price</th>
            <th>Price Before Discount</th>
            <th>Description</th>
            <th>Image</th>
            <th>Availability</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['i_id'] ?></td>
                <td><?= $product['i_name'] ?></td>
                <td><?= $product['i_company'] ?></td>
                <td><?= $product['category_name'] ?></td>
                <td><?= $product['i_price'] ?></td>
                <td><?= $product['i_price_bf_dis'] ?></td>
                <td style="width: 30%;"><?= $product['i_description'] ?></td>
                <td style="display: flex;"><img src="img/product/<?= $product['i_img1'] ?>" width="100">
                                           <img src="img/product/<?= $product['i_img2'] ?>" width="100">
                                           <img src="img/product/<?= $product['i_img3'] ?>" width="100">
                                           <img src="img/product/<?= $product['i_img4'] ?>" width="100">
                                           <img src="img/product/<?= $product['i_img5'] ?>" width="100"></td>
                <td><?= $product['i_availability'] ?></td>
                <td style="width: 10%;">
                    <!-- Edit Form -->
                    <form action="manage_product.php" method="post">
                        <input type="hidden" name="edit_product" value="true">
                        <input type="hidden" name="i_id" value="<?= $product['i_id'] ?>">
                        <input type="hidden" name="i_name" value="<?= $product['i_name'] ?>">
                        <input type="hidden" name="i_company" value="<?= $product['i_company'] ?>">
                        <input type="hidden" name="category_name" value="<?= $product['category_name'] ?>">
                        <input type="hidden" name="i_price" value="<?= $product['i_price'] ?>">
                        <input type="hidden" name="i_price_bf_dis" value="<?= $product['i_price_bf_dis'] ?>">
                        <input type="hidden" name="i_description" value="<?= $product['i_description'] ?>">
                        <input type="hidden" name="i_availability" value="<?= $product['i_availability'] ?>">
                        <input type="hidden" name="i_img1" value="<?= $product['i_img1']?>">
                        <input type="hidden" name="i_img2" value="<?= $product['i_img2']?>">
                        <input type="hidden" name="i_img3" value="<?= $product['i_img3']?>">
                        <input type="hidden" name="i_img4" value="<?= $product['i_img4']?>">
                        <input type="hidden" name="i_img5" value="<?= $product['i_img5']?>">
                        <input type="submit" value="Edit">
                    </form>

                    <!-- Delete Form -->
                    <form action="manage_product.php" method="post">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="i_id" value="<?= $product['i_id'] ?>">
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