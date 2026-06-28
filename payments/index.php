<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT payments.*, customers.customer_name FROM payments JOIN print_jobs ON payments.job_id = print_jobs.id JOIN customers ON customers.id = print_jobs.customer_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payments</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Payments</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
                <?php while ($r = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $r["id"] ?></td>
                    <td><?= $r["customer_name"] ?></td>
                    <td>₱<?= $r["payment_amount"] ?></td>
                    <td><?= $r["payment_date"] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
