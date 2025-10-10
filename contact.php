<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Inox Theatre</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Your Template's CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    
    <!-- Link to the new contact stylesheet -->
    <link rel="stylesheet" href="css/contact.css" type="text/css">
    <script> window.chtlConfig = { chatbotId: "2534364457" } </script>
    <script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>

</head>
<body>

<?php
include("header.php");
?>

<!-- Map Section -->
<section class="map-section">
    <!-- Replace this with the "Embed a map" code from Google Maps for your actual location -->
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3674.398337190393!2d71.665248074127!3d22.93557451964377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395941ca537e4079%3A0x287103810146a8d!2sUpasna%20Circle!5e0!3m2!1sen!2sin!4v1688000000000!5m2!1sen!2sin" 
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<!-- Contact Info & Form Section -->
<section class="contact-form-section">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">
                    <h2 class="section-heading-bar">Get In Touch</h2>
                    <form action="#" class="mt-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" class="form-control" id="email" placeholder="example@email.com" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="e.g., Booking Inquiry" required>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Information Cards -->
            <div class="col-lg-5">
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="contact-info-card">
                            <div class="icon"><i class="fa fa-map-marker"></i></div>
                            <h5>Our Location</h5>
                            <p>Inox Cinema, Near Upashna Circle,<br>Surendranagar, 363020</p>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="contact-info-card">
                            <div class="icon"><i class="fa fa-phone"></i></div>
                            <h5>Call Us</h5>
                            <p><a href="tel:+911876543210">+91 187-654-3210</a><br><a href="tel:+912589631470">+91 258-963-1470</a></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="contact-info-card">
                            <div class="icon"><i class="fa fa-envelope"></i></div>
                            <h5>Email Us</h5>
                            <p><a href="mailto:contact@inoxtheatre.com">contact@inoxtheatre.com</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include("footer.php");
?>

<!-- All necessary JS Plugins from your template -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>
<script src="js/jquery.nicescroll.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/jquery.countdown.min.js"></script>
<script src="js/jquery.slicknav.js"></script>
<script src="js/mixitup.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>