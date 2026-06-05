<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "tortoise_trading";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $dbname
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>