<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
$bgColor = $theme === 'dark' ? '#000' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">

<h2>Welcome to Dashboard</h2>

<nav>
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>
