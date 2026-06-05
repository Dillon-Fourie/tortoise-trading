<?php

include 'includes/auth.php';
include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $stmt = $conn->prepare(
        "INSERT INTO products
        (user_id,title,description,price)
        VALUES(?,?,?,?)"
    );

    $stmt->bind_param(
        "issd",
        $_SESSION['user_id'],
        $title,
        $description,
        $price
    );

    if ($stmt->execute()) {
        $message = "Product added successfully.";
    }
}

include 'includes/header.php';
?>

<h2 class="mb-4">Add Product</h2>

<?php if($message): ?>
    <div class="alert alert-success">
        <?= $message ?>
    </div>
<?php endif; ?>

<form method="POST" class="card p-4 shadow-sm">

    <input type="text"
           name="title"
           class="form-control mb-3"
           placeholder="Product Title"
           required>

    <textarea name="description"
              class="form-control mb-3"
              rows="5"
              placeholder="Product Description"
              required></textarea>

    <input type="number"
           step="0.01"
           name="price"
           class="form-control mb-3"
           placeholder="Price"
           required>

    <button class="btn btn-success">
        Add Product
    </button>

</form>

<?php include 'includes/footer.php'; ?>