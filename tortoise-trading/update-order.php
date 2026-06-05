<?php

session_start();

if($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

include '../includes/db.php';

$id = intval($_GET['id']);
$status = $_GET['status'];

$stmt = $conn->prepare("
UPDATE orders
SET order_status = ?
WHERE order_id = ?
");

$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: orders.php");
exit();