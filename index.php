<?php
session_start();

if (isset($_SESSION['username'])) {
    // Logged in → private dashboard
    header("Location: dashboard.php");
    exit;
} else {
    // Not logged in → public page
    header("Location: public.php");
    exit;
}
