<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$users = json_decode(file_get_contents('users.json'), true);

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (isset($users[$username]) && password_verify($password, $users[$username])) {
    $_SESSION['username'] = $username;
    header("Location: index.php");
    exit;
} else {
    header("Location: login.html?error=1");
    exit;
}
