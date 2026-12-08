<?php
// updated to use shared config file for connection
require __DIR__."/config.php";

// only logged in users can see this page
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// read the filter choices from the filter input
$status = isset($_GET['status']) ? $_GET['status'] : "";
$platform = isset($_GET['platform']) ? $_GET['platform'] : "";
$genre = isset($_GET['genre']) ? $_GET['genre'] : "";

// sorting options
$sort = $_GET['sort'] ?? "newest";

if($sort === "title"){
    $orderBy = "title ASC";
}
elseif($sort === "hours"){
    $orderBy = "hours DESC";
}
elseif($sort === "rating"){
    $orderBy = "rating DESC";
}
else{
    $orderBy = "id DESC";
}

// table or cards, defaults table
$view = $_GET['view'] ?? "table";

// code for filter autofill (the % autofill so "ti" would showe "Action", but it also shows other genres that contain exactly "ti")
$genreLike = "%" . $genre . "%";

// a blank filter matches everything, otherwise it must match
// only this user's games now too
$stmt = $conn->prepare("SELECT * FROM games WHERE user_id = ? AND (status = ? OR ? = '') AND (platform = ? OR ? = '') AND genre LIKE ? ORDER BY " . $orderBy);
$stmt->bind_param("isssss", $user_id, $status, $status, $platform, $platform, $genreLike);
$stmt->execute();
$results = $stmt->get_result();
?>

