<?php
require __DIR__."/config.php";

// only logged in users can see this page
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? "";

    // privacy setting
    if($action === "privacy"){
        $is_public = (($_POST['is_public'] ?? "") === "1") ? 1 : 0;

        $stmt = $conn->prepare("UPDATE users SET is_public=? WHERE id=?");
        $stmt->bind_param("ii", $is_public, $user_id);
        $stmt->execute();
        $stmt->close();

        header("Location:account.php?saved=privacy");
        exit;
    }

    // change username
    if($action === "username"){
        $newUsername = trim($_POST['new_username'] ?? '');

        if(!preg_match('/^[A-Za-z0-9_]{3,30}$/', $newUsername)){
            $errors[] = "Username must be 3 to 30 characters (letters, numbers, and _ only)";
        }

        if(!$errors){
            // id != ? skips your own row, so keeping your current name isn't flagged as taken
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username=? AND id != ?");
            $stmt->bind_param("si", $newUsername, $user_id);
            $stmt->execute();
            $stmt->bind_result($count);
            $stmt->fetch();
            $stmt->close();

            if($count > 0){
                $errors[] = "That username is already taken";
            }
        }

        if(!$errors){
            $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
            $stmt->bind_param("si", $newUsername, $user_id);
            $stmt->execute();
            $stmt->close();

            // update the session too, or the nav bar keeps showing the old name
            $_SESSION['username'] = $newUsername;

            header("Location:account.php?saved=username");
            exit;
        }
    }

    // change password
    if($action === "password"){
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();

        if(!password_verify($currentPassword, $hash)){
            $errors[] = "Current password is incorrect";
        }

        if(strlen($newPassword) < 8){
            $errors[] = "New password must be at least 8 characters long";
        }

        if($confirmPassword !== $newPassword){
            $errors[] = "New passwords did not match";
        }

        if(!$errors){
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET password_hash=? WHERE id=?");
            $stmt->bind_param("si", $newHash, $user_id);
            $stmt->execute();
            $stmt->close();

            header("Location:account.php?saved=password");
            exit;
        }
    }
}

$stmt = $conn->prepare("SELECT username, email, is_public FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>My Account</h1>

        <?php
        $saved = $_GET['saved'] ?? "";

        if($saved === "privacy"){
            echo "<p style='color:lightgreen;'>Privacy setting saved.</p>";
        }
        elseif($saved === "username"){
            echo "<p style='color:lightgreen;'>Username changed.</p>";
        }
        elseif($saved === "password"){
            echo "<p style='color:lightgreen;'>Password changed.</p>";
        }

        foreach($errors as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        ?>

        <p>Username: <?php echo htmlspecialchars($user['username']); ?></p>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

        <h2>Privacy</h2>
        <form class="form-box" method="post" action="account.php">
            <input type="hidden" name="action" value="privacy">

            <label for="is_public">Show my stats on the leaderboard?</label>
            <select id="is_public" name="is_public">
                <option value="1" <?php echo ($user['is_public']) ? "selected" : ""; ?>>Public</option>
                <option value="0" <?php echo ($user['is_public']) ? "" : "selected"; ?>>Private</option>
            </select>

            <button type="submit">Save Settings</button>
        </form>

        <h2>Change Username</h2>
        <form class="form-box" method="post" action="account.php">
            <input type="hidden" name="action" value="username">

            <label for="new_username">New username</label>
            <input type="text" id="new_username" name="new_username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

            <button type="submit">Change Username</button>
        </form>

        <h2>Change Password</h2>
        <form class="form-box" method="post" action="account.php">
            <input type="hidden" name="action" value="password">

            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" required>

            <label for="new_password">New password (8+ characters)</label>
            <input type="password" id="new_password" name="new_password" required>

            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit">Change Password</button>
        </form>
    </main>

</body>
</html>

<?php
$conn->close();
?>