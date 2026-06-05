<?php

include 'includes/auth.php';
include 'includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "DELETE FROM products
     WHERE product_id=?
     AND user_id=?"
);

$stmt->bind_param(
    "ii",
    $id,
    $_SESSION['user_id']
);

$stmt->execute();

header("Location: products.php");
exit();
?>