<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Dashboard</h2>
        <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>!</p>
        <p class="subtitle">This page is protected by a PHP session.</p>
        <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
</body>
</html>