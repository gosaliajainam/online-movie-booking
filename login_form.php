<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
    <link rel="stylesheet" href="./css/login_form.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <style>
        /* Ensure button text always visible */
        .btn-primary {
            color: #fff !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="parent-container">
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="img/logo.png" alt="Logo" style="width: 150px;">
        </div>

        <form id="loginForm" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label"><b>Username:</b></label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username or email">
                <div id="nameerror" class="form-text text-danger"></div>
            </div>

            <div class="mb-3 position-relative">
                <label for="password" class="form-label"><b>Password:</b></label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password">
                    <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
                <div id="passerror" class="form-text text-danger"></div>
                <div id="msg" class="form-text text-danger"></div>
            </div>

            <div class="d-grid">
                <button type="button" class="btn btn-primary" id="login">LOGIN</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="forget_password.php">Forgot your Password?</a>
            <hr class="my-3">
            Don't have an account? <a href="register_form.php">Register now</a><br>
            Are you an admin? <a href="admin/login.php">Log in here</a>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // Toggle password visibility
    $("#togglePassword").click(function(){
        let pw = $("#password");
        let icon = $("#eyeIcon");
        let type = pw.attr("type") === "password" ? "text" : "password";
        pw.attr("type", type);
        icon.toggleClass("fa-eye fa-eye-slash");
    });

    // AJAX login
    $("#login").click(function(){
        let username = $("#username").val().trim();
        let password = $("#password").val().trim();
        let isValid = true;

        $("#nameerror, #passerror, #msg").html("");

        if(username === ""){
            $("#nameerror").html("! Username is required.");
            isValid = false;
        }
        if(password === ""){
            $("#passerror").html("! Password is required.");
            isValid = false;
        }

        if(!isValid) return;

        $.ajax({
            url: 'login.php',
            type: 'POST',
            data: {username: username, password: password},
            success: function(response){
                if(response.trim() === "1"){
                    window.location.href = "index.php";
                } else {
                    $("#msg").html(response);
                }
            },
            error: function(){
                $("#msg").html("! An error occurred. Please try again.");
            }
        });
    });

});
</script>
</body>
</html>
