<?php
// STEP 1: INITIALIZE EVERYTHING
session_start();
include_once 'Database.php'; // Connect to the database ONCE.

// ===================================================================
// API CONFIGURATION - PASTE YOUR KEY HERE
// ===================================================================
$tmdb_api_key = "924eedc83e8a2189cbae9ab84790c719"; 
// ===================================================================

// STEP 2: GET THE MOVIE ID FROM THE URL
if (!isset($_GET['pass']) || !is_numeric($_GET['pass'])) {
    die("ERROR: A valid movie ID was not provided in the URL.");
}
$id = $_GET['pass'];

// STEP 3: FETCH MOVIE DATA FROM YOUR LOCAL DATABASE
$movie_stmt = $conn->prepare("SELECT * FROM add_movie WHERE id = ?");
$movie_stmt->bind_param("i", $id);
$movie_stmt->execute();
$movie_result = $movie_stmt->get_result();
$db_row = $movie_result->fetch_assoc();
$movie_stmt->close();

if (!$db_row) {
    die("ERROR: Movie with ID {$id} was not found in the database.");
}

// STEP 4: FETCH ENRICHED DATA FROM TMDB API (if tmdb_id exists)
$api_data_loaded = false;
$movie_details = null;
$movie_credits = null;

if (!empty($db_row['tmdb_id']) && !empty($tmdb_api_key) && $tmdb_api_key !== "YOUR_TMDB_API_KEY_GOES_HERE") {
    $details_url = "https://api.themoviedb.org/3/movie/{$db_row['tmdb_id']}?api_key={$tmdb_api_key}";
    $credits_url = "https://api.themoviedb.org/3/movie/{$db_row['tmdb_id']}/credits?api_key={$tmdb_api_key}";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    
    curl_setopt($ch, CURLOPT_URL, $details_url);
    $details_response = curl_exec($ch);
    $movie_details = json_decode($details_response);

    curl_setopt($ch, CURLOPT_URL, $credits_url);
    $credits_response = curl_exec($ch);
    $movie_credits = json_decode($credits_response);
    
    curl_close($ch);

    if (isset($movie_details->id) && isset($movie_credits->cast)) {
        $api_data_loaded = true;
    }
}

