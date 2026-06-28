<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM print_jobs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$row = $result->fetch_assoc();

if (isset($_POST["update"])) {
    $status = $_POST["status"];
    $stmt = $conn->prepare("UPDATE print_jobs SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Job Status</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Update Status</h2>
            <form method="POST">
                <select name="status" required>
                    <option value="Pending" <?= $row["status"] == "Pending" ? 'selected' : '' ?>>Pending</option>
                    <option value="Printing" <?= $row["status"] == "Printing" ? 'selected' : '' ?>>Printing</option>
                    <option value="Completed" <?= $row["status"] == "Completed" ? 'selected' : '' ?>>Completed</option>
                </select>
                <button name="update">Update</button>
            </form>
        </div>
    </div>
</body>
</html>
