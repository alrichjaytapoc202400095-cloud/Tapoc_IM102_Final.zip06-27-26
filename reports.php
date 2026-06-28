<?php

require_once "config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT print_jobs.id, customers.customer_name, print_jobs.amount, print_jobs.status, users.username FROM print_jobs JOIN customers ON customers.id = print_jobs.customer_id JOIN users ON users.id = print_jobs.added_by ORDER BY print_jobs.id DESC";
$data = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Report</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Print Report</h2>
            <table>
                <tr>
                    <th>Job</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Staff</th>
                </tr>
                <?php while ($r = $data->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r["id"] ?></td>
                        <td><?= $r["customer_name"] ?></td>
                        <td>₱<?= $r["amount"] ?></td>
                        <td><?= $r["status"] ?></td>
                        <td><?= $r["username"] ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
