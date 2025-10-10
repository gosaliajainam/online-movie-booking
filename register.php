<?php
include_once "Database.php";
session_start();

// --- 1. Check Username Availability ---
if(isset($_POST['check_username'])){
    $username = trim($_POST['check_username']);
    $stmt = $conn->prepare("SELECT username FROM user WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows>0){
        // Suggest alternatives
        $suggestions = [];
        for ($i=1;$i<=5;$i++){
            $newName = $username.rand(1,99);
            $check = $conn->prepare("SELECT username FROM user WHERE username=?");
            $check->bind_param("s",$newName);
            $check->execute();
            $check->store_result();
            if($check->num_rows==0) $suggestions[] = $newName;
            if(count($suggestions)==3) break;
        }
        echo "Username already taken. Try: ".implode(", ", $suggestions);
    } else {
        echo "available";
    }
    exit();
}

// --- 2. Handle Registration ---
if(isset($_POST['username']) && isset($_POST['email'])){
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['number']);
    $city     = trim($_POST['city']);
    $password = $_POST['password'];

    // --- Email Check ---
    $stmt = $conn->prepare("SELECT id FROM user WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows>0){
        echo "This email address is already registered. Please use a different email or log in.";
        exit();
    }

    // --- Password Validation ---
    if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)){
        echo "Password does not meet requirements";
        exit();
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // --- Handle Image Upload ---
    $img = "";
    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $filename = basename($_FILES['image']['name']);
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $image_ext = ['jpg','png','jpeg','gif'];
        if(in_array($file_extension, $image_ext)){
            $location = 'admin/image/'.$filename;
            if(move_uploaded_file($_FILES['image']['tmp_name'], $location)){
                $img = $filename;
            }
        }
    }

    // --- Insert User ---
    $stmt = $conn->prepare("INSERT INTO user (username,email,mobile,city,password,image) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssss",$username,$email,$mobile,$city,$hashedPassword,$img);
    if($stmt->execute()){
        echo "success";
    } else {
        echo "Error during registration. Try again.";
    }
    exit();
}
?>
