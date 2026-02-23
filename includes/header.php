<?php
if(!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MentorConnect</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">MentorConnect</div>
    <div class="nav-right">
        <span>Role: <?php echo $_SESSION['role']; ?></span>
        <a href="../auth/logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container-dashboard">