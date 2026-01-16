<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quizzes</title>
    <link rel="stylesheet" href="underdev.css">
</head>
<body>

<nav>
    <div class="nav-left">
        <a href="public.php" class="active">Home</a>
        <a href="about.php">About</a>
        <a href="quiz.php">Quizzes</a>
    </div>

    <div class="nav-right">
        <?php if ($isLoggedIn): ?>
            <a href="dashboard.php" class="button">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.html">Sign In</a>
            <a href="register.html" class="button">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>


<main class="content">
    <h1>This page is currently under development</h1>
</main>

</body>
</html>
