<?php
session_start();

// Logout
if (($_GET["action"] ?? "") === "logout") {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Guard: if not login, redirect to login page
if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}