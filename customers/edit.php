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

$id = $_GET["id"];
$data = $conn->query("SELECT * FROM customers WHERE id = $id")->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit();
}

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $contact = $_POST["contact"];
    $stmt = $conn->prepare("UPDATE customers SET customer_name = ?, contact = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $contact, $id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Edit Customer</h2>
            <form method="POST">
                <input name="name" value="<?= htmlspecialchars($data["customer_name"]) ?>">
                <br><br>
                <input name="contact" value="<?= htmlspecialchars($data["contact"]) ?>">
                <br><br>
                <button name="update">Update</button>
            </form>
        </div>
    </div>
</body>
</html>
