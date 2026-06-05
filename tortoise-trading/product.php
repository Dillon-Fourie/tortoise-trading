<?php

session_start();

include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    die("Product not found.");
}

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT products.*, users.first_name, users.email
     FROM products
     LEFT JOIN users
     ON products.user_id = users.user_id
     WHERE product_id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found.");
}
?>

<div class="row">

    <div class="col-md-6">

        <?php if(!empty($product['image'])): ?>

            <img
                src="uploads/<?= htmlspecialchars($product['image']) ?>"
                class="img-fluid rounded shadow-sm"
                alt="<?= htmlspecialchars($product['title']) ?>"
            >

        <?php else: ?>

            <img
                src="https://via.placeholder.com/600x400?text=No+Image"
                class="img-fluid rounded shadow-sm"
                alt="No Image Available"
            >

        <?php endif; ?>

    </div>

    <div class="col-md-6">

        <h2>
            <?= htmlspecialchars($product['title']) ?>
        </h2>

        <h3 class="text-success mb-3">
            R<?= number_format($product['price'], 2) ?>
        </h3>

        <p class="text-muted">
            Seller:
            <?= htmlspecialchars($product['first_name']) ?>
        </p>

        <div class="card p-3 shadow-sm mb-4">

            <h5>Description</h5>

            <p>
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>

        </div>

        <?php if(
            isset($_SESSION['user_id']) &&
            $_SESSION['user_id'] != $product['user_id']
        ): ?>

            <div class="card p-4 shadow-sm mb-4">

                <h5 class="mb-3">
                    Purchase Item
                </h5>

                <form action="place-order.php" method="POST">

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= $product['product_id'] ?>"
                    >

                    <button class="btn btn-success">
                        Place Order
                    </button>

                </form>

            </div>

            <div class="card p-4 shadow-sm">

                <h5 class="mb-3">
                    Contact Seller
                </h5>

                <form method="POST" action="enquiries.php">

                    <input
                        type="hidden"
                        name="product_id"
                        value="<?= $product['product_id'] ?>"
                    >

                    <textarea
                        name="message"
                        class="form-control mb-3"
                        rows="5"
                        placeholder="Type your enquiry here..."
                        required
                    ></textarea>

                    <button class="btn btn-primary">
                        Send Enquiry
                    </button>

                </form>

            </div>

        <?php elseif(isset($_SESSION['user_id'])): ?>

            <div class="alert alert-info">

                This is your own product listing.

            </div>

        <?php else: ?>

            <div class="alert alert-warning">

                Please
                <a href="login.php">login</a>
                to place an order or contact the seller.

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>