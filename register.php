<?php
session_start();

$usersFile = 'users.json';
$users = json_decode(file_get_contents($usersFile), true);

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($password !== $confirm || isset($users[$username])) {
    header("Location: register.html?error=1");
    exit;
}

$users[$username] = password_hash($password, PASSWORD_DEFAULT);
file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

header("Location: login.html?success=1");
exit;
