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
$conn->query("DELETE FROM print_jobs WHERE id = $id");
header("Location: index.php");
exit();
