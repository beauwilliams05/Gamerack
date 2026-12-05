<?php

require __DIR__."/config.php";

$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if(!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)){
        $errors[] = "Username must be 3 to 30 characters (letters, numbers, and _ only)";
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Please provide a valid email address";
    }

    if(strlen($password) < 8){
        $errors[] = "Password must be at least 8 characters long";
    }

    if($confirm !== $password){
        $errors[] = "Passwords did not match";
    }

    if(!$errors){
        // makes sure the username/email doesn't already exist
        $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if($count > 0){
            $errors[] = "Username or email already exists";
        }

        if(!$errors){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt1 = $conn->prepare("INSERT INTO users(username, email, password_hash) VALUES(?, ?, ?)");
            $stmt1->bind_param("sss", $username, $email, $hash);
            $stmt1->execute();
            $stmt1->close();

            header("Location:login.php?registered=1");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>Create an Account</h1>

        <?php
        foreach($errors as $e){
            echo "<p style='color:red;'>$e</p>";
        }
        ?>

        <form class="form-box" method="post" action="register.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="password">Password (8+ characters)</label>
            <input type="password" id="password" name="password" placeholder="Choose a password" required>

            <label for="confirm">Confirm Password</label>
            <input type="password" id="confirm" name="confirm" placeholder="Type it again" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Log in</a></p>
    </main>

</body>
</html>