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
        .form{
            height: auto;
        }
        .error{
            color: red;
        }
    </style>
</head>
<body>
<?php
    include("database.php");
        $emailErr= $passwordErr = "";
        $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (empty($_POST["email"]) || empty($_POST["password"])) {
                    if(empty($_POST["email"]))
                        $emailErr = "Email is required.."; 
                    else
                        $emailErr="";
                    if(empty($_POST["passowrd"]))
                        $passwordErr = "Password is required..";
                    else {
                        $passwordErr="";
                    }
                }
            }
    ?>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" class="form" method="POST">
        <h1>LOGIN</h1>
        <input type="email" name="email" class="box" placeholder="name@mail.com" value="<?php echo htmlspecialchars($email);?>">
        <span class="error"><?php echo $emailErr;?></span>

        <input type="password" name="password" class="box" placeholder="Password" value="<?php echo htmlspecialchars($password);?>">
        <span class="error"><?php echo $passwordErr;?></span>

        <input type="submit" value="LOGIN" id="submit"><br>
        <div class="d">
                <a href="#" class="a">Forgot password?</a>
            </div>
            <div class="d">
                <p>Don't have an account?
                <a href="registration.php" class="a">Sign up</a></p>
            </div>
            <!--<div class="d">
                <a href="admin_login.php" class="a">Admin Login Here</a><br><br>
            </div>-->
        <?php
        include("database.php");
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $email =filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
            $password =filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
            //$password_hash = password_hash($password,PASSWORD_DEFAULT);

            if(empty($email)){
                echo "";
            }
            elseif(empty($password)){
                    echo "";
                }
            
            else{


                $sql = "SELECT * FROM admin_mast WHERE email = '$email'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);
                    if ($password === $user["password"]) {
                        $_SESSION['admin_id'] = $user['admin_id'];
                        $_SESSION['admin_name'] = $user['name'];
                        header("Location:admin_index.php");
                        exit;
                    } 
                }


                $sql = "SELECT * FROM user_mast WHERE email = '$email'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);
                    if (password_verify($password, $user["password"])) {
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['username'] = $user['name'];
                        header("Location:index.php");
                        exit;
                    } else {
                        echo '<p style="color: red; font-weight: bold; font-size: 20px"><br>Incorrect password.</p>';
                    }
                } else {
                    echo '<p style="color: red; font-weight: bold; font-size: 20px"><br>Invalid email.</p>';
                }
            }
            
        }
        mysqli_close($conn);
        ?>
    </form>
</body>
</html>