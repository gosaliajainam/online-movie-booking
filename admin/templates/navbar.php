<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow d-flex justify-content-between">
   
	<a class="navbar-brand col-sm-3 col-md-2 mr-0 d-flex align-items-center" href="#">
    <img src="../img/logo.png" alt="" style="height:30px;">
	</a>


    <div class="d-flex align-items-center px-3 gap-2">
        <?php if (isset($_SESSION['admin'])): ?>
            <a class="nav-link btn btn-outline-light" href="register.php">Add Admin</a>
            <a class="nav-link btn btn-outline-light" href="../admin/admin-logout.php">Sign Out</a>
        <?php endif; ?>
    </div>
</nav>
