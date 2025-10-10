<?php
session_start();
include_once 'Database.php';

// --- Start of PHP Filtering Logic ---
$query = "SELECT * FROM add_movie WHERE status = 1";
$conditions = [];
$params = [];
$types = '';
$search = $_GET['search'] ?? '';
$genre = $_GET['genre'] ?? '';
$language = $_GET['language'] ?? '';

if (!empty($search)) {
    $conditions[] = "movie_name LIKE ?";
    $params[] = '%' . $search . '%';
    $types .= 's';
}
if (!empty($genre)) {
    $conditions[] = "categroy = ?";
    $params[] = $genre;
    $types .= 's';
}
if (!empty($language)) {
    $conditions[] = "language = ?";
    $params[] = $language;
    $types .= 's';
}

if (!empty($conditions)) {
    $query .= " AND " . implode(" AND ", $conditions);
}
$query .= " ORDER BY id DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$movies = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $movies[] = $row;
    }
}
$stmt->close();

// Fetch unique genres and languages for the dropdowns
$genres_query = mysqli_query($conn, "SELECT DISTINCT categroy FROM add_movie WHERE categroy IS NOT NULL AND categroy != '' ORDER BY categroy ASC");
$genres = [];
while ($row = mysqli_fetch_assoc($genres_query)) { $genres[] = $row['categroy']; }

$languages_query = mysqli_query($conn, "SELECT DISTINCT language FROM add_movie WHERE language IS NOT NULL AND language != '' ORDER BY language ASC");
$languages = [];
while ($row = mysqli_fetch_assoc($languages_query)) { $languages[] = $row['language']; }
// --- End of PHP Filtering Logic ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Movies | Inox Theatre</title>

    <!-- Your Template's Original CSS Files -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
    
    <!-- Link to the new stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/allmovie.css" type="text/css">
    <script> window.chtlConfig = { chatbotId: "2534364457" } </script>
    <script async data-id="2534364457" id="chtl-script" type="text/javascript" src="https://chatling.ai/js/embed.js"></script>
</head>
<body>

<?php include("header.php"); ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>All Movies</h1>
        <p>Explore our entire collection of running and upcoming movies.</p>
    </div>
</section>

<!-- Filter Section -->
<section class="filter-section">
    <div class="container">
        
        <button class="btn btn-filter-toggle" type="button" data-toggle="collapse" data-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <i class="fas fa-sliders"></i> Filter Movies
        </button>
        

        <!-- The collapsible filter form -->
        <div class="collapse" id="filterCollapse">
            <div class="filter-controls">
                <form action="allmovie.php" method="GET">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" placeholder="Search by movie name..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="genre" class="form-select form-control">
                                <option value="">All Genres</option>
                                <?php foreach ($genres as $g): ?>
                                    <option value="<?= htmlspecialchars($g) ?>" <?= ($genre == $g) ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="language" class="form-select form-control">
                                <option value="">All Languages</option>
                                <?php foreach ($languages as $l): ?>
                                    <option value="<?= htmlspecialchars($l) ?>" <?= ($language == $l) ? 'selected' : '' ?>><?= htmlspecialchars($l) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-dark w-100">Apply</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Movie Grid Section -->
<section class="movie-grid-section">
    <div class="container">
        <div class="movie-grid">
            <?php if (!empty($movies)): ?>
                <?php foreach ($movies as $movie): ?>
                    <a href="movie_details.php?pass=<?= $movie['id'] ?>" class="movie-card">
                        <div class="movie-card-poster">
                            <img src="admin/image/<?= htmlspecialchars($movie['image']) ?>" alt="<?= htmlspecialchars($movie['movie_name']) ?>">
                            <div class="movie-card-overlay">
                                <span class="btn-view-details">View Details</span>
                            </div>
                        </div>
                        <div class="movie-card-info">
                            <h5><?= htmlspecialchars($movie['movie_name']) ?></h5>
                            <p><?= htmlspecialchars($movie['language']) ?> | <?= htmlspecialchars($movie['categroy']) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No movies found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>

<!-- All necessary JS Plugins from your original template -->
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