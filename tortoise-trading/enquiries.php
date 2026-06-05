<?php

include 'includes/auth.php';
include 'includes/db.php';

$product_id = $_POST['product_id'];
$message = $_POST['message'];

$stmt = $conn->prepare(
    "INSERT INTO enquiries
    (product_id,sender_id,message)
    VALUES(?,?,?)"
);

$stmt->bind_param(
    "iis",
    $product_id,
    $_SESSION['user_id'],
    $message
);

$stmt->execute();

header("Location: product.php?id=$product_id");
exit();
?>