<?php
session_start();
include_once "Database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Inox Theatre</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="stylesheet" href="css/about.css" type="text/css">
</head>
<body>

<script> window.chtlConfig = { chatbotId: "2534364457" } </script>
<script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>


<?php include("header.php"); ?>

<!-- Banner Section -->
<section class="page-banner" style="background-image: url('image/Online-Movie-Ticket-Booking-Banner-1-1280x720.jpg');">
    <div class="banner-content text-center">
        <div class="container">
            <h1>About Us</h1>
            <p>INOX Theater is the most recognisable film exhibition brand in the country with high standards of ‘Luxury’, ‘Service’ & ‘Technology’.</p>
        </div>
    </div>
</section>

<!-- About Main Section -->
<section class="about-main-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="about-text">
                    <h2 class="section-heading-bar">WELCOME TO INOX THEATER</h2>
                    <p>
                        Currently with a Cinema circuit of 450+ screens spread across 100+ properties covering 100+ cities across the country. The best thing about using it is the simplicity and ease with which a person can book the tickets online. Coming from Chennai, that has a rich legacy of cinema, we are a theatre chain with a passion for experiences and an even bigger passion to share them with our customers.
                    </p>
                    <p>
                        We understand the joy of watching our favourite stories come alive on the big screen, and believe that it is our duty to go the extra mile to make this experience as immersive as we possibly can! The company was instrumental in bringing computer-based digital non-linear editing to India with Avid Technology, transforming the industry and forever changing the way Indian film and television programs were edited. The company subsequently brought digital cinema sound to India with DTS and helped Indian cinema leapfrog a generation, from mono sound directly to digital. It is available 24/7.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="about-image">
                    <img src="image/unnamed.jpg" alt="Luxury Cinema Seating" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5" style="background-color: var(--theme-light-gray-bg);">
    <div class="container">
        <div class="section-title">
            <h2 class="section-heading-bar">Serving Happiness</h2>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="card-image">
                        <img src="image/unnamed.jpg" alt="Luxury Seating">
                    </div>
                    <div class="card-content">
                        <h4>Luxury</h4>
                        <p>Inox theater is a leading chain of multiplex spread over Gujarat. The multiplex shows Hindi and English movies. It caters best in class cinematic experience to its patrons.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="card-image">
                        <img src="image/food_epicurious1-1-1d876222fa3d4f92.jpg" alt="Food Service">
                    </div>
                    <div class="card-content">
                        <h4>Service</h4>
                        <p>Weekend popcorn, cold drinks, snacks and 'masala' on screen. We are committed to provide our guests with an unparalleled cinema journey, which is underlined by the warmth of our top notch service.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="card-image">
                        <img src="image/capacity-technology.jpg" alt="Projector Technology">
                    </div>
                    <div class="card-content">
                        <h4>Technology</h4>
                        <p>Be it projection & sound or our advanced cinema formats or reservations, check-ins & food ordering, we aim to amplify your experience with the finest use of technology.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feedback Section -->
<?php
// Your existing query
$feedbackQuery = $conn->query("SELECT * FROM feedback ORDER BY rating DESC, id DESC LIMIT 3"); // Limiting to 3 for a cleaner row
?>
<section class="feedback-section" style="background-color: var(--theme-light-gray-bg);">
    <div class="container">
        <div class="mb-5"> <!-- Added margin-bottom for spacing -->
            <h2 class="section-heading-bar">Customer Feedback</h2>
        </div>
        <div class="row">
            <?php while($row = $feedbackQuery->fetch_assoc()): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feedback-card">
                    <div class="feedback-header">
                        <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                        <div class="rating">
                            <?php
                            // This loop generates the star icons
                            for ($i = 1; $i <= 5; $i++) {
                                // Use a filled star if the rating is met, otherwise an empty star
                                $class = $i <= intval($row['rating']) ? 'fas fa-star' : 'far fa-star';
                                echo "<i class='$class'></i>";
                            }
                            ?>
                        </div>
                    </div>
                    <p class="feedback-message"><?php echo htmlspecialchars($row['massage']); ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

<!-- JS Plugins -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
