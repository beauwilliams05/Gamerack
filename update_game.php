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

$stmt = $conn->prepare("UPDATE games SET title=?, platform=?, genre=?, status=?, hours=? WHERE id=? AND user_id=?");

$stmt->bind_param("ssssiii", $title, $platform, $genre, $status, $hours, $id, $user_id);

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