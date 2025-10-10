<?php
session_start();
include_once 'Database.php'; // include your DB connection

$response = array();

if(isset($_POST['admin_register']) && $_POST['admin_register'] == 1) {
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $cpassword = trim($_POST['cpassword']);
    
    // Basic validation
    if(empty($name) || empty($email) || empty($password) || empty($cpassword)) {
        $response['status'] = 303;
        $response['message'] = "All fields are required!";
        echo json_encode($response);
        exit;
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['status'] = 303;
        $response['message'] = "Invalid email format!";
        echo json_encode($response);
        exit;
    }
    
    if($password !== $cpassword) {
        $response['status'] = 303;
        $response['message'] = "Passwords do not match!";
        echo json_encode($response);
        exit;
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0) {
        $response['status'] = 303;
        $response['message'] = "Email already registered!";
        echo json_encode($response);
        exit;
    }
    $stmt->close();
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin into database
    $stmt = $conn->prepare("INSERT INTO admin (name, email, password, is_active) VALUES (?, ?, ?, '1')");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    
    if($stmt->execute()) {
        $response['status'] = 202;
        $response['message'] = "Admin registered successfully!";
    } else {
        $response['status'] = 303;
        $response['message'] = "Registration failed. Try again.";
    }
    
    if(!$stmt->execute()){
    $response['status'] = 303;
    $response['message'] = "Registration failed: ".$stmt->error;
    echo json_encode($response);
    exit;
}
    $stmt->close();
    echo json_encode($response);
    exit;
}
?>
