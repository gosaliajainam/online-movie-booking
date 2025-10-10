<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['uname'])) {
    header("Location: login_form.php");
    exit();
}

include_once 'Database.php';

$username = $_SESSION['uname'];
$error_message = '';

// --- HANDLE FORM SUBMISSION (POST REQUEST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get new data from form
    $new_email = $_POST['email'];
    $new_mobile = $_POST['mobile'];
    $new_city = $_POST['city'];

    // --- Database Update Logic ---
    // Build the query dynamically
    $query = "UPDATE user SET email = ?, mobile = ?, city = ?";
    $params = [$new_email, $new_mobile, $new_city];
    $types = "sss";
    
    // If a new password was entered, add it to the query
    if (!empty($_POST['password'])) {
        $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query .= ", password = ?";
        $params[] = $new_password;
        $types .= "s";
    }

    $query .= " WHERE username = ?";
    $params[] = $username;
    $types .= "s";

    $stmt = $conn->prepare($query);
    // Use call_user_func_array to bind params dynamically
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
         // Redirect back to profile page on success
        header("Location: my_bookings.php?status=update_success");
        exit();
    } else {
        $error_message = "Error updating record: " . $conn->error;
    }
    $stmt->close();
}


// --- FETCH CURRENT USER DATA (for GET request to show the form) ---
$query = "SELECT email, mobile, city, image FROM user WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 { margin-bottom: 25px; }
        .current-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Edit Your Profile</h2>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <!-- The form no longer needs enctype="multipart/form-data" -->
            <form action="edit_profile.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($username); ?>" disabled>
                    <div class="form-text">Your username cannot be changed.</div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile</label>
                    <input type="text" class="form-control" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($user['city']); ?>" required>
                </div>

                <hr class="my-4">
                
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <div class="form-text">Leave this blank if you don't want to change your password.</div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                <a href="my_bookings.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>