<?php
require __DIR__."/config.php";

// only logged in users can see this page
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// totals 
$stmt = $conn->prepare("SELECT COUNT(*) AS total_games, SUM(hours) AS total_hours, SUM(status = 'Completed') AS completed, ROUND(100 * SUM(status = 'Completed') / COUNT(*)) AS percent FROM games WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

$total_games = $row['total_games'];
$total_hours = $row['total_hours'] ?? 0;
$completed = $row['completed'] ?? 0;
$percent = $row['percent'] ?? 0;

// most common genre in user's library
$stmt = $conn->prepare("SELECT genre, COUNT(*) AS num FROM games WHERE user_id = ? GROUP BY genre ORDER BY num DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$genreRow = $result->fetch_assoc();
$stmt->close();

$favorite = $genreRow ? htmlspecialchars($genreRow['genre']) : "-";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | My Stats</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>My Stats</h1>

        <!-- stat tiles -->
        <div class="stat-tile">
            <p class="stat-number"><?php echo $total_games; ?></p>
            <p>Total Games</p>
        </div>

        <div class="stat-tile">
            <p class="stat-number"><?php echo $total_hours; ?></p>
            <p>Hours Played</p>
        </div>

        <div class="stat-tile">
            <p class="stat-number"><?php echo $completed; ?></p>
            <p>Completed</p>
        </div>

        <div class="stat-tile">
            <p class="stat-number"><?php echo $favorite; ?></p>
            <p>Favorite Genre</p>
        </div>

        <!-- completion progress bar, PHP fills in the width -->
        <h2>Completion</h2>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?php echo $percent; ?>%;"></div>
        </div>
        <p><?php echo $completed; ?> of <?php echo $total_games; ?> games completed (<?php echo $percent; ?>%)</p>
    </main>

</body>
</html>

<?php
$conn->close();
?>