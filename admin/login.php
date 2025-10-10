<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Form</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

    <script src="js/jquery-3.5.1.min.js"></script>
    <script type="text/javascript" src="ajaxValidation.js"></script>

    <link rel="stylesheet" href="css/admin_login.css">
</head>
<body>

  <div class="parent-container">
    <div class="login-card">
        <h2 class="login-card-title">Admin Login</h2>

        <div class="form-group">
            <label for="userName" class="form-label">Name</label>
            <input type="text" class="form-control" id="userEmail" placeholder="Enter your name">
        </div>

        <div class="form-group">
            <label for="userPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="userPassword" placeholder="Enter your password">
        </div>

        
        <p id="message"></p>

        <div class="form-group">
            <button class="btn btn-primary" id="checkValidation">LOGIN</button>
        </div>
    </div>
  </div>

</body>
</html>