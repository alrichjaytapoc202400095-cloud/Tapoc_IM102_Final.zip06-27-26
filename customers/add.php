<?php
require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST["save"])) {
    $name = $_POST["name"];
    $contact = $_POST["contact"];
    $stmt = $conn->prepare("INSERT INTO customers (customer_name, contact) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $contact);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Add Customer</h2>
            <form method="POST">
                <input name="name" placeholder="Customer Name" required>
                <br><br>
                <input name="contact" placeholder="Contact">
                <br><br>
                <button name="save">Save</button>
            </form>
        </div>
    </div>
</body>
</html>
