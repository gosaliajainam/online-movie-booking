<?php
// Ensure a session is started if not already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once "Database.php"; 

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Page Preloder -->
<div id="preloder">
    <div class="loader"></div>
</div>

<!-- Offcanvas Menu (For Mobile) -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
    <div class="offcanvas__option">
        <div class="offcanvas__links">
            <a href="login_form.php">Sign in</a>
            <a href="register_form.php">Register</a>
        </div>
    </div>
    <!-- The mobile menu is cloned into this div by slicknav.js -->
    <div id="mobile-menu-wrap"></div>
</div>
<!-- Offcanvas Menu End -->

<!-- Global Stylesheets -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="css/header.css" type="text/css">
<link rel="stylesheet" href="css/dark-mode.css" type="text/css">

<!-- Header Section Begin (Using ORIGINAL functional structure) -->
<header class="header">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3">
                <div class="header__logo">
                    <a href="./index.php"><img src="img/logo.png" alt="Inox Theatre"></a>
                </div>
            </div>
            <div class="col-lg-9 col-md-9">
                <div class="header__nav-wrapper">
                    <!-- Desktop Navigation (This is what slicknav.js targets) -->
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>"><a href="./index.php">Home</a></li>
                            <li class="<?= ($currentPage == 'allmovie.php') ? 'active' : '' ?>"><a href="allmovie.php">All Movie</a></li>
                            <li class="<?= ($currentPage == 'about.php') ? 'active' : '' ?>"><a href="about.php">About US</a></li>
                            <li class="<?= ($currentPage == 'feedback.php') ? 'active' : '' ?>"><a href="./feedback.php">Feedback</a></li>
                            <li class="<?= ($currentPage == 'contact.php') ? 'active' : '' ?>"><a href="./contact.php">Contacts</a></li>
                        </ul>
                    </nav>

                    <!-- Header Actions: Dark Mode & User Menu -->
                    <div class="header__right">
                        <button id="darkModeToggle" title="Toggle dark mode">
                            <i class="fa-solid fa-moon"></i>
                            <i class="fa-solid fa-sun"></i>
                        </button>
                        
                        <?php if (isset($_SESSION['uname'])): ?>
                            <?php
                                $uname = $_SESSION['uname'];
                                $user_query_result = mysqli_query($conn, "SELECT image FROM user WHERE username ='" . mysqli_real_escape_string($conn, $uname) . "'");
                                $user_row = mysqli_fetch_array($user_query_result);
                                $avatar_path = 'image/img_avatar.png';
                                if ($user_row && !empty($user_row['image'])) { $avatar_path = 'admin/image/' . htmlspecialchars($user_row["image"]); }
                            ?>
                            <div class="user-menu">
                                <button class="user-menu-trigger">
                                    <img src="<?= $avatar_path ?>" alt="Avatar" class="avatar">
                                    <span class="username">Hi, <?php echo htmlspecialchars($_SESSION['uname']); ?></span>
                                </button>
                                <ul class="user-dropdown">
                                    <li><a href="my_bookings.php">My Bookings</a></li>
                                    <li><a href="edit_profile.php">Edit Account</a></li>
                                    <li><a href="logout.php" style="fontcolor: red;">Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <div class="logged-out-links">
                                <a href="login_form.php">Sign In</a>
                                <a href="register_form.php" class="btn-primary">Register</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu Trigger (This is what main.js targets) -->
        <div class="canvas__open">
            <i class="fa fa-bars"></i>
        </div>
    </div>
</header>
<!-- Header Section End -->

<script src="js/dark-mode.js"></script>
<script>
    // Auto-hiding header script
    let lastScrollTop = 0;
    const header = document.querySelector('.header');
    window.addEventListener("scroll", function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        if (scrollTop > lastScrollTop && scrollTop > 80) {
            header.classList.add('header-hidden');
        } else {
            header.classList.remove('header-hidden');
        }
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    }, false);
</script>