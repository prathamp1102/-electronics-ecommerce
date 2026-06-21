<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylereg.css">
    <style>
        body{
            background: url('img/img7.jpg') no-repeat center center/cover;
            margin-top: 5%;
    
        }
       .form_regi{
    display:flex;
    flex-direction: column;
    /*height: 560px;*/
    height: auto;
    width: 400px;
  /*  border: 1px solid black; */
    align-items:center;
    margin: auto;
    margin-top: 50px;
    background-color: rgba(0, 0, 0, 0.5);
    box-shadow: inset -5px -5px rgba(0, 0, 0, 0.5);
    border-radius:25px ;
}
.form_regi h1{
    color: white;
    font-size: 2rem;
    border-bottom: 4px solid rgba(255, 255, 255, 0.5);
    margin: 50px;
}   
.error{
    color: red;

}
    </style>
</head>
<body>
<?php
        include("database.php");
        $nameErr=$emailErr= $passwordErr=$securityque1Err=$securityque2Err="";
        $name =filter_input(INPUT_POST,"name",FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque1=filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque2=filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (empty($_POST["name"]) || empty($_POST["email"]) || empty($_POST["password"]) ||empty($_POST["securityque1"]) || empty($_POST["securityque2"])) {
                    if(empty($_POST["name"]))
                        $nameErr = "Name is required.."; 
                    else
                        $nameErr="";
                    if(empty($_POST["email"]))
                        $emailErr = "Email is required.."; 
                    else
                        $emailErr="";
                    if(empty($_POST["passowrd"]))
                        $passwordErr = "Password is required..";
                    else {
                        $passwordErr="";
                    }
                    if(empty($_POST["securityque1"]))
                        $securityque1Err ="Enter Your First Answer..";
                    else{
                        $securityque1Err="";
                    }
                    if(empty($_POST["securityque2"]))
                        $securityque2Err ="Enter Your First Answer..";
                    else{
                        $securityque2Err="";
                    }



                }
            }
    ?>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" class="form_regi" method="POST">
        <h1>REGISTER</h1>
        <input type="text" name="name" class="box" placeholder="Name" value="<?php echo htmlspecialchars($name);?>">
        <span class="error"><?php echo $nameErr;?></span>

        <input type="email" name="email" class="box" placeholder="name@mail.com" value="<?php echo htmlspecialchars($email);?>">
        <span class="error"><?php echo $emailErr;?></span>

        <input type="password" name="password" class="box" placeholder="Password"value="<?php echo htmlspecialchars($password);?>">
        <span class="error"><?php echo $passwordErr;?></span>

        <input type="text" name="securityque1" class="box" placeholder="Name of your primary school?"value="<?php echo htmlspecialchars($securityque1);?>">
        <span class="error"><?php echo $securityque1Err;?></span>

        <input type="text" name="securityque2" class="box" placeholder="Name of your birth place?"value="<?php echo htmlspecialchars($securityque2);?>">
        <span class="error"><?php echo $securityque2Err;?></span>

        <input type="submit" value="REGISTER" id="submit"><br>
        <div class="d">
                <a href="forgotpass.php" class="a">Forgot password?</a>
        </div>
        <div class="d">
            <p>Already have an account?
            <a href="login.php" class="a">Sign in</a></p>
        </div>
   
        <?php
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $name =filter_input(INPUT_POST,"name",FILTER_SANITIZE_SPECIAL_CHARS);
            $email =filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
            $password =filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
            $password_hash = password_hash($password,PASSWORD_DEFAULT);
            $securityque1=filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
            $securityque2=filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
           

            if(empty($name)){
                echo "";
            }
            elseif(empty($email)){
                echo "";
            }
            elseif(empty($password)){
                echo "";
            }
            elseif(empty($securityque1)){
                echo "";
            }
            elseif(empty($securityque2)){
                echo "";
            }
            else{
               
                $sql="INSERT INTO `user_mast`(`name`, `email`, `password`, `securityque1`, `securityque2`) VALUES ('$name', '$email', '$password_hash', '$securityque1', '$securityque2')";
            
                try{
                    mysqli_query($conn,$sql);
                    $user_id = mysqli_insert_id($conn); 
                    $_SESSION['user_id']=$user_id;
                    $_SESSION['username']=$name;
                    //echo '<p style="color: red;  font-weight: bold; font-size: 20px"><br>Insert Data Successfull</p>';
                    header("Location: index.php");
                }catch(mysqli_sql_exception){
                    echo'<p style="color: red;  font-weight: bold; font-size: 20px; margin-top:-8%"><br>Registration Unsuccessfull..!</p>';
                    
                }
            } 
        }
        mysqli_close($conn);
        ?>
   </form>
</body>
</html>