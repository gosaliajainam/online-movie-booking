<?php
session_start();
include_once("Database.php"); // Include database connection

// ===================================================================
// START: FORM PROCESSING LOGIC
// ===================================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['uname'])) {
        http_response_code(403);
        echo "Error: User not logged in.";
        exit;
    }

    $name = mysqli_real_escape_string($conn, $_POST['feedbackname']);
    $email = mysqli_real_escape_string($conn, $_POST['feedbackemail']);
    $message = mysqli_real_escape_string($conn, $_POST['feedbackmessage']);
    $rating = isset($_POST['feedbackrating']) ? (int)$_POST['feedbackrating'] : 0;

    if (empty($name) || empty($email) || empty($message) || $rating < 1 || $rating > 5) {
        http_response_code(400);
        echo "Error: Invalid data provided.";
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, massage, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $message, $rating);
    
    if ($stmt->execute()) {
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Feedback sent successfully! Thank you.'];
        echo "success";
    } else {
        http_response_code(500);
        echo "Error: Database insertion failed. " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
    exit;
}
// ===================================================================
// END: FORM PROCESSING LOGIC
// ===================================================================

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Page</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Your Template's CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    
    
    <style>
        :root {
            --theme-primary-blue: #3498db;
            --light-grey: #f8f9fa;
        }
        .feedback-container {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25); border-color: var(--theme-primary-blue); }
        .btn-primary { background-color: var(--theme-primary-blue); border-color: var(--theme-primary-blue); }
        .btn-primary:hover { background-color: #2980b9; border-color: #2980b9; }
        .star { font-size: 2rem; color: #ccc; cursor: pointer; transition: color 0.2s, transform 0.2s; }
        .star:hover { transform: scale(1.2); }
        .star.selected, .star.hovered { color: #f39c12; }
    </style>
</head>
<body>

<script> window.chtlConfig = { chatbotId: "2534364457" } </script>
<script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>

  
<?php include("header.php");?>
        
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="feedback-container">

                <!-- Flash Message Display -->
                <?php
                if (isset($_SESSION['flash_message'])) {
                    $message = $_SESSION['flash_message'];
                    $alert_class = ($message['type'] === 'success') ? 'alert-success' : 'alert-danger';
                    // Use Bootstrap 4/5 alert classes
                    echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
                    echo htmlspecialchars($message['text']);
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div>';
                    unset($_SESSION['flash_message']);
                }
                ?>

                <div class="row align-items-center">
                    <!-- Feedback Form -->
                    <div class="col-lg-7 mb-5 mb-lg-0">
                        <h2 class="mb-4">Fill the form.<br>It's easy.</h2>
                        <form id="feedbackForm" action="feedback.php" method="POST">
                            <div class="mb-3">
                                <label for="feedbackName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="feedbackName" name="feedbackname" placeholder="Enter your first name" required>
                            </div>
                            <div class="mb-3">
                                <label for="feedbackEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="feedbackEmail" name="feedbackemail" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-3">
                                <label for="feedbackMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="feedbackMessage" name="feedbackmessage" rows="5" placeholder="Write your message" required></textarea>
                            </div>
    
                            <!-- Star Rating -->
                            <div class="mb-4">
                                <label class="form-label">Rate Our Theater</label>
                                <div id="rating-stars" class="d-flex gap-2">
                                    <i class="fa fa-star star" data-value="1"></i>
                                    <i class="fa fa-star star" data-value="2"></i>
                                    <i class="fa fa-star star" data-value="3"></i>
                                    <i class="fa fa-star star" data-value="4"></i>
                                    <i class="fa fa-star star" data-value="5"></i>
                                </div>
                                <input type="hidden" name="feedbackrating" id="feedbackRating" value="0" required>
                            </div>
    
                            <?php if (!isset($_SESSION['uname'])): ?>
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#loginModal">Send Message</button>
                            <?php else: ?>
                                <button type="submit" id="submitButton" class="btn btn-primary w-100">
                                    <span id="loading-spinner" class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                    Send Message
                                </button>
                            <?php endif; ?>
                            <div id="form-message" class="mt-3"></div>
                        </form>
                    </div>  
                            
                    <!-- Informational Text -->
                    <div class="col-lg-5">
                        <div class="feedback-info ps-lg-5">
                            <h3 class="mb-4">Let's talk about everything.</h3>
                            <p>Let us know your thoughts and suggestions on how we can serve you better. Give us feedback on how you feel about our service.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Login Required</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">You need to be logged in to send feedback.</div>
      <div class="modal-footer"><a href="login_form.php" class="btn btn-primary">Login</a></div>
    </div>
  </div>
</div>

<?php include("footer.php");?>

<!-- ====================================================== -->
<!-- JS PLUGINS (COMPLETE AND CORRECTED)                  -->
<!-- This is the crucial fix for the loading issue. -->
<!-- ====================================================== -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script src="js/jquery.nicescroll.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/jquery.countdown.min.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/mixitup.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/main.js"></script> <!-- This file controls the preloader -->

<!-- Custom Script for this page -->
<script>
$(document).ready(function() {
    const form = $('#feedbackForm');
    const submitButton = $('#submitButton');
    const loadingSpinner = $('#loading-spinner');
    const formMessage = $('#form-message');

    // --- Star Rating Functionality ---
    const stars = $('#rating-stars .star');
    const ratingInput = $('#feedbackRating');

    stars.on('mouseenter', function() {
        const value = $(this).data('value');
        stars.each(function(){
            $(this).toggleClass('hovered', $(this).data('value') <= value);
        });
    }).on('mouseleave', function() {
        stars.removeClass('hovered');
    });

    stars.on('click', function() {
        const value = $(this).data('value');
        ratingInput.val(value);
        stars.removeClass('selected');
        stars.each(function(){
            $(this).toggleClass('selected', $(this).data('value') <= value);
        });
    });

    // --- Form Submission via AJAX ---
    form.on('submit', function(e) {
        e.preventDefault();
        
        if (ratingInput.val() == '0') {
            alert('Please select a star rating before submitting.');
            return false;
        }

        $.ajax({
            url: 'feedback.php',
            type: 'POST',
            data: form.serialize(),
            beforeSend: function() {
                submitButton.prop('disabled', true);
                loadingSpinner.show();
                formMessage.empty();
            },
            success: function(response) {
                if (response.trim() === 'success') {
                    window.location.reload();
                } else {
                    formMessage.removeClass('text-success').addClass('text-danger').text(response || 'An unknown error occurred.');
                }
            },
            error: function(jqXHR) {
                formMessage.removeClass('text-success').addClass('text-danger').text('Error: ' + (jqXHR.responseText || 'Could not connect.'));
            },
            complete: function() {
                submitButton.prop('disabled', false);
                loadingSpinner.hide();
            }
        });
    });
});
</script>

</body>
</html>