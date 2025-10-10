<?php
include "Database.php";

$username = $_POST['username'];
$sql = "SELECT * FROM user WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $suggestions = [];
    for($i=1; $i<=10; $i++){
        $newName = $username . rand(1, 99);
        $check = mysqli_query($conn, "SELECT * FROM user WHERE username='$newName'");
        if(mysqli_num_rows($check) == 0){
            $suggestions[] = $newName;
        }
        if(count($suggestions) == 3) break;
    }
    echo "Username taken. Try: " . implode(", ", $suggestions);
} else {
    echo ""; // username available
}
?>
