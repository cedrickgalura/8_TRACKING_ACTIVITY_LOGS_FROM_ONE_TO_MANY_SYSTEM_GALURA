<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Tourism System</div>

    <div class="nav-links">
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h1 class="page-title">
        Welcome, <?= $_SESSION['username']; ?>
    </h1>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Manage Records</h3>
            <p>View, edit, search and manage tourism records.</p>
            <br>
            <a href="display.php" class="btn btn-primary">
                Open Records
            </a>
        </div>

        <div class="dashboard-card">
            <h3>Add Booking</h3>
            <p>Create a new tourism booking for customers.</p>
            <br>
            <a href="insert.php" class="btn btn-success">
                Add Booking
            </a>
        </div>

        <div class="dashboard-card">
            <h3>Activity Logs</h3>
            <p>Track all CRUD activities performed by users.</p>
            <br>
            <a href="activity_logs.php" class="btn btn-warning">
                View Logs
            </a>
        </div>

        <div class="dashboard-card">
            <h3>Logout</h3>
            <p>Securely sign out from the tourism system.</p>
            <br>
            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>

</div>

<div class="footer">
    Tourism Management System Final Project
</div>

</body>
</html>