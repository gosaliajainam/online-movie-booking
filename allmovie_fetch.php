<?php
// allmovie_fetch.php

include('database_connection.php');

if (isset($_POST["action"])) {
    $query = "SELECT * FROM add_movie WHERE status = '1'";

    if (isset($_POST["categroy"]) && !empty($_POST["categroy"])) {
        $categroy_filter = implode("','", $_POST["categroy"]);
        // Secure the input before adding to the query
        $safe_category_filter = mysqli_real_escape_string($conn, $categroy_filter);
        $query .= " AND categroy IN('" . $safe_category_filter . "')";
    }
    if (isset($_POST["language"]) && !empty($_POST["language"])) {
        $language_filter = implode("','", $_POST["language"]);
        // Secure the input
        $safe_language_filter = mysqli_real_escape_string($conn, $language_filter);
        $query .= " AND language IN('" . $safe_language_filter . "')";
    }

    // Advanced Filtering: OR-based search
    if (isset($_POST["keywords"]) && !empty($_POST["keywords"])) {
        // Split keywords by comma
        $keywords = explode(",", $_POST["keywords"]);
        $keywords = array_map('trim', $keywords); // Remove extra spaces

        $orConditions = []; // This will hold all OR conditions
        foreach ($keywords as $word) {
            // Escape each keyword to prevent SQL injection
            $word = mysqli_real_escape_string($conn, $word);

            // Add a condition to match against multiple columns
            $orConditions[] = "(movie_name LIKE '%$word%' 
                                OR directer LIKE '%$word%' 
                                OR categroy LIKE '%$word%' 
                                OR language LIKE '%$word%')";
        }

        // Combine all OR conditions with OR operator and attach to main query
        if(count($orConditions) > 0) {
            $query .= " AND (" . implode(" OR ", $orConditions) . ")";
        }
    }

    $result = mysqli_query($conn, $query);
    $output = '';

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $button_text = ($row['action'] == "running") ? 'Book Now' : 'Upcoming';
            $button_class = ($row['action'] == "running") ? 'btn-primary' : 'btn-secondary';

            // Each movie is wrapped in a div. Owl Carousel will treat this as one slide.
            $output .= '
            <div class="col-sm-6 col-lg-4 d-flex align-items-stretch">
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="admin/image/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['movie_name']) . '">
                    </div>
                    <div class="movie-card-content">
                        <h4>' . htmlspecialchars($row['movie_name']) . '</h4>
                        <p>
                            <strong>Director:</strong> ' . htmlspecialchars($row['directer']) . '<br />
                            <strong>Category:</strong> ' . htmlspecialchars($row['categroy']) . '<br />
                            <strong>Language:</strong> ' . htmlspecialchars($row['language']) . '
                        </p>
                        <a href="movie_details.php?pass=' . htmlspecialchars($row['id']) . '" class="btn ' . $button_class . ' btn-book-now">' . $button_text . '</a>
                    </div>
                </div>
            </div>';
        }
    } else {
        $output = '<div class="col-12"><h3 class="text-center text-muted">No Movies Found Matching Your Criteria</h3></div>';
    }
    echo $output;
}
?>