<?php
require __DIR__."/config.php";

// only logged in users can pick games
if(!isset($_SESSION['user_id'])){
    echo "Please log in first.";
    exit;
}

// same filters as the Community page
$search = $_GET['search'] ?? "";
$genre = $_GET['genre'] ?? "";
$searchLike = "%" . $search . "%";
$genreLike = "%" . $genre . "%";

$stmt = $conn->prepare("SELECT games.title, MIN(games.genre) AS genre, COUNT(DISTINCT games.user_id) AS players, ROUND(AVG(NULLIF(games.rating, 0)), 1) AS avg_rating FROM games JOIN users ON games.user_id = users.id WHERE users.is_public = 1 AND games.title LIKE ? AND games.genre LIKE ? GROUP BY games.title ORDER BY RAND() LIMIT 1");
$stmt->bind_param("ss", $searchLike, $genreLike);
$stmt->execute();
$result = $stmt->get_result();
$game = $result->fetch_assoc();
$stmt->close();

if($game){
    $avg = ($game['avg_rating'] !== null) ? $game['avg_rating'] . "/10" : "-";

    echo "<div class='form-box'>";
    echo "<p class='stat-number'>" . htmlspecialchars($game['title']) . "</p>";
    echo "<p>" . htmlspecialchars($game['genre']) . " | Players: " . $game['players'] . " | Average rating: " . $avg . "</p>";
    echo "</div>";
}
else{
    echo "<p>No community games match your filters.</p>";
}

$conn->close();
?>