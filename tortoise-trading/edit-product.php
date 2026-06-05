<?php

include 'includes/auth.php';
include 'includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM products WHERE product_id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if ($product['user_id'] != $_SESSION['user_id']) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $update = $conn->prepare(
        "UPDATE products
         SET title=?, description=?, price=?
         WHERE product_id=?"
    );

    $update->bind_param(
        "ssdi",
        $title,
        $description,
        $price,
        $id
    );

    $update->execute();

    $message = "Product updated successfully.";
}

include 'includes/header.php';
?>

<h2>Edit Product</h2>

<?php if($message): ?>
<div class="alert alert-success">
    <?= $message ?>
</div>
<?php endif; ?>

<form method="POST" class="card p-4 shadow-sm">

    <input type="text"
           name="title"
           class="form-control mb-3"
           value="<?= htmlspecialchars($product['title']) ?>"
           required>

    <textarea name="description"
              class="form-control mb-3"
              rows="5"
              required><?= htmlspecialchars($product['description']) ?></textarea>

    <input type="number"
           step="0.01"
           name="price"
           class="form-control mb-3"
           value="<?= $product['price'] ?>"
           required>

    <button class="btn btn-success">
        Update Product
    </button>

</form>

<?php include 'includes/footer.php'; ?>