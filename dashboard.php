<?php

require_once "config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$customers = $conn->query("SELECT COUNT(*) total FROM customers")->fetch_assoc()["total"];
$jobs = $conn->query("SELECT COUNT(*) total FROM print_jobs")->fetch_assoc()["total"];
$payments = $conn->query("SELECT SUM(payment_amount) total FROM payments")->fetch_assoc()["total"];
$users = $conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">Dashboard</a>
        <a href="customers/index.php">Customers</a>
        <a href="jobs/index.php">Jobs</a>
        <a href="payments/index.php">Payments</a>
        <?php if ($_SESSION["role"] == "admin"): ?>
            <a href="users/index.php">Users</a>
        <?php endif; ?>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>

    <div class="container">
        <div class="card">
            <h1>PrintSaver.ph-lligan Branch</h1>
            <p>Welcome <strong><?= $_SESSION["username"] ?></strong></p>
            <p>Role: <strong><?= $_SESSION["role"] ?></strong></p>
        </div>

        <div class="grid">
            <div class="stat"><h3>Customers</h3><h1><?= $customers ?></h1></div>
            <div class="stat"><h3>Jobs</h3><h1><?= $jobs ?></h1></div>
            <div class="stat"><h3>Revenue</h3><h1>₱<?= $payments ?></h1></div>
            <div class="stat"><h3>Users</h3><h1><?= $users ?></h1></div>
        </div>
    </div>
</body>
</html>
