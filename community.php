<?php
require __DIR__."/config.php";

// only logged in users can see this page
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}

// read the filter and sort choices
$search = $_GET['search'] ?? "";
$genre = $_GET['genre'] ?? "";
$sort = $_GET['sort'] ?? "rating";

$searchLike = "%" . $search . "%";
$genreLike = "%" . $genre . "%";


if($sort === "players"){
    $orderBy = "players DESC, title ASC";
}
elseif($sort === "title"){
    $orderBy = "title ASC";
}
else{
    $orderBy = "avg_rating DESC, players DESC, title ASC";
}

// one row per game title, only counting public accounts
$stmt = $conn->prepare("SELECT games.title, MIN(games.genre) AS genre, COUNT(DISTINCT games.user_id) AS players, COUNT(NULLIF(games.rating, 0)) AS num_ratings, ROUND(AVG(NULLIF(games.rating, 0)), 1) AS avg_rating FROM games JOIN users ON games.user_id = users.id WHERE users.is_public = 1 AND games.title LIKE ? AND games.genre LIKE ? GROUP BY games.title ORDER BY " . $orderBy);
$stmt->bind_param("ss", $searchLike, $genreLike);
$stmt->execute();
$results = $stmt->get_result();
?>

<?php if(!isset($_GET['ajax'])){ ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>Community Games</h1>

        <!-- Filter bar -->
        <form class="filter-bar" method="get" action="community.php">
            <label for="search">Title</label>
            <input type="text" id="search" name="search" placeholder="Search titles" value="<?php echo htmlspecialchars($search); ?>">

            <label for="genre">Genre</label>
            <input type="text" id="genre" name="genre" placeholder="e.g. RPG" value="<?php echo htmlspecialchars($genre); ?>">

            <label for="sort">Sort by</label>
            <select id="sort" name="sort">
                <option value="rating" <?php echo ($sort === "rating") ? "selected" : ""; ?>>Highest rated</option>
                <option value="players" <?php echo ($sort === "players") ? "selected" : ""; ?>>Most players</option>
                <option value="title" <?php echo ($sort === "title") ? "selected" : ""; ?>>Title A-Z</option>
            </select>

            <button type="submit">Filter</button>
        </form>
        <button id="randomBtn">Pick a random game</button>
        <div id="randomOutput"></div>
                <div id="communityList">
        <?php } ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Genre</th>
                    <th>Players</th>
                    <th>Ratings</th>
                    <th>Average Rating</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($results->num_rows > 0){
                    while($row = $results->fetch_assoc()){
                        $gameTitle = htmlspecialchars($row['title']);
                        $gameGenre = htmlspecialchars($row['genre']);

                        
                        $avg = ($row['avg_rating'] !== null) ? $row['avg_rating'] . "/10" : "-";

                        echo "<tr>
                            <td>{$gameTitle}</td>
                            <td>{$gameGenre}</td>
                            <td>{$row['players']}</td>
                            <td>{$row['num_ratings']}</td>
                            <td>{$avg}</td>
                        </tr>";
                    }
                }
                else{
                    echo "<tr><td colspan='5'>No games found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
<?php if(!isset($_GET['ajax'])){ ?>
        </div>
    </main>

    <script src="community.js"></script>
</body>
</html>
<?php } ?>

<?php
$stmt->close();
$conn->close();
?>