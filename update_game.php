<?php
require __DIR__."/config.php";

// only logged in users can update games
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$id = $_POST['id'];
$title = $_POST['title'];
$platform = $_POST['platform'];
$genre = $_POST['genre'];
$status = $_POST['status'];
$hours = $_POST['hours'];
$rating = $_POST['rating'];
$notes = $_POST['notes'];

$stmt = $conn->prepare("UPDATE games SET title=?, platform=?, genre=?, status=?, hours=?, rating=?, notes=? WHERE id=? AND user_id=?");

$stmt->bind_param("ssssiisii", $title, $platform, $genre, $status, $hours, $rating, $notes, $id, $user_id);

if($stmt->execute()){
    header("Location:games.php");
    exit;
}
else{
    echo "Failed to update game. <a href='games.php'>View My Games</a>";
}

$stmt->close();
$conn->close();
?>