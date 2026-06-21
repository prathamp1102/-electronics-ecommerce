<?php
    include("header.php");
?>

    <!-- Shop Detail Start -->
    <div class="container-fluid py-5">
        <?php
            include("database.php");
            if(isset($_GET['i_id'])){
                $i_id=$_GET['i_id'];
                    $query="select * from item where i_id='$i_id'";  
                    $query_run=mysqli_query($conn,$query);
                    $check_item=mysqli_num_rows($query_run)>0;
                    if($check_item){
                        while($row = mysqli_fetch_array($query_run)){
                    ?>
                            <div class="row px-xl-5">
                                <div class="col-lg-5 pb-5">
                                    <div id="product-carousel" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner border">
                                            <div class="carousel-item active">
                                            <img class="img-fluid w-100" src="img/product/<?php echo $row['i_img1']?>" alt="">
                                            </div>
                                            <div class="carousel-item">
                                            <img class="img-fluid w-100" src="img/product/<?php echo $row['i_img2']?>" alt="">
                                            </div>
                                            <div class="carousel-item">
                                            <img class="img-fluid w-100" src="img/product/<?php echo $row['i_img3']?>" alt="">
                                            </div>
                                            <div class="carousel-item">
                                            <img class="img-fluid w-100" src="img/product/<?php echo $row['i_img4']?>" alt="">
                                            </div>
                                            <div class="carousel-item">
                                            <img class="img-fluid w-100" src="img/product/<?php echo $row['i_img5']?>" alt="">
                                            </div>
                                        </div>
                                        <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                                            <i class="fa fa-2x fa-angle-left text-dark"></i>
                                        </a>
                                        <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                                            <i class="fa fa-2x fa-angle-right text-dark"></i>
                                        </a>
                                    </div>
                                </div>
                        
                                <div class="col-lg-7 pb-5">
                                    <h3 class="font-weight-semi-bold"><?php echo $row['i_name']; ?></h3>
                                    <div class="d-flex mb-3">
                                        <div class="text-primary mr-2">
                                            <small class="fas fa-star"></small>
                                            <small class="fas fa-star"></small>
                                            <small class="fas fa-star"></small>
                                            <small class="fas fa-star-half-alt"></small>
                                            <small class="far fa-star"></small>
                                        </div>
                                        <small class="pt-1">(50 Reviews)</small>
                                    </div>
                                    <h3 class="font-weight-semi-bold mb-4">₹<?php echo $row['i_price']; ?></h3><h6 class="text-muted ml-2"><del>₹<?php echo $row['i_price_bf_dis']; ?></del></h6>
                                    <p class="mb-4"><?php echo $row['i_description']; ?></p>
                                    <div class="d-flex align-items-center mb-4 pt-2">
                                        <div class="input-group quantity mr-3" style="width: 130px;">
                                            <div class="input-group-btn">
                                                <button class="btn btn-primary btn-minus" >
                                                <i class="fa fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" class="form-control bg-secondary text-center" value="1">
                                            <div class="input-group-btn">
                                                <button class="btn btn-primary btn-plus">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <form method="POST" action="add_to_cart.php">
                                            <input type="hidden" name="i_id" value="<?php echo $row['i_id']; ?>">
                                            <!--<input type="hidden" name="qnt" value="1" id="qnt">-->
                                            <button type="submit" class="btn btn-primary px-3" name="add_to_cart">
                                                <i class="fa fa-shopping-cart mr-1"></i> Add To Cart
                                            </button>
                                        </form>

                                        <!--<button class="btn btn-primary px-3"><i class="fa fa-shopping-cart mr-1"></i> Add To Cart</button>-->
                                    </div>
                                    <div class="d-flex pt-2">
                                        <p class="text-dark font-weight-medium mb-0 mr-2">Share on:</p>
                                        <div class="d-inline-flex">
                                            <a class="text-dark px-2" href="">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                            <a class="text-dark px-2" href="">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                            <a class="text-dark px-2" href="">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                            <a class="text-dark px-2" href="">
                                                <i class="fab fa-pinterest"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                <?php
                            
                }
            }}
            else{
                echo "No item found...!"; 
            }
        ?>
    <!-- Shop Detail End -->
   <?php
        include("footer.php");
   ?>
</body>

</html>