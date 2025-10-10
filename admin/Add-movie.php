<?php
// STEP 1: SESSION AND DATABASE INITIALIZATION
session_start();

if (!isset($_SESSION['admin'])) {
    header("location:login.php");
    exit;
}

include_once("Database.php");

// ===================================================================
// STEP 2: FORM PROCESSING LOGIC
// ===================================================================

// --- Handle ADD MOVIE form submission ---
if (isset($_POST['submit'])) {
    $movie_name = $_POST['movie_name'];
    $directer_name = $_POST['directer_name'];
    $tmdb_id = !empty($_POST['tmdb_id']) ? (int)$_POST['tmdb_id'] : NULL;
    $release_date = $_POST['release_date'];
    $category = $_POST['category'];
    $language = $_POST['language'];
    $tailer = $_POST['tailer'];
    $action = $_POST['action'];
    $decription = $_POST['decription'];
    $show_times = isset($_POST['show']) ? implode(",", $_POST['show']) : '';
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $status = (int)$_POST['status'];
    
    //move uploaded file to img folder
    $img_name = $_FILES['img']['name'];
    $img_tmp_name = $_FILES['img']['tmp_name'];
    $img_path = "image/" . basename($img_name); //heres the image path
    move_uploaded_file($img_tmp_name, $img_path);

    //SQL INJECTION PREVENTING prepared statement
    $stmt = $conn->prepare("INSERT INTO add_movie (movie_name, directer, tmdb_id, release_date, categroy, language, you_tube_link, action, decription, `show`, image, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"); //template is prepared
    $stmt->bind_param("ssissssssssssi", $movie_name, $directer_name, $tmdb_id, $release_date, $category, $language, $tailer, $action, $decription, $show_times, $img_name, $start_date, $end_date, $status);
    //values are sent in their coordinated datatypes as pure data
    
    if ($stmt->execute()) {
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Movie Added Successfully!'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Failed to Add Movie: ' . $stmt->error];
    }
    $stmt->close();
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --- Handle UPDATE MOVIE form submission ---
if (isset($_POST['updatemovie'])) {
    $e_id = (int)$_POST['e_id'];
    $edit_movie_name = $_POST['edit_movie_name'];
    $edit_directer_name = $_POST['edit_directer_name'];
    $edit_tmdb_id = !empty($_POST['edit_tmdb_id']) ? (int)$_POST['edit_tmdb_id'] : NULL;
    $edit_category = $_POST['edit_category'];
    $edit_language = $_POST['edit_language'];
    $edit_tailer = $_POST['edit_tailer'];
    $edit_action = $_POST['edit_action'];
    $decription = $_POST['decription'];
    $show_times = isset($_POST['show']) ? implode(",", $_POST['show']) : '';
    $edit_start_date = $_POST['edit_start_date'];
    $edit_end_date = $_POST['edit_end_date'];
    $edit_status = (int)$_POST['edit_status'];

    if (!empty($_FILES['edit_img']['name'])) {
        $img_name = $_FILES['edit_img']['name'];
        $img_tmp_name = $_FILES['edit_img']['tmp_name'];
        $img_path = "image/" . basename($img_name);
        move_uploaded_file($img_tmp_name, $img_path);
    } else {
        $img_name = $_POST['old_image'];
    }

    $stmt = $conn->prepare("UPDATE add_movie SET movie_name=?, directer=?, tmdb_id=?, categroy=?, language=?, you_tube_link=?, action=?, decription=?, `show`=?, image=?, start_date=?, end_date=?, status=? WHERE id=?");
    
    // ======================================================
    // THIS IS THE CORRECTED LINE
    // The type string now has 14 characters for 14 variables
    // ======================================================
    $stmt->bind_param("ssisssssssssii", $edit_movie_name, $edit_directer_name, $edit_tmdb_id, $edit_category, $edit_language, $edit_tailer, $edit_action, $decription, $show_times, $img_name, $edit_start_date, $edit_end_date, $edit_status, $e_id);

    if ($stmt->execute()) {
        $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'Movie Updated Successfully!'];
    } else {
        $_SESSION['flash_message'] = ['type' => 'error', 'text' => 'Failed to Update Movie: ' . $stmt->error];
    }
    $stmt->close();
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
// ===================================================================
// END: FORM PROCESSING LOGIC
// ===================================================================

