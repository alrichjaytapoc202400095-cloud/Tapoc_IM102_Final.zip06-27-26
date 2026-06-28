<?php

require_once "config/config.php";

$message = "";

if (isset($_POST["register"])) {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $hash, $role);

    if ($stmt->execute()) {
        $message = "Registration Success";
    } else {
        $message = "User Exists";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 50px; }
        .box { width: 350px; background: white; padding: 30px; margin: auto; border-radius: 10px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 12px; }
        button { padding: 10px; width: 100%; }
        a { text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Register</h2>
        <p><?= $message ?></p>
        <form method="POST">
            <input name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role">
                <option value="staff">staff</option>
                <option value="admin">admin</option>
            </select>
            <button name="register">Register</button>
        </form>
        <br>
        <a href="login.php">Already have account?</a>
    </div>
</body>
</html>
