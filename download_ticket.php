<?php
ob_start(); 

session_start();

require_once('tcpdf/tcpdf.php');
include "Database.php"; 

// ---  Get Booking Data ---
if (empty($_GET['custemer_id'])) {
    die("Invalid request. No booking ID provided.");
}
$custemer_id = $_GET['custemer_id'];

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

// ---  Prepare the QR Code Image for Embedding ---
$qrFile = __DIR__. '/qrcodes/qr.jpeg';

if (!file_exists($qrFile)) {
    die("Error: Default QR code image not found. Please ensure 'qrcodes/qr.jpeg' exists.");
}

// Read the image data and encode it in Base64 for embedding directly into HTML.
$qrImageData = base64_encode(file_get_contents($qrFile));

// ---  Create the PDF Document ---
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'A5', true, 'UTF-8', false);

$pdf->SetCreator('Cinema World');
$pdf->SetTitle('Movie Ticket - ' . $row['movie']);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);
$pdf->AddPage();

// ---  Build the Ticket ---

$html = '
<style>
    .header {
        text-align: center;
        margin-bottom: 10px;
    }
    .header .cinema-name {
        font-family: helvetica;
        font-weight: bold;
        font-size: 24pt;
        color: #000000;
    }
    .header .address {
        font-family: helvetica;
        font-size: 10pt;
        color: #555555;
    }
    .separator {
        border-bottom: 1px dashed #cccccc;
        margin-top: 10px;
        margin-bottom: 20px;
    }
    .movie-title {
        text-align: center;
        font-family: helvetica;
        font-weight: bold;
        font-size: 20pt;
        margin-bottom: 25px;
        color: #000000;
    }
    .details-title {
        font-family: helvetica;
        font-weight: bold;
        font-size: 14pt;
        color: #000000;
        margin-bottom: 10px;
    }
    .details-table {
        width: 100%;
        font-family: helvetica;
        font-size: 11pt;
    }
    .details-table .label {
        font-weight: bold;
        text-align: left;
        color: #333333;
    }
    .details-table .value {
        text-align: right;
    }
    .main-layout {
        width: 100%;
    }
    .main-layout .left-col {
        width: 60%;
    }
    .main-layout .right-col {
        width: 40%;
        text-align: right;
    }
</style>

<!-- Main Ticket Body -->
<div class="header">
    <div class="cinema-name">Cinema World</div>
    <div class="address">Near Upansna Circle, Surendranagar</div>
</div>

<div class="separator"></div>

<div class="movie-title">' . htmlspecialchars($row['movie']) . '</div>

<table class="main-layout">
    <tr>
        <td class="left-col">
            <div class="details-title">Booking Details</div>
            <table class="details-table" cellpadding="5">
                <tr>
                    <td class="label">Booking ID</td>
                    <td class="value">' . htmlspecialchars($row['custemer_id']) . '</td>
                </tr>
                <tr>
                    <td class="label">Date & Time</td>
                    <td class="value">' . htmlspecialchars($row['booking_date']) . ' at ' . htmlspecialchars($row['show_time']) . '</td>
                </tr>
                <tr>
                    <td class="label">Theater / Screen</td>
                    <td class="value">No. ' . htmlspecialchars($row['theater']) . '</td>
                </tr>
                <tr>
                    <td class="label">Seats</td>
                    <td class="value">' . htmlspecialchars($row['seat']) . ' (' . htmlspecialchars($row['totalseat']) . ' total)</td>
                </tr>
                <tr>
                    <td class="label">Amount Paid</td>
                    <td class="value">RS. ' . htmlspecialchars($row['price']) . '/-</td>
                </tr>
            </table>
        </td>
        <td class="right-col">
            <!-- The QR code is now part of the HTML flow, ensuring perfect alignment -->
            <img src="@' . $qrImageData . '" width="150" height="150">
        </td>
    </tr>
</table>
';

// Write the complete HTML structure to the PDF in one go.
$pdf->writeHTML($html, true, false, true, false, '');

// ---  Send the PDF to the Browser ---
ob_end_clean();
$pdf->Output('Ticket_' . $row['custemer_id'] . '.pdf', 'D');

exit();