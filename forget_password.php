<html>
<head>
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
    <link rel="stylesheet" href="./css/login_form.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="parent-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <a href="index.php"><img src="img/logo.png" alt="Logo" style="width:150px;"></a>
            </div>

            <form method="POST" action="forgot_password_request.php">
                <div class="mb-3">
                    <label for="email" class="form-label"><b>Email Address:</b></label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your registered email" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <a href="login_form.php">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
