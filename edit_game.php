<?php
// updated to use shared config file for connection
require __DIR__."/config.php";

// only logged in users can edit games
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$id = $_GET['id'] ?? 0;

// id = ? AND user_id = ? means you can only open games that belong to you
$stmt = $conn->prepare("SELECT * FROM games WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// no row means the game doesn't exist or it isn't yours
if(!$row){
    die("Game not found. <a href='games.php'>View My Games</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Edit Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- updated to used shared nav file -->
    <?php require __DIR__."/nav.php"; ?>

    <!-- lets you edit games and fills in edit sections with saved info -->
    <main class="page">
        <h1>Edit Game</h1>
        <form class="form-box" action="update_game.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>

            <label for="platform">Platform</label>
            <select id="platform" name="platform" required>
                <option value="PC" <?php echo ($row['platform'] === "PC") ? "selected" : ""; ?>>PC</option>
                <option value="PlayStation" <?php echo ($row['platform'] === "PlayStation") ? "selected" : ""; ?>>PlayStation</option>
                <option value="Xbox" <?php echo ($row['platform'] === "Xbox") ? "selected" : ""; ?>>Xbox</option>
                <option value="Switch" <?php echo ($row['platform'] === "Switch") ? "selected" : ""; ?>>Switch</option>
            </select>

            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre" value="<?php echo htmlspecialchars($row['genre']); ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Unplayed" <?php echo ($row['status'] === "Unplayed") ? "selected" : ""; ?>>Unplayed</option>
                <option value="Playing" <?php echo ($row['status'] === "Playing") ? "selected" : ""; ?>>Playing</option>
                <option value="Completed" <?php echo ($row['status'] === "Completed") ? "selected" : ""; ?>>Completed</option>
            </select>

            <label for="hours">Hours Played</label>
            <input type="number" id="hours" name="hours" value="<?php echo $row['hours']; ?>" min="0" required>

            <label for="rating">Rating (0-10, 0 = not rated)</label>
            <input type="number" id="rating" name="rating" value="<?php echo $row['rating']; ?>" min="0" max="10" required>

            <label for="notes">Notes</label>
            <input type="text" id="notes" name="notes" value="<?php echo htmlspecialchars($row['notes']); ?>" maxlength="500">

            <button type="submit">Update Game</button>
        </form>

        <p><a href="games.php">Cancel</a></p>
    </main>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>