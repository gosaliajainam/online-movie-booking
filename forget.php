<?php
include "Database.php";

$email = mysqli_real_escape_string($conn,$_POST['email']);
$oldpassword = mysqli_real_escape_string($conn,$_POST['oldpassword']);
$newpassword = mysqli_real_escape_string($conn,$_POST['newpassword']);
// Password strength check
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $newpassword)) {
    die("New password does not meet requirements.");
}
$hashedNewPassword = password_hash($newpassword, PASSWORD_DEFAULT);

// Fetch user by email
$sql_query = "SELECT * FROM user WHERE email='$email'";
$result = mysqli_query($conn,$sql_query);
$row = mysqli_fetch_array($result);

if ($row && password_verify($oldpassword, $row['password'])) {
    $insert_record = mysqli_query($conn, "UPDATE `user` SET `password` = '$hashedNewPassword' WHERE `id` = '{$row['id']}'");
    echo 1;
} else {
    echo "<li>Invalid Username or password.</li>";
    exit();
}