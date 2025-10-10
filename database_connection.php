
<?php
$servername = "localhost";
$username   = "root";       // default in XAMPP/MAMP
$password   = "";           // usually empty in XAMPP
$database   = "moviebook";  // the DB you created

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
