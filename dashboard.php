<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: public.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="public.css">
</head>
<body>

<nav>
    <div class="nav-left">
        <a href="public.php" class="active">Home</a>
        <a href="about.php">About</a>
        <a href="quiz.php">Quizzes</a>
    </div>

    <div class="nav-right">
        <a href="logout.php">Logout</a>
    </div>
</nav>


<main class="content">
    <h1>Dashboard</h1> 
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p> 
</main>

</body>
</html>