 
  <!-- Sidebar -->
  <nav class="sidebar">
    <ul class="nav flex-column">
      <?php 
        $uri = $_SERVER['REQUEST_URI']; 
        $uriAr = explode("/", $uri);
        $page = end($uriAr);
      ?>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'index.php') echo 'active'; ?>" href="index.php">
          <span data-feather="home"></span>
          Dashboard
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'Add-movie.php') echo 'active'; ?>" href="Add-movie.php">
          <span data-feather="users"></span>
          Add Movie
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'Theater_and_show.php') echo 'active'; ?>" href="Theater_and_show.php">
          <span data-feather="users"></span>
          Theater and Show
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'customers.php') echo 'active'; ?>" href="customers.php">
          <span data-feather="users"></span>
          Customers
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'Feedback.php') echo 'active'; ?>" href="Feedback.php">
          <span data-feather="users"></span>
          Feedback
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($page == 'users.php') echo 'active'; ?>" href="users.php">
          <span data-feather="users"></span>
          Users
        </a>
      </li>
    </ul>
  </nav>




