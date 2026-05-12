<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$message = "";

// FETCH PACKAGES
$packages = $conn->query("
SELECT
    packages.*,
    destinations.location

FROM packages

JOIN destinations
ON packages.destination_id = destinations.destination_id
")->fetchAll();

if(isset($_POST['submit'])){

    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $religion = trim($_POST['religion']);
    $email = trim($_POST['email']);

    $package_id = $_POST['package_id'];

    $booking_date = $_POST['booking_date'];

    $payment_amount = $_POST['payment_amount'];

    $payment_date = $_POST['payment_date'];

    try{

        $conn->beginTransaction();

        // INSERT CUSTOMER
        $sqlCustomer = "
        INSERT INTO customers
        (
            name,
            gender,
            age,
            religion,
            email
        )
        VALUES(?,?,?,?,?)
        ";

        $stmtCustomer = $conn->prepare($sqlCustomer);

        $stmtCustomer->execute([
            $name,
            $gender,
            $age,
            $religion,
            $email
        ]);

        $customer_id = $conn->lastInsertId();

        // INSERT BOOKING
        $sqlBooking = "
        INSERT INTO bookings
        (
            customer_id,
            package_id,
            booking_date
        )
        VALUES(?,?,?)
        ";

        $stmtBooking = $conn->prepare($sqlBooking);

        $stmtBooking->execute([
            $customer_id,
            $package_id,
            $booking_date
        ]);

        $booking_id = $conn->lastInsertId();

        // INSERT PAYMENT
        $sqlPayment = "
        INSERT INTO payments
        (
            booking_id,
            amount,
            payment_date
        )
        VALUES(?,?,?)
        ";

        $stmtPayment = $conn->prepare($sqlPayment);

        $stmtPayment->execute([
            $booking_id,
            $payment_amount,
            $payment_date
        ]);

        // ACTIVITY LOG
        $log = $conn->prepare("
        INSERT INTO activity_logs(username, action)
        VALUES(?,?)
        ");

        $action = "
        Added a new booking for customer: $name
        ";

        $log->execute([
            $_SESSION['username'],
            $action
        ]);

        $conn->commit();

        $message = "
        <div class='alert-success'>
            Booking successfully added!
        </div>
        ";

    } catch(Exception $e){

        $conn->rollBack();

        $message = "
        <div class='alert-danger'>
            ".$e->getMessage()."
        </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Booking Management</title>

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

        <a href="activity_logs.php">
            Activity Logs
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

            Tourism Booking Management

        </h1>

        <p>

            Create professional tourism
            bookings and manage customer
            information efficiently.

        </p>

    </div>

    <?= $message ?>

    <!-- FORM CARD -->

    <div class="card form-container">

    <form method="POST">

    <div class="booking-layout">

        <!-- CUSTOMER SECTION -->

        <div class="booking-section">

            <h3>

                Customer Information

            </h3>

            <div class="form-group">

                <label>Customer Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Gender</label>

                <select
                    name="gender"
                    class="form-control"
                    required
                >

                    <option value="">
                        Select Gender
                    </option>

                    <option value="Male">
                        Male
                    </option>

                    <option value="Female">
                        Female
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Age</label>

                <input
                    type="number"
                    name="age"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Religion</label>

                <input
                    type="text"
                    name="religion"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                >

            </div>

        </div>

        <!-- BOOKING SECTION -->

        <div class="booking-section">

            <h3>

                Booking Details

            </h3>

            <div class="form-group">

                <label>Select Tour Package</label>

                <select
                    name="package_id"
                    class="form-control"
                    required
                >

                    <option value="">
                        Choose Package
                    </option>

                    <?php foreach($packages as $package): ?>

                    <option
                        value="<?= $package['package_id'] ?>"
                    >

                        <?= $package['package_name'] ?>
                        -
                        <?= $package['location'] ?>
                        -
                        ₱<?= number_format($package['price'],2) ?>

                    </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Booking Date</label>

                <input
                    type="date"
                    name="booking_date"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Payment Amount</label>

                <input
                    type="number"
                    step="0.01"
                    name="payment_amount"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Payment Date</label>

                <input
                    type="date"
                    name="payment_date"
                    class="form-control"
                    required
                >

            </div>

            <div class="info-card">

                <strong>System Reminder:</strong>

                Please verify all booking
                information before saving.

            </div>

        </div>

    </div>

    <br>

    <button
        type="submit"
        name="submit"
        class="btn btn-success"
        style="
            width:100%;
            padding:15px;
            font-size:16px;
        "
    >

        Save Booking

    </button>

    </form>

    <br>

    <a href="display.php" class="btn btn-dark">

        Back to Records

    </a>

    </div>

</div>

<div class="footer">

    Tourism Management System
    | Final Examination Project

</div>

</body>
</html>