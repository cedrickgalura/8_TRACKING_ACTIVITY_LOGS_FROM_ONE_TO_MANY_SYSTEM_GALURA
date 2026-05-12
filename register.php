<?php
include 'dbconfig.php';

$message = "";

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$username]);

    if($check->rowCount() > 0){

        $message = "❌ Username already exists.";

    } else {

        $sql = "INSERT INTO users(fullname, username, password)
                VALUES(?,?,?)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$fullname, $username, $password]);

        $message = "✅ Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

    <h2 class="login-title">
        Create Account
    </h2>

    <?php if($message != ""): ?>

        <div class="alert-danger">
            <?= $message ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Full Name</label>
            <input
                type="text"
                name="fullname"
                class="form-control"
                required
            >
        </div>

        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                required
            >
        </div>

        <button class="btn btn-success" name="register">
            Register
        </button>

    </form>

    <br>

    <a href="login.php">
        Already have an account?
    </a>

</div>

</body>
</html>