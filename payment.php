<?php 
    session_start();  
    if (!isset($_SESSION['uname'])) {
      header("location:login_form.php");
      exit;
    }
    
    // --- Data Processing (moved to the top for cleanliness) ---
    include_once 'Database.php'; 
    $username = $_SESSION['uname'];
    $user_details = [];
    $movie_details = [];

    if (isset($_POST['submit'])) {
        $show = $_POST['show'];
        $result = mysqli_query($conn, "SELECT email, mobile, city FROM user WHERE username = '".mysqli_real_escape_string($conn, $username)."'");

        $seats1 = implode(",", $_POST["seat"]);
        $seats_array = explode(",", $seats1);
        $price = 0;
        
        // Calculate price
        foreach ($seats_array as $seat) {
            $row_char = substr($seat, 0, 1);
            if (in_array($row_char, ['A'])) {
                $price += 300;
            } elseif (in_array($row_char, ['B', 'C', 'D', 'E', 'F'])) {
                $price += 150;
            } else {
                $price += 100;
            }
        }

        if (mysqli_num_rows($result) > 0) {
            $user_row = mysqli_fetch_assoc($result);
            $user_details = [
                'username' => $username,
                'email' => $user_row['email']
            ];
        }

        $movie_details = [
            'movie' => $_POST['movie'],
            'theater' => 1, // Placeholder
            'date' => date("F d, Y", strtotime($_POST['date'])),
            'time' => $_POST['show'],
            'seats' => implode(", ", $_POST["seat"]),
            'total_seats' => count($_POST['seat']),
            'total' => $price
        ];
    } else {
        // Redirect if accessed directly without form data
        header("location: index.php");
        exit;
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Your Booking</title>

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display.swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" type="text/css"> <!-- Your main style -->
    <link rel="stylesheet" href="css/payment.css" type="text/css"> <!-- The new payment style -->
</head>
<body>
    <?php include("header.php"); ?>

    <div class="container payment-page-container">
        <h1 class="page-title">Confirm Your Booking</h1>
        
        <div class="row">
            <!-- Booking Summary Column -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="summary-card">
                    <div class="card-header">
                        <h5><i class="fas fa-receipt"></i> Booking Summary</h5>
                    </div>
                    <div class="card-body">
                        <ul class="summary-list">
                            <li><span class="label">Movie:</span> <span class="value"><?= htmlspecialchars($movie_details['movie']) ?></span></li>
                            <li><span class="label">Theater:</span> <span class="value"><?= htmlspecialchars($movie_details['theater']) ?></span></li>
                            <li><span class="label">Date:</span> <span class="value"><?= htmlspecialchars($movie_details['date']) ?></span></li>
                            <li><span class="label">Time:</span> <span class="value"><?= htmlspecialchars($movie_details['time']) ?></span></li>
                            <li><span class="label">Seats:</span> <span class="value"><?= htmlspecialchars($movie_details['seats']) ?></span></li>
                            <li><span class="label">Total Seats:</span> <span class="value"><?= htmlspecialchars($movie_details['total_seats']) ?></span></li>
                            <hr>
                            <li><span class="label">Username:</span> <span class="value"><?= htmlspecialchars($user_details['username']) ?></span></li>
                            <li><span class="label">Email:</span> <span class="value"><?= htmlspecialchars($user_details['email']) ?></span></li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        Total: Rs.<?= number_format($movie_details['total']) ?>/-
                    </div>
                </div>
            </div>

            <!-- Payment Form Column -->
            <div class="col-lg-6">
                <div class="payment-card">
                    <div class="card-header">
                        <h5>Pay with Credit Card</h5>
                    </div>
                    <div class="card-body">
                        <div class="credit-card-logos">
                            <img src="img/visa.png" alt="Visa">
                            <img src="img/mastercard.png" alt="Mastercard">
                            <img src="img/am.png" alt="American Express">
                            <img src="img/discover.png" alt="Discover">
                        </div>
                        
                        <!-- Hidden fields to pass data to JS/AJAX -->
                        <input type="hidden" id="movie" value="<?= htmlspecialchars($_POST['movie']);?>">
                        <input type="hidden" id="time" value="<?= htmlspecialchars($_POST['show']);?>">
                        <input type="hidden" id="seat" value="<?= htmlspecialchars(implode(",", $_POST["seat"]));?>">
                        <input type="hidden" id="totalseat" value="<?= htmlspecialchars($movie_details['total_seats']); ?>">
                        <input type="hidden" id="price" value="<?= htmlspecialchars($movie_details['total']);?>">
                        <input type="hidden" id="date" value="<?= htmlspecialchars($_POST['date']);?>">

                        <!-- Credit Card Form -->
                        <div class="mb-3">
                            <label for="card_name" class="form-label">Card Owner</label>
                            <input type="text" id="card_name" name="card_name" placeholder="John Doe" class="form-control" required>
                            <div id="validatecardname" class="validation-error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" class="form-control" required>
                            <div id="validatecardnumber" class="validation-error"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Expiration Date</label>
                                <div class="input-group">
                                    <select id="expiry_month" class="form-select">
                                        <option value="" disabled selected>Month</option>
                                        <option value="01">01 - January</option>
                                        <option value="02">02 - February</option>
                                        <option value="03">03 - March</option>
                                        <option value="04">04 - April</option>
                                        <option value="05">05 - May</option>
                                        <option value="06">06 - June</option>
                                        <option value="07">07 - July</option>
                                        <option value="08">08 - August</option>
                                        <option value="09">09 - September</option>
                                        <option value="10">10 - October</option>
                                        <option value="11">11 - November</option>
                                        <option value="12">12 - December</option>
                                    </select>
                                    <select id="expiry_year" class="form-select">
                                        <option value="" disabled selected>Year</option>
                                        <!-- This will be populated by JavaScript -->
                                    </select>
                                </div>
                                <!-- We still need a hidden input to send the combined date -->
                                <input type="hidden" id="ex_date" name="ex_date">
                                <div id="validateexdate" class="validation-error"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="number" id="cvv" name="cvv" placeholder="123" class="form-control" required>
                                <div id="validatecvv" class="validation-error"></div>
                            </div>
                        </div>
                        <div id="msg" class="validation-error mb-3"></div>
                        <button type="button" id="payment" class="btn btn-pay">
                            <i class="fas fa-lock"></i> Pay Securely
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script> <!-- For your template's main JS -->

    <script>
      $(document).ready(function(){

          // --- 1. Populate the Year Dropdown ---
          const yearSelect = $('#expiry_year');
          const currentYear = new Date().getFullYear();
          for (let i = 0; i < 11; i++) { // Current year + next 10 years
              yearSelect.append(`<option value="${currentYear + i}">${currentYear + i}</option>`);
          }

          // --- 2. Combine Month and Year into the Hidden Input ---
          $('#expiry_month, #expiry_year').on('change', function() {
              const month = $('#expiry_month').val();
              const year = $('#expiry_year').val();
              if (month && year) {
                  // Get the last two digits of the year (e.g., 2025 -> 25)
                  const yearShort = year.substring(2);
                  // Set the hidden input value to the "MM / YY" format
                  $('#ex_date').val(`${month} / ${yearShort}`);
              }
          });

          // --- 3. Auto-format Card Number with Spaces ---
          $('#card_number').on('input', function(e) {
              let value = $(this).val().replace(/\D/g, ''); // Remove non-digits
              if (value.length > 16) {
                  value = value.substring(0, 16); // Limit to 16 digits
              }
              let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 '); // Add spaces
              $(this).val(formattedValue);
          });

          // --- 4. Handle Payment Button Click and Form Submission ---
          $("#payment").click(function(e){
              e.preventDefault(); // Prevent default button action

              // Clear previous errors
              $('.validation-error').html('');

              // Get all form data
              var movie = $("#movie").val();
              var time = $("#time").val();
              var seat = $("#seat").val();
              var totalseat = $("#totalseat").val();
              var price = $("#price").val();
              var date = $("#date").val();
              var card_name = $("#card_name").val().trim();
              var card_number = $("#card_number").val().trim();
              var ex_date = $("#ex_date").val().trim(); // This is the hidden field
              var cvv = $("#cvv").val().trim();
              
              // --- Validation ---
              let isValid = true;
              if(card_name == '') {
                  $("#validatecardname").html("Card owner name is required.");
                  isValid = false;
              }
              // Validate the raw digits of the card number
              if(card_number.replace(/\s/g, '').length !== 16) {
                  $("#validatecardnumber").html("A valid 16-digit card number is required.");
                  isValid = false;
              }
              // Validate the combined "MM / YY" format
              if(ex_date == '' || !/^(0[1-9]|1[0-2])\s?\/\s?\d{2}$/.test(ex_date)) {
                  $("#validateexdate").html("Please select a valid month and year.");
                  isValid = false;
              }
              if(cvv == '' || !/^\d{3,4}$/.test(cvv)) {
                  $("#validatecvv").html("A valid 3 or 4 digit CVV is required.");
                  isValid = false;
              }

              if (!isValid) return; // Stop if validation fails

              // --- AJAX POST ---
              $.ajax({
                  url: 'payment_form.php',
                  type: 'POST',
                  data: {
                      movie: movie,
                      time: time,
                      seat: seat,
                      totalseat: totalseat,
                      price: price,
                      date: date,
                      card_name: card_name,
                      card_number: card_number,
                      ex_date: ex_date, // Send the combined "MM / YY" value
                      cvv: cvv
                  },
                  success: function(response){
                      if(response.trim() == '1') {
                          // Redirect on success
                          window.location = "tickes.php";
                      } else {
                          $("#msg").html("Payment failed or an error occurred. Please try again.");
                      }
                  },
                  error: function(){
                      $("#msg").html("An internal server error occurred. Please try again later.");
                  }
              });
          });
      });
      </script>
    <script>
      $(document).ready(function(){
          $("#payment").click(function(e){
              e.preventDefault();

              // ... (your existing click handler code is correct)
              
              var card_name = $("#card_name").val().trim();
              var card_number = $("#card_number").val().trim();
              var ex_date = $("#ex_date").val().trim();
              var cvv = $("#cvv").val().trim();
              
              // ... (your validation logic is correct)
          });
          // START: ADD THIS NEW CODE BLOCK
          // This handles the automatic spacing for the card number.
          $('#card_number').on('input', function(e) {
              // Get the current value, removing any non-digit characters
              let value = $(this).val().replace(/\D/g, '');
              
              // Limit the input to 16 digits
              if (value.length > 16) {
                  value = value.substring(0, 16);
              }

              // Add spaces every 4 digits
              let formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 ');

              // Update the input field with the formatted value
              $(this).val(formattedValue);
          });
          // ======================================================
          // END: ADD THIS NEW CODE BLOCK
          // ======================================================
      });
</script>
</body>
</html>