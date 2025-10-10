<?php
include "Database.php";
session_start();
if($_POST['username'] == '' || $_POST['password'] == ''){
  foreach ($_POST as $key => $value) {
      echo "<li>Please Enter ".$key.".</li>";
  }
  exit();
}

//SQL INJECTION PREVENTING SANITIZED INPUTS
$uname = mysqli_real_escape_string($conn,$_POST['username']);
$password = mysqli_real_escape_string($conn,$_POST['password']);

//QUERY THE DB
$sql_query = "SELECT count(*) as cntUser FROM admin WHERE name='".$uname."' and password='".$password."'";
$result = mysqli_query($conn,$sql_query);
$row = mysqli_fetch_array($result);
$count = $row['cntUser'];
if($row){
     if($count > 0){
        $_SESSION['admin'] = $uname; //CHECK if theres a match in admin table
        echo 1;
    }
}else{
    echo "<li>Invlid Username or password.</li>";
    exit();
}