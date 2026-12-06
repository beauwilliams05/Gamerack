<?php
// updated to use shared config file for connection
require __DIR__."/config.php";

// only logged in users can delete games
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// which game to delete
$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM games WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);

if($stmt->execute()){
    header("Location:games.php");
    exit;
}
else{
    echo "Failed to delete game. <a href='games.php'>View My Games</a>";
}

$stmt->close();
$conn->close();
?>