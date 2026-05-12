<?php
include 'dbconfig.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    try{

        $conn->beginTransaction();

        // DELETE PAYMENTS
        $sql1 = "
        DELETE FROM payments
        WHERE booking_id IN
        (
            SELECT booking_id
            FROM bookings
            WHERE customer_id = ?
        )
        ";

        $stmt1 = $conn->prepare($sql1);

        $stmt1->execute([$id]);

        // DELETE BOOKINGS
        $sql2 = "
        DELETE FROM bookings
        WHERE customer_id = ?
        ";

        $stmt2 = $conn->prepare($sql2);

        $stmt2->execute([$id]);

        // DELETE CUSTOMER
        $sql3 = "
        DELETE FROM customers
        WHERE customer_id = ?
        ";

        $stmt3 = $conn->prepare($sql3);

        $stmt3->execute([$id]);

        // ACTIVITY LOG
        $log = $conn->prepare("
        INSERT INTO activity_logs(username, action)
        VALUES(?,?)
        ");

        $action = "Deleted customer ID: $id";

        $log->execute([
            $_SESSION['username'],
            $action
        ]);

        $conn->commit();

        header("Location: display.php");

    } catch(Exception $e){

        $conn->rollBack();

        echo "Error deleting: " . $e->getMessage();
    }
}
?>