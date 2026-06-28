<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT print_jobs.*, customers.customer_name, users.username FROM print_jobs LEFT JOIN customers ON customers.id = print_jobs.customer_id LEFT JOIN users ON users.id = print_jobs.added_by ORDER BY print_jobs.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Print Jobs</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="add.php">Add Job</a>
        <a href="../payments/index.php">Payments</a>
    </div>
    <div class="container">
        <div class="card">
            <h2>Print Jobs</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Pages</th>
                    <th>Copies</th>
                    <th>Service</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Added By</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["customer_name"] ?></td>
                    <td><?= $row["pages"] ?></td>
                    <td><?= $row["copies"] ?></td>
                    <td><?= $row["service_type"] ?></td>
                    <td>₱<?= $row["amount"] ?></td>
                    <td><?= $row["status"] ?></td>
                    <td><?= $row["username"] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row["id"] ?>">Edit</a> |
                        <a onclick="return confirm('Delete?');" href="delete.php?id=<?= $row["id"] ?>">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
