<?php

require_once "config/config.php";

$error = "";

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password_hash"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            header("Location: dashboard.php");
            exit();
        }
    }

    $error = "Invalid Login";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #eee; padding: 50px; }
        .box { width: 350px; background: white; padding: 30px; margin: auto; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin-bottom: 12px; }
        button { width: 100%; padding: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login</h2>
        <p><?= $error ?></p>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>
        <br>
        <a href="register.php">Create Account</a>
    </div>
</body>
</html>
