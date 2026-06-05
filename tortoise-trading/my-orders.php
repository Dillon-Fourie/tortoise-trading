<?php

session_start();
include 'includes/db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
SELECT
    orders.*,
    products.title
FROM orders
JOIN products
ON orders.product_id = products.product_id
WHERE buyer_id = ?
ORDER BY order_date DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$orders = $stmt->get_result();
?>

<h2>My Orders</h2>

<table class="table table-bordered">

<tr>
    <th>Product</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php while($order = $orders->fetch_assoc()): ?>

<tr>

    <td><?= htmlspecialchars($order['title']) ?></td>

    <td><?= $order['order_status'] ?></td>

    <td><?= $order['order_date'] ?></td>

</tr>

<?php endwhile; ?>

</table>

<?php include 'includes/footer.php'; ?>