<?php
session_start();
// It's best practice to include your database connection at the top.
include_once 'Database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Movie Ticket Booking System">
    <meta name="keywords" content="movies, cinema, booking">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Movie Ticket Booking System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Your Original CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    
    <!-- LINK TO YOUR NEW HOMEPAGE CSS FILE -->
    <link rel="stylesheet" href="css/index.css" type="text/css">

    <!-- Chatbot Script -->
    <script> window.chtlConfig = { chatbotId: "2534364457" } </script>
    <script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>

</head>
<body class="homepage">

    <?php include("header.php"); ?>

    <!-- Banner Section -->
    <div class="movie-banner">
        <?php
        $latest_movies = mysqli_query($conn,"SELECT * FROM add_movie WHERE `action` = 'running' ORDER BY start_date DESC LIMIT 3");
        $tmdb_api_key = '924eedc83e8a2189cbae9ab84790c719';
        
        if ($latest_movies && mysqli_num_rows($latest_movies) > 0) {
            $is_first = true;
            $movie_count = mysqli_num_rows($latest_movies);
            while ($movie = mysqli_fetch_assoc($latest_movies)) {
                $poster_url = "admin/image/" . $movie['image'];

                if (!empty($movie['tmdb_id'])) {
                  $tmdb_data = @file_get_contents("https://api.themoviedb.org/3/movie/{$movie['tmdb_id']}?api_key={$tmdb_api_key}");
                  if ($tmdb_data) {
                      $tmdb_movie = json_decode($tmdb_data, true);
                      if (isset($tmdb_movie['backdrop_path']) && !empty($tmdb_movie['backdrop_path'])) {
                          $poster_url = "https://image.tmdb.org/t/p/w1280" . $tmdb_movie['backdrop_path'];
                      }
                  }
              }
      ?>
      <div class="banner-slide <?php echo $is_first ? 'active' : ''; ?>">
          <img class="banner-img" src="<?php echo htmlspecialchars($poster_url); ?>" alt="<?php echo htmlspecialchars($movie['movie_name']); ?>">
          <div class="banner-content">
              <div class="banner-title">
                  <h2>Now Showing</h2>
              </div>
              
              <!-- HTML UPDATE: Wrappers for the text reveal animation -->
              <div class="title-wrap">
                  <h1><?php echo htmlspecialchars($movie['movie_name']); ?></h1>
              </div>
              <div class="p-wrap">
                  <p><?php echo htmlspecialchars($movie['decription']); ?></p>
              </div>

              <div class="banner-actions">
                  <a href="movie_details.php?pass=<?php echo $movie['id']; ?>" class="btn btn-get-tickets">Get Tickets</a>
                  <a href="movie_details.php?pass=<?php echo $movie['id']; ?>" class="btn btn-learn-more">Learn More</a>
              </div>
          </div>
      </div>
      <?php
              $is_first = false;
          } 
      ?>
      <div class="banner-nav">
          <?php for ($i = 0; $i < $movie_count; $i++) { ?>
              <span class="nav-dot <?php echo $i == 0 ? 'active' : ''; ?>" onclick="currentSlide(<?php echo $i; ?>)"></span> 
          <?php } ?>
      </div>
      <?php
      } else { // Fallback if no movies are found
      ?>
        <div class="banner-slide active">
            <img class="banner-img" src="img/Theater_images/InoxTheatre.jpg" alt="Welcome to our theater">
            <div class="banner-content">
                <div class="title-wrap">
                    <h1>Welcome to Inox Theatre</h1>
                </div>
                <div class="p-wrap">
                    <p>Explore the latest movies and book your tickets today for an unforgettable cinematic experience.</p>
                </div>
                <div class="banner-actions">
                    <a href="allmovie.php" class="btn btn-get-tickets">View All Movies</a>
                </div>
            </div>
        </div>
      <?php
      } 
      ?>
    </div> 

    <!-- Running Movie Section -->
    <div class="container">
      <h2>Running Movies</h2>
      <div class="movie-slider-wrapper">
        <button class="slider-btn movie-prev">&#10094;</button>
        <div class="movie-slider">
          <?php
          $result_running = mysqli_query($conn,"SELECT * FROM add_movie WHERE `action` = 'running'");
          if ($result_running && mysqli_num_rows($result_running) > 0) {
            while($row_running = mysqli_fetch_array($result_running)) {
          ?>
            <div class="movie-card">
              <a href="movie_details.php?pass=<?php echo $row_running['id'];?>">
                <img src="admin/image/<?php echo htmlspecialchars($row_running['image']); ?>" alt="<?php echo htmlspecialchars($row_running['movie_name']);?>">
              </a>
              <h5><b><?php echo htmlspecialchars($row_running['movie_name']);?></b></h5>
              <h6><?php echo htmlspecialchars($row_running['language']);?></h6>
              <a href="movie_details.php?pass=<?php echo $row_running['id'];?>" class="btn btn-primary">Book Now</a>
            </div>
          <?php
            }
          }
          ?>
        </div>
        <button class="slider-btn movie-next">&#10095;</button>
      </div>
    </div>

    <!-- Upcoming Movie Section -->
    <div class="container">
      <h2>Upcoming Movies</h2>
      <div class="movie-slider-wrapper">
        <button class="slider-btn upcoming-prev">&#10094;</button>
        <div class="upcoming-slider">
          <?php
          $result_upcoming = mysqli_query($conn, "SELECT * FROM add_movie WHERE `action` = 'upcoming'");
          if ($result_upcoming && mysqli_num_rows($result_upcoming) > 0) {
              while ($row_upcoming = mysqli_fetch_array($result_upcoming)) {
          ?>
            <div class="movie-card">
              <img src="admin/image/<?php echo htmlspecialchars($row_upcoming['image']); ?>" alt="<?php echo htmlspecialchars($row_upcoming['movie_name']); ?>">
              <h5><b><?php echo htmlspecialchars($row_upcoming['movie_name']); ?></b></h5>
              <h6><?php echo htmlspecialchars($row_upcoming['language']); ?></h6>
              <p>Director: <?php echo htmlspecialchars($row_upcoming['directer']); ?></p>
            </div>
          <?php
              }
          }
          ?>
        </div>
        <button class="slider-btn upcoming-next">&#10095;</button>
      </div>
    </div>
    
    <?php include("footer.php"); ?>

    <!-- JS Plugins -->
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

    <!-- Page-Specific JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    
        let slideIndex = 0;
        let slideInterval;
        const slides = document.querySelectorAll(".banner-slide");
        const dots = document.querySelectorAll(".nav-dot");
        const slideDuration = 8000; // 8 seconds, to match the CSS animation

        function showSlide(n) {
            if (n >= slides.length) { slideIndex = 0; } 
            else if (n < 0) { slideIndex = slides.length - 1; } 
            else { slideIndex = n; }

            slides.forEach(slide => slide.classList.remove("active"));
            if (dots.length > 0) {
                dots.forEach(dot => dot.classList.remove("active"));
            }
            
            if (slides[slideIndex]) {
                slides[slideIndex].classList.add("active");
            }
            if (dots[slideIndex]) {
                dots[slideIndex].classList.add("active");
            }
        }

        function autoShowSlides() {
            slideIndex++;
            showSlide(slideIndex);
        }

        window.currentSlide = function(n) {
            clearInterval(slideInterval);
            showSlide(n);
            slideInterval = setInterval(autoShowSlides, slideDuration); 
        }

        if (slides.length > 1) {
            showSlide(slideIndex);
            slideInterval = setInterval(autoShowSlides, slideDuration);
        }

        function setupSlider(sliderClass, prevBtnClass, nextBtnClass) {
            const slider = document.querySelector(sliderClass);
            const prevBtn = document.querySelector(prevBtnClass);
            const nextBtn = document.querySelector(nextBtnClass);

            if (slider && prevBtn && nextBtn) {
                nextBtn.addEventListener("click", () => {
                    slider.scrollBy({ left: slider.clientWidth, behavior: 'smooth' });
                });
                prevBtn.addEventListener("click", () => {
                    slider.scrollBy({ left: -slider.clientWidth, behavior: 'smooth' });
                });
            }
        }
        setupSlider(".movie-slider", ".movie-prev", ".movie-next");
        setupSlider(".upcoming-slider", ".upcoming-prev", ".upcoming-next");
    });
    </script>

</body>
</html>