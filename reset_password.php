<?php
include "Database.php";

$message = '';
$token = '';

// Check token from URL
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $sql = "SELECT * FROM user WHERE reset_token='$token' AND reset_expires > NOW()";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {
        $token = '';
        $message = "Invalid or expired link.";
    }
}

// Handle password reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['token'])) {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

    if ($password === $cpassword) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE user SET password='$hashed', reset_token=NULL, reset_expires=NULL WHERE reset_token='$token'";
        if (mysqli_query($conn, $update_sql)) {
            $message = "Password successfully reset. You can now log in.";
            $token = '';
        } else {
            $message = "Database error: " . mysqli_error($conn);
        }
    } else {
        $message = "Passwords do not match.";
    }
}
?>
<html>
<head>
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/login_form.css">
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
            <a href="index.php"><img src="img/logo.png" alt="Logo" style="width:150px;"></a>
        </div>

        <h4 class="text-center mb-4">Reset Password</h4>

        <?php if ($message && stripos($message, 'successfully reset') !== false): ?>
            <div class="alert alert-success text-center"><?php echo htmlspecialchars($message); ?></div>
            <div class="text-center mt-3">
                <a href="login_form.php" class="btn btn-primary">Go to Login</a>
            </div>
            <script>
                // Optional: redirect automatically after 3 seconds
                setTimeout(function(){
                    window.location.href = 'login_form.php';
                }, 3000);
            </script>

        <?php elseif ($token): ?>
            <form method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div class="mb-3">
                    <label class="form-label"><b>New Password:</b></label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="password" id="newPassword" placeholder="Enter new password" required>
                        <span class="input-group-text" id="toggleNewPassword" style="cursor:pointer;">
                            <i class="fa fa-eye" id="eyeNew"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><b>Confirm Password:</b></label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="cpassword" id="confirmPassword" placeholder="Confirm new password" required>
                        <span class="input-group-text" id="toggleConfirmPassword" style="cursor:pointer;">
                            <i class="fa fa-eye" id="eyeConfirm"></i>
                        </span>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </div>

                <div class="text-center">
                    <a href="login_form.php" class="text-primary">Back to Login</a>
                </div>
            </form>

        <?php else: ?>
            <div class="alert alert-danger text-center">Invalid or expired link.</div>
            <div class="text-center mt-3">
                <a href="login_form.php" class="btn btn-primary">Back to Login</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById("toggleNewPassword")?.addEventListener("click", function() {
    let pw = document.getElementById("newPassword");
    let icon = document.getElementById("eyeNew");
    pw.type = pw.type === "password" ? "text" : "password";
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
});

document.getElementById("toggleConfirmPassword")?.addEventListener("click", function() {
    let pw = document.getElementById("confirmPassword");
    let icon = document.getElementById("eyeConfirm");
    pw.type = pw.type === "password" ? "text" : "password";
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
});
</script>
</body>
</html>
