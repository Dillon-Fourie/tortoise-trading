<?php

session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if($_SESSION['role'] != 'admin') {
    die("Access denied");
}

include 'admin-protect.php';
include '../includes/db.php';
include '../includes/header.php';

$userCount = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc();

$productCount = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
)->fetch_assoc();
?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

<div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
        <h4>Total Users</h4>
        <h1><?= $userCount['total'] ?></h1>
    </div>
</div>

<div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
        <h4>Total Products</h4>
        <h1><?= $productCount['total'] ?></h1>
    </div>
</div>

<div class="mb-4">

    <a href="users.php" class="btn btn-primary me-2">
        Manage Users
    </a>

    <a href="products.php" class="btn btn-success me-2">
        Manage Products
    </a>

    <a href="orders.php" class="btn btn-warning">
        Manage Orders
    </a>

</div>

</div>

<?php include '../includes/footer.php'; ?>