<?php

require_once "../config/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if (!isAdmin()) {
    echo "<h2>ACCESS DENIED</h2><p>Only Admin allowed.</p>";
    exit();
}

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}
