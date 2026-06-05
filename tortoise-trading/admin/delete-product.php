<?php

session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

include '../includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "DELETE FROM products WHERE product_id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: products.php");
exit();