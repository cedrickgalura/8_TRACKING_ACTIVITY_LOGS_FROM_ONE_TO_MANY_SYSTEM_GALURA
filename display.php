<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$sql = "SELECT 
            customers.customer_id,
            customers.name,
            customers.gender,
            customers.age,
            customers.religion,
            customers.email,
            destinations.location,
            packages.package_name,
            packages.price,
            bookings.booking_date,
            payments.amount

        FROM bookings

        JOIN customers
        ON bookings.customer_id = customers.customer_id

        JOIN packages
        ON bookings.package_id = packages.package_id

        JOIN destinations
        ON packages.destination_id = destinations.destination_id

        LEFT JOIN payments
        ON bookings.booking_id = payments.booking_id

        WHERE
            customers.name LIKE :search
            OR destinations.location LIKE :search
            OR packages.package_name LIKE :search

        ORDER BY customers.customer_id DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':search' => "%$search%"
]);

$result = $stmt->fetchAll();


// ACTIVITY LOG FOR READ
$log = $conn->prepare("
INSERT INTO activity_logs(username, action)
VALUES(?,?)
");

$action = "Viewed tourism records";

$log->execute([
    $_SESSION['username'],
    $action
]);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Tourism Records</title>

    <style>

        body{
            font-family: Arial;
            margin: 30px;
            background: #f4f4f4;
        }

        h2{
            color: #333;
        }

        .top-buttons{
            margin-bottom: 20px;
        }

        .btn{
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            margin-right: 5px;
        }

        .btn-add{
            background: green;
        }

        .btn-dashboard{
            background: #007bff;
        }

        .btn-logs{
            background: orange;
        }

        .btn-logout{
            background: red;
        }

        .btn-edit{
            background: #ffc107;
            color: black;
            padding: 5px 10px;
        }

        .btn-delete{
            background: #dc3545;
            padding: 5px 10px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th{
            background: #333;
            color: white;
        }

        th, td{
            padding: 10px;
            text-align: center;
            border: 1px solid #ccc;
        }

        tr:nth-child(even){
            background: #f9f9f9;
        }

        .search-box{
            margin-bottom: 20px;
        }

        input[type=text]{
            padding: 10px;
            width: 300px;
        }

        button{
            padding: 10px;
        }

    </style>

</head>

<body>

<h2>Tourism Management Records</h2>

<p>
Welcome:
<strong><?= $_SESSION['username']; ?></strong>
</p>

<div class="top-buttons">

    <a href="insert.php" class="btn btn-add">
        ➕ Add Booking
    </a>

    <a href="dashboard.php" class="btn btn-dashboard">
        Dashboard
    </a>

    <a href="activity_logs.php" class="btn btn-logs">
        Activity Logs
    </a>

    <a href="logout.php" class="btn btn-logout">
        Logout
    </a>

</div>

<div class="search-box">

<form method="GET">

    <input
        type="text"
        name="search"
        placeholder="Search customer, destination, package"
        value="<?= $search ?>"
    >

    <button type="submit">
        Search
    </button>

</form>

</div>

<table>

<tr>

    <th>ID</th>
    <th>Name</th>
    <th>Gender</th>
    <th>Age</th>
    <th>Religion</th>
    <th>Email</th>
    <th>Destination</th>
    <th>Package</th>
    <th>Price</th>
    <th>Booking Date</th>
    <th>Payment</th>
    <th>Actions</th>

</tr>

<?php foreach($result as $row): ?>

<tr>

    <td><?= $row['customer_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['gender'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['religion'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['location'] ?></td>
    <td><?= $row['package_name'] ?></td>

    <td>
        ₱<?= number_format($row['price'],2) ?>
    </td>

    <td><?= $row['booking_date'] ?></td>

    <td>
        ₱<?= number_format($row['amount'],2) ?>
    </td>

    <td>

        <a
            href="update.php?id=<?= $row['customer_id'] ?>"
            class="btn btn-edit"
        >
            Edit
        </a>

        <a
            href="delete.php?id=<?= $row['customer_id'] ?>"
            class="btn btn-delete"
            onclick="return confirm('Delete this record?')"
        >
            Delete
        </a>

    </td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>