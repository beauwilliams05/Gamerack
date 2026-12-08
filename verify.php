<?php
require __DIR__."/config.php";

$message = "";

if(!isset($_GET['token'])){
    $message = "<p style='color:red;'>Incorrect verification link.</p>";
}
else{
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE verify_token=? LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->bind_result($id);

    if($stmt->fetch()){
        $stmt->close();

        $stmt2 = $conn->prepare("UPDATE users SET is_verified=1 WHERE id=? LIMIT 1");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();

        $message = "<p style='color:lightgreen;'>Email verification complete. Please <a href='login.php'>log in</a>.</p>";
    }
    else{
        $message = "<p style='color:red;'>Email verification failed. Expired or broken link.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameRack | Verify Email</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php require __DIR__."/nav.php"; ?>

    <main class="page">
        <h1>Email Verification</h1>
        <?php echo $message; ?>
    </main>

</body>
</html>