<?php
include "Database.php";
session_start();

if (empty($_POST['username']) || empty($_POST['password'])) {
    foreach ($_POST as $key => $value) {
        echo "<li>Please Enter " . htmlspecialchars($key) . ".</li>";
    }
    exit();
}

$input = mysqli_real_escape_string($conn, $_POST['username']); // username or email
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Prepare query to allow either username or email
$stmt = $conn->prepare("SELECT password, username FROM user WHERE username=? OR email=? LIMIT 1");
$stmt->bind_param("ss", $input, $input);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "<li>Invalid Username or password.</li>";
    exit();
}

$stmt->bind_result($hashedPasswordFromDB, $usernameFromDB);
$stmt->fetch();

if (password_verify($password, $hashedPasswordFromDB)) {
    $_SESSION['uname'] = $usernameFromDB; // store username in session
    echo 1; 
} else {
    echo "<li>Invalid Username or password.</li>";
    exit();
}

$stmt->close();
