<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$customers = $conn->query("SELECT * FROM customers");

if (isset($_POST["save"])) {
    $c = $_POST["customer"];
    $p = $_POST["pages"];
    $copy = $_POST["copies"];
    $type = $_POST["type"];
    $amount = $_POST["amount"];
    $status = $_POST["status"];
    $user = $_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT INTO print_jobs (customer_id, pages, copies, service_type, amount, status, added_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisdsi", $c, $p, $copy, $type, $amount, $status, $user);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Print Job</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Add Print Job</h2>
            <form method="POST">
                <label>Customer</label>
                <select name="customer" required>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c["id"] ?>"><?= $c["customer_name"] ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="number" name="pages" placeholder="Pages" required>
                <input type="number" name="copies" placeholder="Copies" required>
                <input name="type" placeholder="Service" required>
                <input type="number" step="0.01" name="amount" placeholder="Amount" required>
                <select name="status" required>
                    <option value="Pending">Pending</option>
                    <option value="Printing">Printing</option>
                    <option value="Completed">Completed</option>
                </select>
                <button name="save">Save</button>
            </form>
        </div>
    </div>
</body>
</html>
