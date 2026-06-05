<?php

session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

include '../includes/db.php';
include '../includes/header.php';

$result = $conn->query("
SELECT
    products.*,
    users.first_name
FROM products
LEFT JOIN users
ON products.user_id = users.user_id
ORDER BY product_id DESC
");
?>

<h2 class="mb-4">Product Management</h2>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Seller</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($product = $result->fetch_assoc()): ?>

<tr>

    <td><?= $product['product_id'] ?></td>

    <td><?= htmlspecialchars($product['title']) ?></td>

    <td><?= htmlspecialchars($product['first_name']) ?></td>

    <td>R<?= number_format($product['price'],2) ?></td>

    <td>

        <a
            href="../product.php?id=<?= $product['product_id'] ?>"
            class="btn btn-primary btn-sm">
            View
        </a>

        <a
            href="delete-product.php?id=<?= $product['product_id'] ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Delete product?')">
            Delete
        </a>

    </td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>