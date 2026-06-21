<?php
   $hostname="localhost";
   $username="root";
   $password="";
   $dbname="project";
   
   $conn = mysqli_connect($hostname,$username,$password,$dbname);
   if (!$conn)
   {
       echo("something went wrong");
   }
?>