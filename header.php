<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>ROYAL BROTHERS(RB)</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row align-items-center py-3 px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a href="" class="text-decoration-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">RB</span></h1>
                </a>
            </div>
            <div class="col-lg-6 col-6 text-left">
                <form action="" method="POST">
                    <div class="input-group">
                        <input type="search" name="search_keyword" class="form-control" placeholder="Search for products">
                        <div class="input-group-append">
                            <span class="input-group-text bg-transparent text-primary">
                                <button name="search" style="border: 0px white; background-color:white;"><i class="fa fa-search"></i></button>
                            </span>
                        </div>
                    </div>
                </form>
                <?php
                    include("database.php");
                    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['search_keyword'])) {
                        $search_keyword = trim($_POST['search_keyword']);
                        $sql = "SELECT * FROM item_category WHERE category_name LIKE '%$search_keyword%';";
                        $result = mysqli_query($conn, $sql);
                        if($result){
                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result);
                                if($row['category_name']){
                                    header("Location: product.php?category=" . urlencode($row['category_name']));
                                    /*header("Location:tv_shop.php");*/
                                    exit();
                                }
                                else {
                                    $message = "No record found..!";
                                    echo "<script type='text/javascript'>alert('$message');</script>";
                                }
                            } 
                            else {
                                $message = "No record found..!";
                                echo "<script type='text/javascript'>alert('$message');</script>";
                            }
                        }
                    }
                ?>
            </div>

            <div class="col-lg-3 col-6 text-right">
                <!--<a href="checkout.php" class="btn border">
                    <i class="fas fa-heart text-primary"></i>
                    <span class="badge">0</span>
                </a>-->
                <a href="account.php" class="btn border">
                    <i class="fas fa-user text-primary" title="Your account"></i>
                    <!--<span class="badge">0</span>-->
                </a>
                <a href="cart.php" class="btn border">
                    <i class="fas fa-shopping-cart text-primary" title="Cart"></i>
                    <!--<span class="badge">0</span>-->
                </a>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid mb-5">
        <div class="row border-top px-xl-5">
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">RB</span></h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link" data-toggle="dropdown">Product<i class="fa fa-angle-down float-right mt-1"></i></a>
                                    <div class="dropdown-menu position-absolute bg-secondary border-0 rounded-0 w-100 m-0">
                                        <?php
                                        include("database.php");
                                        $query = "SELECT * FROM item_category";
                                        $query_run=mysqli_query($conn,$query);
                                        $check_product=mysqli_num_rows($query_run)>0;
                                        if($check_product){
                                            while($row = mysqli_fetch_array($query_run)){
                                                ?>
                                                <a href="product.php?category=<?php echo urlencode($row['category_name'])?>" class="dropdown-item"><?php echo $row['category_name']?></a>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <a href="cart.php" class="dropdown-item">Shopping Cart</a>
                                    <a href="my_order.php" class="dropdown-item">My Order</a>
                                </div>
                            </div>
                            <a href="contact.php" class="nav-item nav-link">Contact Us</a>
                            <a href="aboutus.php" class="nav-item nav-link">About Us</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0">
                            <?php
                                if(!isset($_SESSION['user_id'])){
                            ?>
                            <a href="login.php" class="nav-item nav-link" style="margin-left: 200%;">Login</a>
                            <a href="registration.php" class="nav-item nav-link">Registration</a>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</body>
</html>