// Extract the YouTube Video ID from the database link for the background player
$youtube_video_id = '';
if (!empty($db_row['you_tube_link'])) {
    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $db_row['you_tube_link'], $match);
    if (isset($match[1])) {
        $youtube_video_id = $match[1];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($api_data_loaded ? $movie_details->title : $db_row['movie_name']); ?> Movie Details</title>
    <!-- Your CSS links -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="stylesheet" href="css/moviedetails.css" type="text/css">
    <link rel="stylesheet" href="css/breadcrumb.css">
</head>
<body class = "movie-details-page">

<script> window.chtlConfig = { chatbotId: "2534364457" } </script>
<script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>


<?php 
include("header.php"); 
?>

<!-- BANNER SECTION - With Poster-to-Video transition -->
<section class="movie-banner" style="background-image: url('<?php echo $api_data_loaded ? 'https://image.tmdb.org/t/p/original' . $movie_details->backdrop_path : 'admin/image/' . htmlspecialchars($db_row['image']); ?>');">
    <div id="youtube-background-player"></div>
    <div class="dark-overlay"></div>
    <div class="container banner-content">
        <?php
        if ($db_row['action'] == 'running') {
            echo '<p class="now-showing-badge">NOW SHOWING</p>';
        } elseif ($db_row['action'] == 'upcoming') {
            echo '<p class="coming-soon-badge">COMING SOON</p>';
        }
        ?>
        <h1><?php echo htmlspecialchars($api_data_loaded ? $movie_details->title : $db_row['movie_name']); ?></h1>
        <div class="movie-meta-data">
            <span><?php 
                if ($api_data_loaded && $movie_details->runtime) {
                    $runtime = $movie_details->runtime;
                    echo floor($runtime / 60) . ' HR ' . ($runtime % 60) . ' MIN';
                } else {
                    echo 'N/A';
                }
            ?></span>
            <div class="imdb-rating">
                <span>IMDB RATING</span>
                <div class="stars">★ <?php echo $api_data_loaded ? number_format($movie_details->vote_average, 1) : 'N/A'; ?>/10</div>
            </div>
        </div>
        <div class="movie-banner-actions">
            <a data-toggle="modal" data-target="#tailer_modal" class="btn-trailer"><i class="fa fa-play-circle"></i> WATCH TRAILER</a>
        </div>
    </div>
</section>



<!-- MAIN DETAILS SECTION - All parts are now restored -->
<section class="movie-details-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="story-line">
                    <h2>STORY LINE</h2>
                    <p><?php echo nl2br(htmlspecialchars($api_data_loaded ? $movie_details->overview : $db_row['decription'])); ?></p>
                    <div class="genres">
                        <strong>GENRES:</strong> <?php 
                            if ($api_data_loaded) {
                                $genres = array_column($movie_details->genres, 'name');
                                echo implode(', ', $genres);
                            } else {
                                echo htmlspecialchars($db_row['categroy']);
                            }
                        ?>
                    </div>
                    <!-- Trailer Modal for the button click -->
                    <div class="modal fade" id="tailer_modal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <embed style="width: 100%; height: 450px;" src="<?php echo htmlspecialchars($db_row['you_tube_link']); ?>">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ============================================= -->
                <!-- BOOKING FORM SECTION - RESTORED AND VERIFIED  -->
                <!-- ============================================= -->
                <?php
                if ($db_row['action'] == "running") {
                    $today = date("Y-m-d");
                    $start = $db_row['start_date'];
                    $end = $db_row['end_date'];
                    if ($today <= $end) {
                ?>
                <div class="tiem-link mt-5">
                    <h4>Book Ticket</h4>
                    <form method="GET" action="seatbooking.php">
                        <input type="hidden" name="movie" value="<?php echo htmlspecialchars($db_row['movie_name']); ?>">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <div class="form-group">
                            <label for="booking_date">Select Date:</label>
                            <input type="date" class="form-control" id="booking_date" name="date" min="<?php echo $start; ?>" max="<?php echo $end; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="time">Select Show Time:</label>
                            <select name="time" id="time" class="form-control" required>
                                <option value="" disabled selected>Choose a show time...</option>
                                <?php
                                $set_time = explode(",", $db_row['show']);
                                $res_shows = mysqli_query($conn, "SELECT * FROM theater_show");
                                if (mysqli_num_rows($res_shows) > 0) {
                                    while ($rowShow = mysqli_fetch_array($res_shows)) {
                                        if (in_array($rowShow['show'], $set_time)) {
                                            echo "<option value='" . htmlspecialchars($rowShow['show']) . "'>" . htmlspecialchars($rowShow['show']) . "</option>";
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary buy-tickets-main">Book Ticket</button>
                    </form>
                </div>
                <?php
                    } else {
                        echo "<p class='screening-finished-message mt-5'><b>This movie has finished screening and cannot be booked.</b></p>";
                    }
                }
                ?>
                <!-- ============================================= -->
                <!-- END OF BOOKING FORM SECTION                   -->
                <!-- ============================================= -->
            </div>

            <div class="col-lg-4">
                <div class="cast-team">
                    <h2>CAST</h2>
                    <?php
                        if ($api_data_loaded && !empty($movie_credits->cast)) {
                            $cast_members = array_slice($movie_credits->cast, 0, 5); // Get top 5 actors
                            foreach ($cast_members as $member) {
                                echo '<div class="cast-member"><span class="actor">' . htmlspecialchars($member->name) . '</span><span class="character">' . htmlspecialchars($member->character) . '</span></div>';
                            }
                        } else {
                            echo '<div class="cast-member"><span class="actor">Not Available</span></div>';
                        }
                    ?>

                    <h2 class="team-title">TEAM</h2>
                    <div class="team-member">
                        <span class="role">Directed by</span>
                        <span class="name"><?php 
                            if ($api_data_loaded) {
                                $director = 'N/A';
                                foreach ($movie_credits->crew as $crew_member) {
                                    if ($crew_member->job == 'Director') {
                                        $director = $crew_member->name;
                                        break;
                                    }
                                }
                                echo htmlspecialchars($director);
                            } else {
                                echo htmlspecialchars($db_row['directer']);
                            }
                        ?></span>
                    </div>
                    <div class="team-member">
                        <span class="role">Language</span>
                        <span class="name"><?php echo htmlspecialchars($api_data_loaded ? strtoupper($movie_details->original_language) : $db_row['language']); ?></span>
                    </div>
                    <div class="team-member">
                        <span class="role">Release Date</span>
                        <span class="name"><?php echo htmlspecialchars($api_data_loaded ? date("M d, Y", strtotime($movie_details->release_date)) : $db_row['release_date']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

<!-- JS Plugins -->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script src="js/jquery.nice-select.min.js"></script>

<!-- YOUTUBE PLAYER & TIMER SCRIPT -->
<script src="https://www.youtube.com/iframe_api"></script>
<script>
    var player;
    function onYouTubeIframeAPIReady() {
        var videoId = '<?php echo $youtube_video_id; ?>';
        if (videoId) {
            player = new YT.Player('youtube-background-player', {
                videoId: videoId,
                playerVars: { 'autoplay': 1, 'mute': 1, 'controls': 0, 'showinfo': 0, 'loop': 1, 'playlist': videoId, 'disablekb': 1 },
                events: { 'onReady': onPlayerReady }
            });
        }
    }
    function onPlayerReady(event) {
        event.target.playVideo();
    }
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const banner = document.querySelector('.movie-banner');
            if (banner) {
                banner.classList.add('video-active');
            }
        }, 5000); // 5 seconds
    });
</script>

</body>
</html>