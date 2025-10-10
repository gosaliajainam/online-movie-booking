<?php
function generateBreadcrumbs($currentPage, $extra = []) {
    $breadcrumbs = [];
    $breadcrumbs[] = ['label' => 'All Movies', 'url' => 'allmovie.php', 'page' => 'allmovies'];

    // Movie Name
    if (!empty($extra['movie']) && !empty($extra['id'])) {
        $breadcrumbs[] = [
            'label' => $extra['movie'],
            'url'   => "movie_details.php?pass=" . $extra['id'],
            'page'  => 'movie_details'
        ];
        // Store in session for next pages
        $_SESSION['last_movie_name'] = $extra['movie'];
        $_SESSION['last_movie_pass'] = $extra['id'];
    } else if (!empty($_SESSION['last_movie_name']) && !empty($_SESSION['last_movie_pass'])) {
        $breadcrumbs[] = [
            'label' => $_SESSION['last_movie_name'],
            'url'   => "movie_details.php?pass=" . $_SESSION['last_movie_pass'],
            'page'  => 'movie_details'
        ];
    }

    // Seat Booking
    if ($currentPage === 'seatbooking' || $currentPage === 'payment') {
        $breadcrumbs[] = ['label' => 'Seat Booking', 'url' => 'seatbooking.php', 'page' => 'seatbooking'];
    }

    // Payment
    if ($currentPage === 'payment') {
        $breadcrumbs[] = ['label' => 'Payment', 'url' => 'payment.php', 'page' => 'payment'];
    }

    // Render
    echo '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    foreach ($breadcrumbs as $crumb) {
        if ($currentPage === $crumb['page']) {
            // Current page: NOT clickable
            echo '<li class="breadcrumb-item active" aria-current="page">'.htmlspecialchars($crumb['label']).'</li>';
        } else {
            // Other pages: clickable
            echo '<li class="breadcrumb-item"><a href="'.$crumb['url'].'">'.htmlspecialchars($crumb['label']).'</a></li>';
        }
    }
    echo '</ol></nav>';
}
?>
