<!--changed file to php so that only logged in users can see the page -->
<?php
// updated to use shared config file for connection
require __DIR__."/config.php";

// only logged in users can see this page
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Add / Edit Game</title>
    <link rel="stylesheet" href="style.css">
    <!-- May have to remove if script.js stays unused, review this after adding features!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!! -->
    <script src="script.js"></script>
</head>
<body>

    <!-- updated to use shared nav file -->
    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>Add / Edit Game</h1>

        <!-- form for additing/editing game list elements (link to PHP later) -->
        <form class="form-box" id="gameForm" action="save_game.php" method="post">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="Game title" required>

            <label for="platform">Platform</label>
            <select id="platform" name="platform" required>
                <option value="PC">PC</option>
                <option value="PlayStation">PlayStation</option>
                <option value="Xbox">Xbox</option>
                <option value="Switch">Switch</option>
            </select>

            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre" placeholder="e.g. RPG" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Unplayed">Unplayed</option>
                <option value="Playing">Playing</option>
                <option value="Completed">Completed</option>
            </select>

            <label for="hours">Hours Played</label>
            <input type="number" id="hours" name="hours" placeholder="0" min="0" required>

            <label for="rating">Rating (0-10, 0 = not rated)</label>
            <input type="number" id="rating" name="rating" value="0" min="0" max="10" required>

            <label for="notes">Notes</label>
            <input type="text" id="notes" name="notes" placeholder="Notes about this game" maxlength="500">

            <button type="submit">Save Game</button>
        </form>

        <p><a href="games.php">Cancel</a></p>
    </main>

</body>
</html>