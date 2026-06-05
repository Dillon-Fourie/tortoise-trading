<?php

session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$product_id = intval($_POST['product_id']);

$buyer_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT user_id
    FROM products
    WHERE product_id = ?
");

$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

$seller_id = $product['user_id'];

$stmt = $conn->prepare("
    INSERT INTO orders
    (
        product_id,
        buyer_id,
        seller_id
    )
    VALUES
    (?, ?, ?)
");

$stmt->bind_param(
    "iii",
    $product_id,
    $buyer_id,
    $seller_id
);

$stmt->execute();

header("Location: my-orders.php");
exit();