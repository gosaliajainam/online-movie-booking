<?php
include_once "Database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['feedbackname'] ?? '');
    $email = trim($_POST['feedbackemail'] ?? '');
    $massage = trim($_POST['feedbackmessage'] ?? '');
    $rating = intval($_POST['feedbackrating'] ?? 0);

    if ($name === '' || $email === '' || $massage === '') {
        echo 0;
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, massage, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $massage, $rating);

    if ($stmt->execute()) {
        echo 1; 
    } else {
        echo 0;
    }

    $stmt->close();
}
?>

