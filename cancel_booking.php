<?php
ini_set('display_errors', 1); 
error_reporting(E_ALL);       
session_start();

if (!isset($_SESSION['uname'])) {
    header("Location: login_form.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php?error=missingid");
    exit();
}

include 'Database.php'; 

$bookingId = $_GET['booking_id'];
$username = $_SESSION['uname']; 

// Verify that the booking belongs to the logged-in user
$userQuery = "SELECT id FROM user WHERE username = ?";
$userStmt = $conn->prepare($userQuery);
$userStmt->bind_param("s", $username);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 0) {
    header("Location: my_bookings.php?error=invaliduser");
    exit();
}
$user = $userResult->fetch_assoc();
$userId = $user['id'];
$userStmt->close();

// Fetch booking details (price + booking_date)
$bookingQuery = "SELECT price, booking_date FROM customers WHERE id = ? AND uid = ?";
$bookingStmt = $conn->prepare($bookingQuery);
$bookingStmt->bind_param("ii", $bookingId, $userId);
$bookingStmt->execute();
$bookingResult = $bookingStmt->get_result();

if ($bookingResult->num_rows === 0) {
    header("Location: my_bookings.php?error=notfound");
    exit();
}
$booking = $bookingResult->fetch_assoc();
$bookingStmt->close();

$price = (float)$booking['price'];
$movieDate = $booking['booking_date'];
$today = date('Y-m-d');

// Calculate refund amount
if ($movieDate === $today) {
    $refundAmount = $price * 0.70; // 70% refund for same-day cancellations
} else {
    $refundAmount = $price; // Full refund otherwise
}

// Update booking: mark as cancelled + store refund amount
$updateQuery = "UPDATE customers 
                SET status = 'cancelled', refund_amount = ? 
                WHERE id = ? AND uid = ?";
$updateStmt = $conn->prepare($updateQuery);
$updateStmt->bind_param("dii", $refundAmount, $bookingId, $userId); 

if ($updateStmt->execute()) {
    header("Location: my_bookings.php?status=cancel_success&refund=" . urlencode($refundAmount));
} else {
    header("Location: my_bookings.php?error=db_error");
}

exit();
?>
