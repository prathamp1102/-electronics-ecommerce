<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .error{
          color: red;
        }
.form-container {
  max-width: 400px;
  background-color: #fff;
  padding: 32px 24px;
  font-size: 14px;
  font-family: inherit;
  color: #212121;
  display: flex;
  flex-direction: column;
  gap: 20px;
  box-sizing: border-box;
  border-radius: 10px;
  box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
  margin-left: 38%;
  margin-top: 7%;
  height: 20%;
  
  
}

.form-container button:active {
  scale: 0.95;
}

.form-container .logo-container {
  text-align: center;
  font-weight: 600;
  font-size: 18px;
}

.form-container .form {
  display: flex;
  flex-direction: column;
}

.form-container .form-group {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.form-container .form-group label {
  display: block;
  margin-bottom: 5px;
}

.form-container .form-group input {
  width: 100%;
  padding: 12px 16px;
  border-radius: 6px;
  font-family: inherit;
  border: 1px solid #ccc;
}

.form-container .form-group input::placeholder {
  opacity: 0.5;
}

.form-container .form-group input:focus {
  outline: none;
  border-color: #1778f2;
}

.form-container .form-submit-btn {
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: inherit;
  color: #fff;
  background-color: #212121;
  border: none;
  width: 100%;
  padding: 12px 16px;
  font-size: inherit;
  gap: 8px;
  margin: 12px 0;
  cursor: pointer;
  border-radius: 6px;
  box-shadow: 0px 0px 3px rgba(0, 0, 0, 0.084), 0px 2px 3px rgba(0, 0, 0, 0.168);
  
}

.form-container .form-submit-btn:hover {
  background-color: #313131;
}

.form-container .link {
  color: #1778f2;
  text-decoration: none;
}

.form-container .signup-link {
  align-self: center;
  font-weight: 500;
}

.form-container .signup-link .link {
  font-weight: 400;
}

.form-container .link:hover {
  text-decoration: underline;
}
.body{
    margin-left: auto;
    
}
.form{
   width: 320px;
   
}
.form-container .form-submit-btn{
    width: 300px;
    margin-left: 8%;
}
    
    



    </style>
</head>
<body class="body">
  <?php
    include("database.php");
    $emailErr=$securityque1Err=$securityque2Err=$new_passwordErr=$confirm_new_passwordErr=$matchErr="";
    $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
    $securityque1=filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
    $securityque2=filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
    $new_password=filter_input(INPUT_POST,"new_password",FILTER_SANITIZE_SPECIAL_CHARS);
    $con_password=filter_input(INPUT_POST,"confirm_new_password",FILTER_SANITIZE_SPECIAL_CHARS);
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (empty($_POST["email"]) || empty($_POST["securityque1"]) || empty($_POST["securityque2"]) || empty($_POST["new_password"]) || empty($_POST["confirm_new_password"])) {
               if(empty($_POST["email"]))
                    $emailErr = "Email is required.."; 
                else
                    $emailErr="";
                if(empty($_POST["securityque1"]))
                    $securityque1Err ="Enter Your First Answer..";
                else{
                    $securityque1Err="";
                }
                if(empty($_POST["securityque2"]))
                    $securityque2Err ="Enter Your Second Answer..";
                else{
                    $securityque2Err="";
                }
                }
                if(empty($_POST["new_password"]))
                    $new_passwordErr ="Enter new password..";
                else{
                    $new_passwordErr="";
                }
                if(empty($_POST["confirm_new_password"]))
                    $confirm_new_passwordErr ="Enter confirm new password..";
                else{
                    $confirm_new_passwordErr="";
                }
                if(($_POST["new_password"]) != empty($_POST["confirm_new_password"]))
                    $matchErr ="Password do not match..";
                else{
                    $matchErr="";
                }
        }
  ?>
  <div class="form-container">
      <form class="form" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>">
      <div class="logo-container">
        Forgot Password
      </div><br><br>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="text" id="email" name="email" placeholder="Enter your email" class="input" value="<?php echo htmlspecialchars($email);?>">
          <span class="error"><?php echo $emailErr;?></span>
          <label for="question1">Question 1</label>
          <input type="text" id="question1" name="securityque1" placeholder="Enter Name of your primary school" class="input"value="<?php echo htmlspecialchars($securityque1);?>">
          <span class="error"><?php echo $securityque1Err;?></span>
          <label for="question2">Question 2</label>
          <input type="text" id="question1" name="securityque2" placeholder="Enter Name of your birth place" class="input"value="<?php echo htmlspecialchars($securityque2);?>">
          <span class="error"><?php echo $securityque2Err;?></span>
          <label for="password">New Password</label>
          <input type="password" id="new_password" name="new_password" placeholder="New Password" class="input" value="<?php echo htmlspecialchars($new_password);?>">
          <span class="error"><?php echo $new_passwordErr;?></span>
          <label for="con_password">Confirm New Password</label>
          <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm Password" class="input" value="<?php echo htmlspecialchars($con_password);?>">
          <span class="error"><?php echo $confirm_new_passwordErr;?></span>
          <span class="error"><?php echo $matchErr;?></span>
        </div>
        <button class="form-submit-btn" type="submit">Done</button>
      <?php
        if($_SERVER["REQUEST_METHOD"]=="POST"){
          $email =filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
          $securityque1=filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
          $securityque2=filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
          $new_password=filter_input(INPUT_POST,"new_password",FILTER_SANITIZE_SPECIAL_CHARS);
          $con_password=filter_input(INPUT_POST,"confirm_new_password",FILTER_SANITIZE_SPECIAL_CHARS);
          $new_password_hash = password_hash($new_password,PASSWORD_DEFAULT);
          if(empty($email)){
              echo "";
          }
          elseif(empty($securityque1)){
              echo "";
          }
          elseif(empty($securityque2)){
              echo "";
          }
          elseif(empty($new_password)){
            echo "";
          }
          elseif(empty($con_password)){
            echo "";
          }
          elseif($new_password != $con_password){
            echo "";
          }
          else{
              $sql="select * from user_mast where email='$email' and securityque1='$securityque1' and securityque2='$securityque2'";
              $result= mysqli_query($conn,$sql); 
              if(mysqli_num_rows($result)>0){
                $sql1="UPDATE `user_mast` SET `password`='$new_password_hash' WHERE `email`='$email' AND `securityque1`='$securityque1' AND `securityque2`='$securityque2'";             
                $result1=mysqli_query($conn,$sql1);
                if($result1){
                    /*echo '<p style="color: red;  font-weight: bold; font-size: 20px; margin-top:-8%"><br><br>Password Change Successfully.</p>';*/
                    header("location:login.php");
                }
              }
              else{
                echo '<p style="color: red;  font-weight: bold; font-size: 20px; margin-top:-8%"><br><br>Above data is incorrect.</p>';
              }
          } 
      }
      mysqli_close($conn);
      ?>
      </form>
    </div>
</body>
</html>