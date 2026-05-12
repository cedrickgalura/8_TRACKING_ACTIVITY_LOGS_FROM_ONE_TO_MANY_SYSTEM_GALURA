<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

// FETCH LOGS
$sql = "
SELECT *
FROM activity_logs

WHERE
    username LIKE :search
    OR action LIKE :search

ORDER BY log_time DESC
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':search' => "%$search%"
]);

$logs = $stmt->fetchAll();

$totalLogs = count($logs);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Activity Logs</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">

        Tourism System

    </div>

    <div class="nav-links">

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="display.php">
            Records
        </a>

        <a href="booking.php">
            Add Booking
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

<!-- CONTAINER -->

<div class="container">

    <!-- HERO -->

    <div class="hero-banner">

        <h1>

            System Activity Logs

        </h1>

        <p>

            Monitor CREATE, READ,
            UPDATE, and DELETE
            operations performed
            by users.

        </p>

    </div>

    <!-- STATISTICS -->

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <h3>Total Logs</h3>

            <h1>

                <?= $totalLogs ?>

            </h1>

        </div>

        <div class="dashboard-card">

            <h3>Logged In User</h3>

            <h2>

                <?= $_SESSION['username'] ?>

            </h2>

        </div>

        <div class="dashboard-card">

            <h3>Monitoring Status</h3>

            <h2 style="color:green;">

                Active

            </h2>

        </div>

    </div>

    <br>

    <!-- LOG TABLE -->

    <div class="card">

        <div class="top-actions">

            <h2>

                User Activity Monitoring

            </h2>

            <form method="GET" class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Search username or action"
                    value="<?= $search ?>"
                >

                <button class="btn btn-primary">

                    Search

                </button>

            </form>

        </div>

        <br>

        <div class="table-container">

        <table class="table">

            <tr>

                <th>Log ID</th>

                <th>Username</th>

                <th>Activity</th>

                <th>Date</th>

                <th>Time</th>

            </tr>

            <?php if(count($logs) > 0): ?>

                <?php foreach($logs as $log): ?>

                <tr>

                    <td>

                        #<?= $log['log_id'] ?>

                    </td>

                    <td>

                        <strong>

                            <?= $log['username'] ?>

                        </strong>

                    </td>

                    <td>

                        <div
                            style="
                                text-align:left;
                                font-weight:500;
                            "
                        >

                            <?= $log['action'] ?>

                        </div>

                    </td>

                    <td>

                        <?= date(
                            "F d, Y",
                            strtotime($log['log_time'])
                        ) ?>

                    </td>

                    <td>

                        <?= date(
                            "h:i A",
                            strtotime($log['log_time'])
                        ) ?>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5">

                        No activity logs found.

                    </td>

                </tr>

            <?php endif; ?>

        </table>

        </div>

    </div>

</div>

<div class="footer">

    Tourism Management System
    | Activity Monitoring Module

</div>

</body>
</html>