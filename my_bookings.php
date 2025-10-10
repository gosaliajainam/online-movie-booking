<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("location:login_form.php");
    exit;
}

include_once 'Database.php';

// ===================================================================
// START: HANDLE BOOKING CANCELLATION
// This logic runs first if a cancellation link is clicked.
// ===================================================================
if (isset($_GET['cancel_id']) && is_numeric($_GET['cancel_id'])) {
    $booking_id_to_cancel = (int)$_GET['cancel_id'];
    $username = $_SESSION['uname'];

    // Security check: First, get the current user's ID
    $user_id = null;
    $user_stmt = $conn->prepare("SELECT id FROM user WHERE username = ?");
    $user_stmt->bind_param("s", $username);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    if ($user_row = $user_result->fetch_assoc()) {
        $user_id = $user_row['id'];
    }
    $user_stmt->close();

    // Only proceed if we have a valid user ID
    if ($user_id) {
        // Prepare a DELETE statement that ONLY deletes if the booking ID and user ID match
        $delete_stmt = $conn->prepare("DELETE FROM customers WHERE id = ? AND uid = ?");
        $delete_stmt->bind_param("ii", $booking_id_to_cancel, $user_id);
        
        if ($delete_stmt->execute() && $delete_stmt->affected_rows > 0) {
            $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Booking cancelled successfully!'];
        } else {
            $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Failed to cancel booking. It may have already been cancelled or does not exist.'];
        }
        $delete_stmt->close();
    } else {
        $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Could not verify user. Cancellation failed.'];
    }
    
    // Redirect back to the same page without the GET parameter to prevent re-deleting on refresh
    header("Location: my_bookings.php");
    exit;
}
// ===================================================================
// END: HANDLE BOOKING CANCELLATION
// ===================================================================

// --- Fetch all remaining bookings for display ---
$username = $_SESSION['uname'];
$bookings = [];

$booking_query = "SELECT c.id, c.movie, c.show_time, c.seat, c.price, c.booking_date, c.totalseat, c.status, c.refund_amount 
                  FROM customers AS c 
                  INNER JOIN user AS u ON c.uid = u.id 
                  WHERE u.username = ? 
                  ORDER BY c.id DESC";

$booking_stmt = $conn->prepare($booking_query);
$booking_stmt->bind_param("s", $username);
$booking_stmt->execute();
$booking_result = $booking_stmt->get_result();