<?php if(!isset($_GET['ajax'])){ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | My Games</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- updated to used shared nav file -->
    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>My Games</h1>

        <!-- Filter bar -->
        <form class="filter-bar" id="filterForm" method="get" action="games.php">
            <label for="filterStatus">Status</label>
            <select id="filterStatus" name="status">
                <option value="" <?php echo ($status === "") ? "selected" : ""; ?>>All</option>
                <option value="Unplayed" <?php echo ($status === "Unplayed") ? "selected" : ""; ?>>Unplayed</option>
                <option value="Playing" <?php echo ($status === "Playing") ? "selected" : ""; ?>>Playing</option>
                <option value="Completed" <?php echo ($status === "Completed") ? "selected" : ""; ?>>Completed</option>
            </select>

            <label for="filterPlatform">Platform</label>
            <select id="filterPlatform" name="platform">
                <option value="" <?php echo ($platform === "") ? "selected" : ""; ?>>All</option>
                <option value="PC" <?php echo ($platform === "PC") ? "selected" : ""; ?>>PC</option>
                <option value="PlayStation" <?php echo ($platform === "PlayStation") ? "selected" : ""; ?>>PlayStation</option>
                <option value="Xbox" <?php echo ($platform === "Xbox") ? "selected" : ""; ?>>Xbox</option>
                <option value="Switch" <?php echo ($platform === "Switch") ? "selected" : ""; ?>>Switch</option>
            </select>

            <label for="filterGenre">Genre</label>
            <input type="text" id="filterGenre" name="genre" placeholder="e.g. RPG" value="<?php echo htmlspecialchars($genre); ?>">

            <label for="filterSort">Sort by</label>
            <select id="filterSort" name="sort">
                <option value="newest" <?php echo ($sort === "newest") ? "selected" : ""; ?>>Newest added</option>
                <option value="title" <?php echo ($sort === "title") ? "selected" : ""; ?>>Titles A-Z</option>
                <option value="hours" <?php echo ($sort === "hours") ? "selected" : ""; ?>>Most hours</option>
                <option value="rating" <?php echo ($sort === "rating") ? "selected" : ""; ?>>Highest rating</option>
            </select>

            <label for="filterView">View</label>
            <select id="filterView" name="view">
                <option value="table" <?php echo ($view === "table") ? "selected" : ""; ?>>Table</option>
                <option value="cards" <?php echo ($view === "cards") ? "selected" : ""; ?>>Cards</option>
            </select>

            <button type="submit">Filter</button>
        </form>
        <button id="randomBtn">Pick a random game</button>
        <div id="randomOutput"></div>
                <div id="gameList">
        <?php } ?>

        <?php if($view === "cards"){ ?>

            <div>
                <?php
                if($results->num_rows > 0){
                    while($row = $results->fetch_assoc()){
                        $id = $row['id'];
                        $title = htmlspecialchars($row['title']);
                        $platform = htmlspecialchars($row['platform']);
                        $genre = htmlspecialchars($row['genre']);
                        $status = htmlspecialchars($row['status']);
                        $hours = $row['hours'];
                        $rating = ($row['rating'] > 0) ? $row['rating'] . "/10" : "-";
                        $notes = htmlspecialchars($row['notes']);

                        $noteLine = ($notes !== "") ? "<p>Notes: {$notes}</p>" : "";

                        echo "<div class='game-card'>
                            <p class='card-title'>{$title}</p>
                            <p>{$platform} | {$genre}</p>
                            <p class='status-{$status}'>{$status}</p>
                            <p>{$hours} hours | Rating: {$rating}</p>
                            {$noteLine}
                            <a href='edit_game.php?id={$id}'>Edit</a>
                            <form method='post' action='mark_completed.php' class='delete-button'>
                                <input type='hidden' name='id' value='{$id}'>
                                <button type='submit'>Mark Completed</button>
                            </form>
                            <form method='post' action='delete_game.php' class='delete-button' onsubmit=\"return confirm('Delete this game?')\">
                                <input type='hidden' name='id' value='{$id}'>
                                <button type='submit'>Delete</button>
                            </form>
                        </div>";
                    }
                }
                else{
                    echo "<p>No games found.</p>";
                }
                ?>
            </div>

        <?php } else{ ?>
            <!-- game list, built from the database -->
            <table border="1" id="gameTable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Platform</th>
                    <th>Genre</th>
                    <th>Status</th>
                    <th>Hours</th>
                    <th>Rating</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($results->num_rows > 0){
                    // builds one table row for every game in the database
                    while($row = $results->fetch_assoc()){
                        $id = $row['id'];
                        //htmlspecialchars() prevents names like "<script>..." from getting run as code (credit to VS code autofill and Google)
                        $title = htmlspecialchars($row['title']);
                        $platform = htmlspecialchars($row['platform']);
                        $genre = htmlspecialchars($row['genre']);
                        $status = htmlspecialchars($row['status']);
                        $hours = $row['hours'];
                        $rating = ($row['rating'] > 0) ? $row['rating'] . "/10" : "-";
                        $notes = htmlspecialchars($row['notes']);

                        echo "<tr id='row{$id}'>
                            <td>{$title}</td>
                            <td id='platform{$id}'>{$platform}</td>
                            <td id='genre{$id}'>{$genre}</td>
                            <td id='status{$id}' class='status-{$status}'>{$status}</td>
                            <td>{$hours}</td>
                            <td>{$rating}</td>
                            <td>{$notes}</td>
                            <td>
                                <a href='edit_game.php?id={$id}'>Edit</a>
                                <form method='post' action='mark_completed.php' class='delete-button'>
                                    <input type='hidden' name='id' value='{$id}'>
                                    <button type='submit'>Mark Completed</button>
                                </form>
                                <form method='post' action='delete_game.php' class='delete-button' onsubmit=\"return confirm('Delete this game?')\">
                                    <input type='hidden' name='id' value='{$id}'>
                                    <button type='submit'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                }
                else{
                    echo "<tr><td colspan='8'>No games found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <?php } ?>
        
        <?php if(!isset($_GET['ajax'])){ ?>
                </div>

                <p><a href="game_form.php">+ Add a new game</a></p>
            </main>

            <script src="games.js"></script>
        </body>
        </html>
        <?php } ?>
<?php
$stmt->close();
$conn->close();
?>