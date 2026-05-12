<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

if(!isset($_GET['id'])){
    header("Location: display.php");
}

$id = $_GET['id'];


// FETCH CUSTOMER + BOOKING + PAYMENT
$sql = "
SELECT
    customers.*,
    bookings.booking_id,
    bookings.package_id,
    bookings.booking_date,
    payments.payment_id,
    payments.amount,
    payments.payment_date

FROM customers

LEFT JOIN bookings
ON customers.customer_id = bookings.customer_id

LEFT JOIN payments
ON bookings.booking_id = payments.booking_id

WHERE customers.customer_id = ?
";

$stmt = $conn->prepare($sql);

$stmt->execute([$id]);

$data = $stmt->fetch();


// FETCH PACKAGES
$packages = $conn->query("
SELECT * FROM packages
")->fetchAll();

$message = "";

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $religion = $_POST['religion'];
    $email = $_POST['email'];

    $package_id = $_POST['package_id'];

    $booking_date = $_POST['booking_date'];

    $payment_amount = $_POST['payment_amount'];

    $payment_date = $_POST['payment_date'];

    try{

        $conn->beginTransaction();

        // UPDATE CUSTOMER
        $sqlCustomer = "
        UPDATE customers

        SET
            name=?,
            gender=?,
            age=?,
            religion=?,
            email=?

        WHERE customer_id=?
        ";

        $stmtCustomer = $conn->prepare($sqlCustomer);

        $stmtCustomer->execute([
            $name,
            $gender,
            $age,
            $religion,
            $email,
            $id
        ]);

        // UPDATE BOOKING
        $sqlBooking = "
        UPDATE bookings

        SET
            package_id=?,
            booking_date=?

        WHERE booking_id=?
        ";

        $stmtBooking = $conn->prepare($sqlBooking);

        $stmtBooking->execute([
            $package_id,
            $booking_date,
            $data['booking_id']
        ]);

        // UPDATE PAYMENT
        $sqlPayment = "
        UPDATE payments

        SET
            amount=?,
            payment_date=?

        WHERE payment_id=?
        ";

        $stmtPayment = $conn->prepare($sqlPayment);

        $stmtPayment->execute([
            $payment_amount,
            $payment_date,
            $data['payment_id']
        ]);

        // ACTIVITY LOG
        $log = $conn->prepare("
        INSERT INTO activity_logs(username, action)
        VALUES(?,?)
        ");

        $action = "
        Updated booking for customer ID: $id
        ";

        $log->execute([
            $_SESSION['username'],
            $action
        ]);

        $conn->commit();

        header("Location: display.php");

    } catch(Exception $e){

        $conn->rollBack();

        $message = "
        <div class='alert-danger'>
            Error: ".$e->getMessage()."
        </div>
        ";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Update Booking</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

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
            Logs
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

<div class="container">

<div class="card form-container">

<h1 class="page-title">
    Update Booking
</h1>

<?= $message ?>

<form method="POST">

    <div class="form-group">

        <label>Customer Name</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="<?= $data['name'] ?>"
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

            <option
                value="Male"
                <?= $data['gender']=="Male" ? "selected" : "" ?>
            >
                Male
            </option>

            <option
                value="Female"
                <?= $data['gender']=="Female" ? "selected" : "" ?>
            >
                Female
            </option>

            <option
                value="Other"
                <?= $data['gender']=="Other" ? "selected" : "" ?>
            >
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
            value="<?= $data['age'] ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Religion</label>

        <input
            type="text"
            name="religion"
            class="form-control"
            value="<?= $data['religion'] ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Email</label>

        <input
            type="email"
            name="email"
            class="form-control"
            value="<?= $data['email'] ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Package</label>

        <select
            name="package_id"
            class="form-control"
            required
        >

            <?php foreach($packages as $package): ?>

            <option
                value="<?= $package['package_id'] ?>"
                <?= $data['package_id']==$package['package_id'] ? "selected" : "" ?>
            >

                <?= $package['package_name'] ?>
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
            value="<?= $data['booking_date'] ?>"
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
            value="<?= $data['amount'] ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Payment Date</label>

        <input
            type="date"
            name="payment_date"
            class="form-control"
            value="<?= $data['payment_date'] ?>"
            required
        >

    </div>

    <button
        type="submit"
        name="update"
        class="btn btn-warning"
    >
        Update Booking
    </button>

</form>

<br>

<a href="display.php" class="btn btn-dark">
    Back to Records
</a>

</div>

</div>

</body>
</html>