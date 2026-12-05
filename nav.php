<!-- centeralized navigation bar -->
<nav class="main-nav">
    <ul>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="games.php">My Games</a></li>
            <li><a href="game_form.html">Add Game</a></li>
            <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>