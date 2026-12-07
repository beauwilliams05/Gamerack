<?php
//updated to use shared config file for connection
require __DIR__."/config.php";

// only logged in users can add games
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// read what the form sent
$title = $_POST['title'];
$platform = $_POST['platform'];
$genre = $_POST['genre'];
$status = $_POST['status'];
$hours = $_POST['hours'];
$rating = $_POST['rating'];
$notes = $_POST['notes'];

$stmt = $conn->prepare("INSERT INTO games(user_id, title, platform, genre, status, hours, rating, notes) VALUES(?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("issssiis", $user_id, $title, $platform, $genre, $status, $hours, $rating, $notes);

if($stmt->execute()){
    header("Location:games.php");
    exit;
}
else{
    echo "Failed to add game. <a href='games.php'>View My Games</a>";
}

$stmt->close();
$conn->close();
?>