// STEP 3: DISPLAY THE PAGE
include_once("./templates/top.php");
include_once("./templates/navbar.php");
include_once("./templates/sidebar.php");
?>

<!-- Styling for TMDb search results -->
<style>
    .tmdb-results-container { position: relative; }
    .tmdb-results-list { position: absolute; z-index: 1056; width: 100%; max-height: 300px; overflow-y: auto; border: 1px solid #ddd; border-radius: 5px; background-color: #fff; margin-top: 5px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .tmdb-result-item { display: flex; align-items: center; padding: 8px; cursor: pointer; border-bottom: 1px solid #eee; }
    .tmdb-result-item:hover { background-color: #f0f0f0; }
    .tmdb-result-item img { width: 50px; height: 75px; object-fit: cover; margin-right: 15px; border-radius: 3px; }
    .tmdb-result-item .info { display: flex; flex-direction: column; }
    .tmdb-result-item .info strong { font-size: 1rem; color: #333; }
    .tmdb-result-item .info span { font-size: 0.85rem; color: #666; }
</style>

<div class="container-fluid">
    <!-- Display Flash Message from Session -->
    <?php
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $alert_class = ($message['type'] === 'success') ? 'alert-success' : 'alert-danger';
        
        echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($message['text']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        
        unset($_SESSION['flash_message']);
    }
    ?>

    <div class="row mb-4 align-items-center">
        <div class="col-10"><h2>All Movies</h2></div>
        <div class="col-2 text-end"><button data-bs-toggle="modal" data-bs-target="#add_movie_modal" class="btn btn-primary btn-sm">Add Movie</button></div>
    </div>

    <div class="movie-gallery">
    <?php
    $result = mysqli_query($conn,"SELECT * FROM add_movie ORDER BY id DESC");
    $movies = [];
    if($result && mysqli_num_rows($result) > 0){ while($row = mysqli_fetch_assoc($result)){ $movies[] = $row; } }
    if(!empty($movies)): foreach($movies as $row):
    ?>
        <div class="movie-card" data-bs-toggle="modal" data-bs-target="#edit_movie_modal<?= $row['id'] ?>">
            <img src="image/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['movie_name']) ?>">
            <div class="card-body">
                <h5><?= htmlspecialchars($row['movie_name']) ?></h5>
                <p><strong>Director:</strong> <?= htmlspecialchars($row['directer']) ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars($row['categroy']) ?></p>
                <p><strong>Language:</strong> <?= htmlspecialchars($row['language']) ?></p>
            </div>
        </div>
    <?php endforeach; endif; ?>
    </div>
</div>

<!-- Edit Modals -->
<?php
if(!empty($movies)):
    foreach($movies as $row):
        $id = $row['id'];
        $seats = !empty($row['show']) ? explode(",", $row['show']) : [];
?>
<div class="modal fade" id="edit_movie_modal<?= $id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Movie</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="e_id" value="<?= $id ?>">
                    <div class="row">
                        <div class="col-12 mb-3"><label>Movie Name</label><div class="input-group"><input type="text" id="edit_movie_name_<?= $id ?>" name="edit_movie_name" class="form-control" value="<?= htmlspecialchars($row['movie_name']) ?>" required autocomplete="off"><button type="button" class="btn btn-outline-secondary btn-search-tmdb" data-target-name="#edit_movie_name_<?= $id ?>" data-target-id="#edit_tmdb_id_<?= $id ?>" data-target-results="#edit_tmdb_results_<?= $id ?>">Search TMDb</button></div><div id="edit_tmdb_results_<?= $id ?>" class="tmdb-results-container"></div></div>
                        <div class="col-md-6 mb-3"><label>TMDb ID</label><input type="number" id="edit_tmdb_id_<?= $id ?>" name="edit_tmdb_id" class="form-control" placeholder="e.g., 1578" value="<?= htmlspecialchars($row['tmdb_id'] ?? '') ?>"></div>
                        <div class="col-md-6 mb-3"><label>Director</label><input type="text" name="edit_directer_name" class="form-control" value="<?= htmlspecialchars($row['directer']) ?>" required></div>
                        <div class="col-md-6 mb-3"><label>Category</label><input type="text" name="edit_category" class="form-control" value="<?= htmlspecialchars($row['categroy']) ?>"></div>
                        <div class="col-md-6 mb-3"><label>Language</label><input type="text" name="edit_language" class="form-control" value="<?= htmlspecialchars($row['language']) ?>"></div>
                        <div class="col-md-6 mb-3"><label>Trailer</label><input type="text" name="edit_tailer" class="form-control" value="<?= htmlspecialchars($row['you_tube_link']) ?>"></div>
                        <div class="col-md-6 mb-3"><label>Action</label><select class="form-control" name="edit_action"><option value="running" <?= ($row['action'] == 'running') ? 'selected' : '' ?>>Running</option><option value="upcoming" <?= ($row['action'] == 'upcoming') ? 'selected' : '' ?>>Upcoming</option></select></div>
                        <div class="col-md-6 mb-3"><label>Start Date</label><input type="date" name="edit_start_date" class="form-control" value="<?= htmlspecialchars($row['start_date']) ?>"></div>
                        <div class="col-md-6 mb-3"><label>End Date</label><input type="date" name="edit_end_date" class="form-control" value="<?= htmlspecialchars($row['end_date']) ?>"></div>
                        <div class="col-md-6 mb-3"><label>Status</label><select name="edit_status" class="form-control"><option value="1" <?= ($row['status'] == 1) ? 'selected' : '' ?>>Active (Visible)</option><option value="0" <?= ($row['status'] == 0) ? 'selected' : '' ?>>Inactive (Hidden)</option></select></div>
                        <div class="col-12 mb-3"><label>Description</label><textarea name="decription" class="form-control"><?= htmlspecialchars($row['decription']) ?></textarea></div>
                        <div class="col-md-6 mb-3">
                            <label>Show Times</label><br>
                            <?php $sql = mysqli_query($conn,"SELECT * FROM theater_show"); if(mysqli_num_rows($sql) > 0): while($showTime = mysqli_fetch_assoc($sql)): $checked = in_array($showTime['show'], $seats) ? 'checked' : ''; ?>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="show[]" value="<?= $showTime['show'] ?>" <?= $checked ?>><label class="form-check-label"><?= $showTime['show'] ?></label></div>
                            <?php endwhile; endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Poster</label><br><img src="image/<?= htmlspecialchars($row['image']) ?>" width="80" class="mb-2"><br><input type="file" name="edit_img" class="form-control"><input type="hidden" name="old_image" value="<?= $row['image'] ?>">
                        </div>
                        <div class="col-12 text-end"><input type="submit" name="updatemovie" class="btn btn-primary" value="Update"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; endif; ?>

<!-- Add Movie Modal -->
<div class="modal fade" id="add_movie_modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Add Movie</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-12 mb-3"><label>Movie Name</label><div class="input-group"><input type="text" id="add_movie_name" name="movie_name" class="form-control" placeholder="Type a movie name to search..." required autocomplete="off"><button type="button" class="btn btn-outline-secondary btn-search-tmdb" data-target-name="#add_movie_name" data-target-id="#add_tmdb_id" data-target-results="#add_tmdb_results">Search TMDb</button></div><div id="add_tmdb_results" class="tmdb-results-container"></div></div>
                <div class="col-md-6 mb-3"><label>TMDb ID (Optional)</label><input type="number" id="add_tmdb_id" name="tmdb_id" class="form-control" placeholder="Filled automatically or enter manually"></div>
                <div class="col-md-6 mb-3"><label>Director</label><input type="text" name="directer_name" class="form-control" placeholder="Director Name" required></div>
                <div class="col-md-6 mb-3"><label>Release Date</label><input type="date" name="release_date" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Category</label><input type="text" name="category" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Language</label><input type="text" name="language" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Trailer</label><input type="text" name="tailer" class="form-control" placeholder="YouTube Link"></div>
                <div class="col-md-6 mb-3"><label>Action</label><select class="form-control" name="action"><option value="">Select Action</option><option value="upcoming">Upcoming</option><option value="running">Running</option></select></div>
                <div class="col-md-6 mb-3"><label>Start Date</label><input type="date" name="start_date" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>End Date</label><input type="date" name="end_date" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Status</label><select name="status" class="form-control"><option value="1" selected>Active (Visible)</option><option value="0">Inactive (Hidden)</option></select></div>
                <div class="col-12 mb-3"><label>Description</label><textarea name="decription" class="form-control"></textarea></div>
                <div class="col-12 mb-3">
                    <label>Show Times</label><br>
                    <?php $result_shows = mysqli_query($conn,"SELECT * FROM theater_show"); if(mysqli_num_rows($result_shows) > 0): while($showTime = mysqli_fetch_assoc($result_shows)): ?>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="show[]" value="<?= $showTime['show'] ?>"><label class="form-check-label"><?= $showTime['show'] ?></label></div>
                    <?php endwhile; endif; ?>
                </div>
                <div class="col-md-6 mb-3"><label>Poster</label><input type="file" name="img" class="form-control" required></div>
                <div class="col-12 text-end"><input type="submit" name="submit" class="btn btn-primary" value="Add Movie"></div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once("./templates/footer.php"); ?>

<!-- JAVASCRIPT FOR TMDB SEARCH -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.tmdb-results-container').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.btn-search-tmdb').forEach(button => {
        button.addEventListener('click', function() {
            const movieNameInput = document.querySelector(this.dataset.targetName);
            const tmdbIdInput = document.querySelector(this.dataset.targetId);
            const resultsContainer = document.querySelector(this.dataset.targetResults);
            const movieName = movieNameInput.value;
            if (!movieName) {
                alert('Please enter a movie name first.');
                return;
            }
            resultsContainer.style.display = 'block';
            resultsContainer.innerHTML = `<div class="tmdb-results-list"><p class="text-center p-3">Searching...</p></div>`;
            fetch(`search_tmdb.php?query=${encodeURIComponent(movieName)}`)
                .then(response => response.json())
                .then(data => {
                    const list = document.createElement('div');
                    list.classList.add('tmdb-results-list');
                    if (data.results && data.results.length > 0) {
                        data.results.slice(0, 5).forEach(movie => {
                            const releaseYear = movie.release_date ? `(${movie.release_date.split('-')[0]})` : '(N/A)';
                            const posterPath = movie.poster_path ? `https://image.tmdb.org/t/p/w92${movie.poster_path}` : 'https://via.placeholder.com/50x75.png?text=No+Img';
                            const item = document.createElement('div');
                            item.classList.add('tmdb-result-item');
                            item.dataset.tmdbId = movie.id;
                            item.dataset.movieTitle = movie.title;
                            item.innerHTML = `
                                <img src="${posterPath}" alt="${movie.title} Poster">
                                <div class="info">
                                    <strong>${movie.title}</strong>
                                    <span>${releaseYear}</span>
                                </div>`;
                            item.addEventListener('click', function() {
                                tmdbIdInput.value = this.dataset.tmdbId;
                                movieNameInput.value = this.dataset.movieTitle;
                                resultsContainer.style.display = 'none';
                                resultsContainer.innerHTML = '';
                            });
                            list.appendChild(item);
                        });
                    } else {
                        list.innerHTML = '<p class="text-center p-3">No results found.</p>';
                    }
                    resultsContainer.innerHTML = '';
                    resultsContainer.appendChild(list);
                })
                .catch(error => {
                    console.error('Error:', error);
                    resultsContainer.innerHTML = '<div class="tmdb-results-list"><p class="text-center p-3 text-danger">An error occurred.</p></div>';
                });
        });
    });
});
</script>
</body>
</html>