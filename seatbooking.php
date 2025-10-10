<?php session_start(); 
// Save GET values to session if they exist
if (isset($_GET['id'])) $_SESSION['last_movie_pass'] = $_GET['id'];
if (isset($_GET['movie'])) $_SESSION['last_movie_name'] = $_GET['movie'];
if (isset($_GET['time'])) $_SESSION['last_movie_time'] = $_GET['time'];
if (isset($_GET['date'])) $_SESSION['last_movie_date'] = $_GET['date'];

// Fallback to session if GET not available (back navigation)
$movie = $_GET['movie'] ?? $_SESSION['last_movie_name'] ?? 'Not Set';
$time = $_GET['time'] ?? $_SESSION['last_movie_time'] ?? 'Not Set';
$date = $_GET['date'] ?? $_SESSION['last_movie_date'] ?? 'Not Set';
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo "Movie - ".$movie.", Time - ".$time;?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <link rel="stylesheet" href="./css/seatbooking.css" type="text/css">  
    <link rel="stylesheet" href="./css/breadcrumb.css">

    <style> 
        .seatCharts-container {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }
        .booking-summary {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            position: sticky;
            top: 20px;
        }
        .front {
            background-color: #6c757d;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 1.1rem;
            margin-bottom: 25px;
            border-radius: 5px;
        }
        .seat-row {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
            justify-content: center;
        }
        .seat-row-label {
            width: 30px;
            font-weight: bold;
            color: #6c757d;
        }
        .seats-group {
            display: flex;
            flex-wrap: nowrap;
        }
        .aisle {
            width: 50px; 
        }
        /* checkboxes */
        .larger {
            -webkit-appearance: none;
            appearance: none;
            width: 28px;
            height: 28px;
            border: 2px solid #ced4da;
            border-radius: 5px;
            cursor: pointer;
            margin: 4px;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .larger:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .larger:disabled {
            background-color: #dc3545;
            border-color: #dc3545;
            cursor: not-allowed;
        }

        /* Summary Table */
        .summary-table td {
            padding: 10px 5px;
            vertical-align: middle;
        }
        .summary-table .label {
            font-size: 1.2rem;
            font-weight: 600;
            color: #0d6efd;
        }
        .summary-table .form-control {
            font-size: 1.2rem;
            font-weight: 500;
            text-align: center;
            border: none;
            background: none;
        }
        .summary-table .form-control::placeholder{
            font-size: 1.2rem;
            font-weight: 500;
            text-align: center;
        }
        .summary-table .value {
            font-size: 1.2rem;
            font-weight: 500;
            text-align: center;
        }
        .summary-table input {
            text-align: left !important;
        }

        @media (max-width: 576px) {
            .larger {
                width: 20px;
                height: 20px;
                margin: 2px;
            }
            .aisle {
                 width: 20px;
            }
        }
    </style>
</head>

<body>
    <?php
        include("breadcrumb.php");
        generateBreadcrumbs("seatbooking");
    ?>


    <div class="seat_heading">
        <h3><center>BOOK YOUR SEAT NOW</center></h3>
    </div>

    <?php
        include_once 'Database.php'; 
        
        $stmt = $conn->prepare("SELECT seat FROM customers WHERE show_time=? AND movie=? AND booking_date=? AND status='confirmed'");
        $stmt->bind_param("sss", $time, $movie, $date);
        $stmt->execute();
        $result = $stmt->get_result();

        $booked_seats = "";
        if ($result) {
            while($row = mysqli_fetch_assoc($result)) {
                $booked_seats .= $row['seat'] . ",";
            }
}

    ?>

    <form method="post" class="mb-4 text-center">
        <input type="hidden" name="t1" value="<?php echo rtrim($booked_seats, ','); ?>">
        <input type="submit" name="submit" class="btn btn-primary" value="Check Available Seats">
    </form>
    <hr>

    <?php if(isset($_POST['submit'])): 
        $seats = $_POST['t1'];
        $seats1 = explode(",", $seats);
    ?>

    <form action="payment.php" method="post">
        <div class="container">
            <div class="row">
                <!-- SEAT SELECTION (LEFT SIDE) -->
                <div class="col-lg-8 col-md-12 mb-4">
                    <div class="seatCharts-container">
                        <div class="front">SCREEN</div>
                        <center><p id="notvalid" style="color: red; font-size: 18px;"></p></center>

                        <!-- Platinum Seats -->
                        <div class="seat_type">Platinum : 300</div>
                        <?php 
                        $rows = ['A'];
                        foreach ($rows as $row): ?>
                        <div class="seat-row">
                            <div class="seat-row-label"><?php echo $row; ?></div>
                            <div class="seats-group">
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                            <div class="aisle"></div>
                            <div class="seats-group">
                                <?php for ($i = 7; $i <= 12; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Gold Seats -->
                        <div class="seat_type">Gold : 150</div>
                        <?php 
                        $rows = ['B', 'C', 'D', 'E', 'F'];
                        foreach ($rows as $row): ?>
                        <div class="seat-row">
                            <div class="seat-row-label"><?php echo $row; ?></div>
                            <div class="seats-group">
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                            <div class="aisle"></div>
                            <div class="seats-group">
                                <?php for ($i = 7; $i <= 12; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Silver Seats -->
                        <div class="seat_type">Silver : 100</div>
                        <?php 
                        $rows = ['G', 'H', 'I'];
                        foreach ($rows as $row): ?>
                        <div class="seat-row">
                            <div class="seat-row-label"><?php echo $row; ?></div>
                            <div class="seats-group">
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                            <div class="aisle"></div>
                            <div class="seats-group">
                                <?php for ($i = 7; $i <= 12; $i++): ?>
                                    <td><input type="checkbox" class="larger" name="seat[]" value="<?php echo $row.$i; ?>" <?php if(in_array($row.$i, $seats1)) echo "disabled"; ?>></td>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- BOOKING SUMMARY (RIGHT SIDE) -->
                <div class="col-lg-4 col-md-12">
                    <div class="booking-summary">
                        <table class="w-100 summary-table">
                            <tr>
                                <td class="label">Movie:</td>
                                <td class="value"><?php echo $movie;?></td>
                            </tr>
                            <tr>
                                <td class="label">Time:</td>
                                <td class="value"><?php echo $time;?></td>
                            </tr>
                            <tr>
                                <td class="label">Date:</td>
                                <td class="value"><?php echo $date;?></td>
                            </tr>
                            <tr>
                                <td class="label">Seat:</td>
                                <td class="form-control" id="selectedtext" name="seats">No seats selected</td>
                            </tr>
                            <tr>
                                <td class="label">Total:</td>
                                <td class="form-control" id="count" name="totalseat">0</td>
                            </tr>  
                        </table>
                        
                        <input type="hidden" name="movie" value="<?php echo $movie;?>">
                        <input type="hidden" name="show" value="<?php echo $time;?>">
                        <input type="hidden" name="date" value="<?php echo $date;?>">  <!-- add a hidden field for the date -->
                        
                        <div class="mt-4">
                        <?php if (!isset($_SESSION['uname'])): ?>
                            <a data-bs-toggle="modal" data-bs-target="#loginModal" class="btn btn-primary w-100">Payment Now</a>
                        <?php else: ?>
                            <input type="submit" value="Payment Now" name="submit" class="btn btn-primary w-100">
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <?php endif; ?>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-center p-4">
                <div class="modal-body">
                    <h3>You need to login first!</h3>
                    <a class="btn btn-primary mt-3" href="login_form.php">Go to Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.larger');
            const selectedText = document.getElementById('selectedtext');
            const countInput = document.getElementById('count');
            const notValid = document.getElementById('notvalid');

            const bookedSeats = <?php echo json_encode($seats1); ?>;

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('click', function() {
                    const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
                    const selectedSeats = checkedBoxes.map(cb => cb.value);

                    selectedText.innerHTML = selectedSeats.join(', ');

                    const count = selectedSeats.length;
                    countInput.innerHTML = count;

                    // Show warning and disable unselected checkboxes if limit(8) reached
                    if (count >= 8) {
                        notValid.textContent = "Maximum of 8 seats can be selected.";
                        checkboxes.forEach(cb => {
                            if (!cb.checked) cb.disabled = true;
                        });
                    } else {
                        notValid.textContent = "";
                        checkboxes.forEach(cb => {
                            if (!cb.checked && !bookedSeats.includes(cb.value)) {
                                cb.disabled = false;
                            }
                        });
                    }
                });
            });
        });
    </script>

</body>
</html>