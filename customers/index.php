<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$search = $_GET["search"] ?? "";
$sql = "SELECT * FROM customers WHERE customer_name LIKE '%" . $conn->real_escape_string($search) . "%' ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="add.php">Add Customer</a>
    </div>
    <div class="container">
        <div class="card">
            <form method="GET">
                <input name="search" placeholder="Search customer" value="<?= htmlspecialchars($search) ?>">
                <button>Search</button>
            </form>
        </div>
        <div class="card">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["customer_name"] ?></td>
                    <td><?= $row["contact"] ?></td>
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