if ($booking_result) {
    while ($row = $booking_result->fetch_assoc()) {
        // Calculate total seats from the 'seat' string
        $row['total_seat'] = !empty($row['seat']) ? count(explode(',', $row['seat'])) : 0;
        $bookings[] = $row;
    }
}
$booking_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Inox Theatre</title>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    
    <style>
        :root {
            --theme-primary-blue: #3498db;
            --theme-text-dark: #212529;
            --theme-light-gray-bg: #f8f9fa;
            --theme-card-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
            --theme-border-color: #dee2e6;
            --theme-success-green: #198754;
            --theme-danger-red: #dc3545; /* Added for cancel button */
        }
        .page-banner { padding: 80px 0; background-color: var(--theme-light-gray-bg); text-align: center; border-bottom: 1px solid var(--theme-border-color); }
        .page-banner h1 { font-size: 42px; font-weight: 800; color: var(--theme-text-dark); }
        .page-banner p { font-size: 18px; color: #6c757d; }
        .bookings-section { padding: 60px 0; }
        .section-heading-bar { font-size: 28px; font-weight: 800; color: var(--theme-text-dark); text-transform: uppercase; position: relative; padding-left: 25px; margin-bottom: 40px; }
        .section-heading-bar::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 6px; height: 90%; background-color: var(--theme-primary-blue); border-radius: 3px; }
        .booking-card { display: flex; background: #fff; border-radius: 12px; box-shadow: var(--theme-card-shadow); margin-bottom: 30px; overflow: hidden; transition: all 0.3s ease; }
        .booking-card:hover { transform: translateY(-5px); box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1); }
        .booking-poster { flex: 0 0 150px; background-color: #e9ecef; }
        .booking-poster img { width: 100%; height: 100%; object-fit: cover; }
        .booking-details { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        .booking-details h5 { font-size: 22px; font-weight: 700; color: var(--theme-text-dark); margin-bottom: 15px; }
        .details-list { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .details-list li { font-size: 15px; }
        .details-list .label { display: block; font-weight: 600; color: #6c757d; margin-bottom: 2px; }
        .details-list .value { font-weight: 700; color: var(--theme-text-dark); }
        .booking-footer { margin-top: auto; padding-top: 20px; border-top: 1px solid var(--theme-border-color); display: flex; justify-content: space-between; align-items: center; }
        .booking-price { font-size: 24px; font-weight: 800; color: var(--theme-primary-blue); }
        .booking-status-group { display: flex; align-items: center; gap: 15px; }
        .booking-status { font-weight: 700; padding: 6px 15px; border-radius: 50px; background-color: var(--theme-success-green); color: #fff; font-size: 14px; }
        .btn-cancel { background-color: transparent; border: 1px solid var(--theme-danger-red); color: var(--theme-danger-red); font-size: 14px; font-weight: 700; padding: 5px 15px; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; }
        .btn-cancel:hover { background-color: var(--theme-danger-red); color: #fff; }
        .no-bookings-card { text-align: center; padding: 50px; background: #fff; border-radius: 12px; box-shadow: var(--theme-card-shadow); }
        .no-bookings-card .icon { font-size: 4rem; color: var(--theme-primary-blue); margin-bottom: 20px; }
        .no-bookings-card h4 { font-weight: 700; color: var(--theme-text-dark); }
        .no-bookings-card p { color: #6c757d; margin-bottom: 25px; }
        @media (max-width: 767px) {
            .booking-card { flex-direction: column; }
            .booking-poster { width: 100%; flex-basis: 250px; }
            .details-list { grid-template-columns: 1fr; }
            .booking-footer { flex-direction: column; align-items: flex-start; gap: 15px; }
        }
        .booking-card {
            flex-direction: row;
        }
        .booking-poster {
            width: 100%;
            max-width: 250px; /* optional */
        }
        @media (max-width: 767px) {
            .booking-card { flex-direction: column; }
            .booking-poster { width: 100%; flex-basis: 250px; }
        }

    </style>
    <script> window.chtlConfig = { chatbotId: "2534364457" } </script>
    <script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>
</head>
<body>
  
<?php include("header.php");?>
        
<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>My Bookings</h1>
        <p>Here is a list of all your movie tickets.</p>
    </div>
</section>

<!-- Main Bookings Section -->
<!-- Main Bookings Section -->
<section class="bookings-section">
    <div class="container">

        <?php
            // Show refund success message (if redirected from cancel_booking.php)
            if (isset($_GET['status']) && $_GET['status'] === 'cancel_success' && isset($_GET['refund'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                echo 'Booking cancelled successfully. Refund amount: Rs. ' . htmlspecialchars($_GET['refund']) . '/=';
                echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                echo '</div>';
            }
        ?>

        <!-- Flash Message Display -->
        <?php
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            $alert_class = ($message['type'] === 'success') ? 'alert-success' : 'alert-danger';
            echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($message['text']);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <!-- Header Row with Edit Profile Button -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2 class="section-heading-bar mb-0">Booking History</h2>
            </div>
        </div>
        
        <div class="row">
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $booking): ?>
                    <div class="col-lg-12 mb-4">
                        <div class="booking-card">
                            <div class="booking-poster">
                                <?php
                                    $movie_image = 'https://via.placeholder.com/150x225.png?text=No+Image';
                                    $movie_stmt = $conn->prepare("SELECT image FROM add_movie WHERE movie_name = ?");
                                    $movie_stmt->bind_param("s", $booking['movie']);
                                    $movie_stmt->execute();
                                    $movie_result = $movie_stmt->get_result();
                                    if ($movie_row = $movie_result->fetch_assoc()) { $movie_image = 'admin/image/' . htmlspecialchars($movie_row['image']); }
                                    $movie_stmt->close();
                                ?>
                                <img src="<?= $movie_image ?>" alt="<?= htmlspecialchars($booking['movie']) ?>">
                            </div>
                            <div class="booking-details">
                                <h5><?= htmlspecialchars($booking['movie']) ?></h5>
                                <ul class="details-list">
                                    <li><span class="label">Date & Time : </span><span class="value"><?= date("M d, Y", strtotime($booking['booking_date'])) ?> at <?= htmlspecialchars($booking['show_time']) ?></span></li>
                                    <li><span class="label">Seats : </span><span class="value"><?= htmlspecialchars($booking['seat']) ?> (<?= htmlspecialchars($booking['totalseat']) ?> Total)</span></li>
                                </ul>
                                <?php
                                    $isToday = (date('Y-m-d') === date('Y-m-d', strtotime($booking['booking_date'])));
                                ?>

                                <div class="booking-footer">
                                <div class="booking-price">Rs. <?= htmlspecialchars($booking['price']) ?>/=</div>
                                
                                <div class="booking-status-group">
                                    <div class="booking-status" 
                                        style="background-color: <?= $booking['status'] === 'cancelled' ? '#dc3545' : '#198754'; ?>">
                                        <?= ucfirst($booking['status'] ?? 'Confirmed') ?>
                                        <?php if($booking['status'] === 'cancelled' && !empty($booking['refund_amount'])): ?>
                                            | Refunded: Rs. <?= htmlspecialchars($booking['refund_amount']) ?>/=
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($booking['status'] !== 'cancelled'): ?>
                                        <a href="cancel_booking.php?booking_id=<?= $booking['id'] ?>" 
                                        class="btn-cancel"
                                        onclick="return confirmCancel('<?= htmlspecialchars($username) ?>', <?= $isToday ? 'true' : 'false' ?>);">
                                        Cancel
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="no-bookings-card">
                        <div class="icon"><i class="fa fa-ticket"></i></div>
                        <h4>You have no bookings yet.</h4>
                        <p>All your purchased tickets will appear here.</p>
                        <a href="allmovie.php" class="btn btn-primary">Book a Movie</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include("footer.php");?>

<!-- All necessary JS Plugins -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script> <!-- Use bundle for alerts -->
<script src="js/main.js"></script>
<script>
function confirmCancel(username, isToday) {
    let message;
    if (isToday) {
        message = `Hi, ${username}! 👋\n\nPlease note that cancellations made on the same day of your show are eligible for only a 70% refund.\n\nAre you sure you still want to cancel your booking?`;
    } else {
        message = `Hi, ${username}! 👋\n\nAre you sure you want to cancel your booking? A full refund will be issued.`;
    }
    return confirm(message);
}
</script>
</body>
</html>