<?php

require __DIR__."/config.php";

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';

    // the user can type either their username or their email
    $stmt = $conn->prepare("SELECT id, username, password_hash, is_verified, verify_token FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $identity, $identity);
    $stmt->execute();
    $stmt->bind_result($id, $username, $hash, $verified, $token);

    if($stmt->fetch() && password_verify($password, $hash)){
        $stmt->close();

        //account must be verified before a session starts
        if($verified != 1){
            $errors[] = "Please verify your email before logging in. <a href='verify.php?token={$token}'>Verify my account</a>";
        }
        else{
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;

            header("Location:games.php");
            exit;
        }
    }
    else{
        $errors[] = "Could not authenticate user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>Login</h1>

        <?php
        if(isset($_GET['registered'])){
            echo "<p style='color:lightgreen;'>Account created, please log in.</p>";
        }

        foreach($errors as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        ?>

        <form class="form-box" method="post" action="login.php">
            <label for="identity">Username or Email</label>
            <input type="text" id="identity" name="identity" placeholder="Your username or email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Your password" required>

            <button type="submit">Log In</button>
        </form>

        <p>Don't have an account? <a href="register.php">Sign up now!</a></p>
    </main>

</body>
</html>