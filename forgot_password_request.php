<?php
// forgot_password_request.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include 'Database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    // Default message (security)
    $message = "If this email is registered, you will receive a password reset link.";

    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailEsc = mysqli_real_escape_string($conn, $email);

        $sql = "SELECT id FROM user WHERE email='$emailEsc' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $token = bin2hex(random_bytes(50)); // secure token

            // Save new token + expiry (1 hour from now)
            $update_sql = "
                UPDATE user 
                SET reset_token='$token', reset_expires=DATE_ADD(NOW(), INTERVAL 1 HOUR) 
                WHERE id='{$row['id']}'
            ";
            mysqli_query($conn, $update_sql);

            // Build reset link
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $resetLink = $protocol . "://{$_SERVER['HTTP_HOST']}/Web_Project-Moviebook/reset_password.php?token=$token";

            // Send email
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'sandbox.smtp.mailtrap.io';
                $mail->SMTPAuth = true;
                $mail->Username = '9fbb6cf2b92656'; // update for your Mailtrap
                $mail->Password = '7377a2daa43996'; // update for your Mailtrap
                $mail->SMTPSecure = 'tls';
                $mail->Port = 2525;

                $mail->setFrom('from@example.com', 'MovieBook');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $mail->Body = "
                    <h2>Password Reset Request</h2>
                    <p>Click the button below to reset your password. This link will expire in 1 hour.</p>
                    <p><a href='$resetLink' style='display:inline-block;padding:10px 20px;background:#4CAF50;color:#fff;text-decoration:none;border-radius:5px;'>Reset Password</a></p>
                    <p>If you didn't request a password reset, ignore this email.</p>
                ";

                $mail->send();
            } catch (Exception $e) {
                error_log("Mailer Error: " . $mail->ErrorInfo);
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/login_form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="parent-container">
    <div class="login-card">
      <div class="text-center mb-4">
        <a href="index.php"><img src="img/logo.png" alt="Logo" style="width:150px;"></a>
      </div>

      <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="email" class="form-label"><b>Email Address:</b></label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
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
