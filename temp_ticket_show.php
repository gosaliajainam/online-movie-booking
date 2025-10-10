<?php
session_start();
if (!isset($_SESSION['uname'])) {
    header("location:index.php");
    exit();
}

include "Database.php";  // Make sure this file defines $conn correctly
require __DIR__. '/vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Check if custemer_id is set in session
if (!isset($_SESSION['custemer_id'])) {
    die("Booking not found. Please book a ticket first.");
}
$custemer_id = $_SESSION['custemer_id'];

// Use prepared statements for security
$stmt = $conn->prepare("
    SELECT c.movie, c.booking_date, c.show_time, c.seat, c.totalseat, c.price, c.payment_date, c.custemer_id,
           u.username, u.email, u.mobile, u.city, t.theater
    FROM customers c
    INNER JOIN user u ON c.uid = u.id
    INNER JOIN theater_show t ON c.show_time = t.show
    WHERE c.custemer_id = ?
");
$stmt->bind_param("s", $custemer_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Booking not found.");
}
$stmt->close();

// Prepare QR data (for generation if activated)
$qrData = "Booking ID: " . $row['custemer_id'] . "\n"
        . "Movie: " . $row['movie'] . "\n"
        . "Seats: " . $row['seat'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Ticket</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-color: #4f46e5;
            --background-color: #f3f4f6;
            --card-background: #ffffff;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --border-color: #e5e7eb;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: var(--background-color);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            padding: 2rem;
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2rem;
            text-align: center;
        }

        .ticket-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background-color: var(--card-background);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .ticket-main {
            flex-grow: 1;
            padding: 2.5rem;
            border-right: 2px dashed var(--border-color);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }
        .ticket-header .logo {
            max-width: 120px;
        }
        .ticket-header .cinema-info {
            text-align: right;
        }
        .ticket-header .cinema-info h6 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        .ticket-header .cinema-info p {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .movie-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
            margin-bottom: 2rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .detail-item dt {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .detail-item dd {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .ticket-stub {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            width: 300px;
            padding: 2.5rem;
            background-color: #f9fafb;
        }

        .qr-code {
            width: 180px;
            height: 180px;
            border-radius: 8px;
        }

        .stub-info {
            text-align: center;
        }
        .stub-info dt {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .stub-info dd {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            word-break: break-all;
        }
        
        .download-section {
            width: 100%;
            text-align: center;
            margin-top: 2.5rem;
        }
        .btn-download {
            display: inline-block;
            background-color: var(--brand-color);
            color: #fff;
            text-decoration: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .btn-download:hover {
            background-color: #4338ca;
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 900px) {
            .ticket-container {
                flex-direction: column;
            }
            .ticket-main {
                border-right: none;
                border-bottom: 2px dashed var(--border-color);
            }
            .ticket-stub {
                width: 100%;
                flex-direction: row;
                justify-content: space-around;
                align-items: center;
            }
        }
        @media (max-width: 600px) {
            body { padding: 1rem; }
            .page-title { font-size: 1.75rem; }
            .ticket-main, .ticket-stub { padding: 1.5rem; }
            .movie-title { font-size: 1.75rem; }
            .details-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .ticket-stub { flex-direction: column; gap: 2rem; }
        }

    </style>
</head>
<body>

    <h1 class="page-title">Your Movie Ticket</h1>

    <div class="ticket-container">
        <!-- Main Ticket Information -->
        <main class="ticket-main">
            <header class="ticket-header">
                <img src="img/logo.png" alt="Cinema Logo" class="logo">
                <div class="cinema-info">
                    <h6>Cinema World</h6>
                    <p>Near Upansna Circle, Surendranagar</p>
                </div>
            </header>

            <h2 class="movie-title"><?php echo htmlspecialchars($row['movie']); ?></h2>

            <dl class="details-grid">
                <div class="detail-item">
                    <dt>Date & Time</dt>
                    <dd><?php echo htmlspecialchars($row['booking_date']); ?> at <?php echo htmlspecialchars($row['show_time']); ?></dd>
                </div>
                <div class="detail-item">
                    <dt>Screen</dt>
                    <dd>Theater #<?php echo htmlspecialchars($row['theater']); ?></dd>
                </div>
                <div class="detail-item">
                    <dt>Seats</dt>
                    <dd><?php echo htmlspecialchars($row['seat']); ?> (<?php echo htmlspecialchars($row['totalseat']); ?> Total)</dd>
                </div>
                <div class="detail-item">
                    <dt>Total Price</dt>
                    <dd>RS. <?php echo htmlspecialchars($row['price']); ?>/-</dd>
                </div>
                <div class="detail-item">
                    <dt>Name</dt>
                    <dd><?php echo htmlspecialchars($row['username']); ?></dd>
                </div>
                <div class="detail-item">
                    <dt>Contact</dt>
                    <dd><?php echo htmlspecialchars($row['email']); ?></dd>
                </div>
            </dl>
        </main>
        
        <!-- Ticket Stub / QR Code -->
        <aside class="ticket-stub">
            <div class="stub-info">
                <dt>Booking ID</dt>
                <dd><?php echo htmlspecialchars($row['custemer_id']); ?></dd>
            </div>
            <img src="qrcodes/qr.jpeg" alt="Ticket QR Code" class="qr-code">
        </aside>
    </div>

    <div class="download-section">
        <a href="download_ticket.php?custemer_id=<?php echo urlencode($row['custemer_id']); ?>" class="btn-download">Download Ticket (PDF)</a>
    </div>

</body>
</html>