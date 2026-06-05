<?php

session_start();

if($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

include '../includes/db.php';
include '../includes/header.php';

$result = $conn->query("
SELECT
    orders.*,
    products.title
FROM orders
JOIN products
ON orders.product_id = products.product_id
ORDER BY order_date DESC
");
?>

<h2>Order Management</h2>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($order = $result->fetch_assoc()): ?>

<tr>

<td><?= $order['order_id'] ?></td>

<td><?= htmlspecialchars($order['title']) ?></td>

<td><?= $order['order_status'] ?></td>

<td>

<a
 href="update-order.php?id=<?= $order['order_id'] ?>&status=Approved"
 class="btn btn-success btn-sm">
 Approve
</a>

<a
 href="update-order.php?id=<?= $order['order_id'] ?>&status=Rejected"
 class="btn btn-danger btn-sm">
 Reject
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>