<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "print_server_db";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

session_start();
