<?php

session_start();

include 'includes/db.php';
include 'includes/header.php';

$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare(
        "SELECT products.*, users.first_name
         FROM products
         LEFT JOIN users
         ON products.user_id = users.user_id
         WHERE products.title LIKE ?
         ORDER BY created_at DESC"
    );

    $searchTerm = "%$search%";

    $stmt->bind_param("s", $searchTerm);

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT products.*, users.first_name
         FROM products
         LEFT JOIN users
         ON products.user_id = users.user_id
         ORDER BY created_at DESC"
    );
}
?>

<h2 class="mb-4">Marketplace Products</h2>

<form method="GET" class="mb-4 d-flex">

    <input
        type="text"
        name="search"
        class="form-control me-2"
        placeholder="Search products..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <button class="btn btn-success">
        Search
    </button>

</form>

<div class="row">

<?php if ($result->num_rows > 0): ?>

    <?php while($product = $result->fetch_assoc()): ?>

    <div class="col-md-4 mb-4">

        <div class="card h-100 shadow-sm">

            <?php if(!empty($product['image'])): ?>

                <img
                    src="uploads/<?= htmlspecialchars($product['image']) ?>"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;"
                >

            <?php else: ?>

                <img
                    src="https://via.placeholder.com/400x220?text=No+Image"
                    class="card-img-top"
                >

            <?php endif; ?>

            <div class="card-body d-flex flex-column">

                <h5 class="card-title">
                    <?= htmlspecialchars($product['title']) ?>
                </h5>

                <p class="text-muted small">
                    Seller:
                    <?= htmlspecialchars($product['first_name']) ?>
                </p>

                <h4 class="text-success">
                    R<?= number_format($product['price'], 2) ?>
                </h4>

                <p class="card-text">

                    <?= substr(
                        htmlspecialchars($product['description']),
                        0,
                        100
                    ) ?>...

                </p>

                <div class="mt-auto">

                    <a
                        href="product.php?id=<?= $product['product_id'] ?>"
                        class="btn btn-success btn-sm"
                    >
                        View Product
                    </a>

                    <?php if(
                        isset($_SESSION['user_id']) &&
                        $_SESSION['user_id'] == $product['user_id']
                    ): ?>

                        <a
                            href="edit-product.php?id=<?= $product['product_id'] ?>"
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <a
                            href="delete-product.php?id=<?= $product['product_id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirmDelete()"
                        >
                            Delete
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="alert alert-info">
        No products found.
    </div>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>