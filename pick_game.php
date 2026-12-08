<?php
require __DIR__."/config.php";

// only logged in users can pick games
if(!isset($_SESSION['user_id'])){
    echo "Please log in first.";
    exit;
}
$user_id = $_SESSION['user_id'];

$status = $_GET['status'] ?? "";
$platform = $_GET['platform'] ?? "";
$genre = $_GET['genre'] ?? "";
$genreLike = "%" . $genre . "%";

$stmt = $conn->prepare("SELECT title, platform, genre, status, notes FROM games WHERE user_id = ? AND (status = ? OR ? = '') AND (platform = ? OR ? = '') AND genre LIKE ? ORDER BY RAND() LIMIT 1");
$stmt->bind_param("isssss", $user_id, $status, $status, $platform, $platform, $genreLike);
$stmt->execute();
$result = $stmt->get_result();
$game = $result->fetch_assoc();
$stmt->close();

if($game){
    echo "<div class='form-box'>";
    echo "<p class='stat-number'>" . htmlspecialchars($game['title']) . "</p>";
    echo "<p>" . htmlspecialchars($game['platform']) . " | " . htmlspecialchars($game['genre']) . " | " . htmlspecialchars($game['status']) . "</p>";

    if($game['notes'] !== ""){
        echo "<p>Your note: " . htmlspecialchars($game['notes']) . "</p>";
    }
    echo "</div>";
}
else{
    echo "<p>No games match your filters.</p>";
}

$conn->close();
?>