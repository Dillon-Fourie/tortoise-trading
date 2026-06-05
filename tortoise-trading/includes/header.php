<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tortoise Trading</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            Tortoise Trading
        </a>

        <div>
            <a href="index.php" class="btn btn-light btn-sm">
                Home
            </a>

            <a href="products.php" class="btn btn-light btn-sm">
                Products
            </a>

            <?php if(isset($_SESSION['user_id'])): ?>

                <a href="add-product.php" class="btn btn-warning btn-sm">
                    Add Product
                </a>

                <a href="my-orders.php" class="btn btn-info btn-sm">
                    My Orders
                </a>

                <a href="/tortoise-trading/logout.php" class="btn btn-danger btn-sm">
                    Logout
                </a>

            <?php else: ?>

                <a href="register.php" class="btn btn-warning btn-sm">
                    Register
                </a>

                <a href="login.php" class="btn btn-light btn-sm">
                    Login
                </a>

            <?php endif; ?>

        </div>

    </div>
</nav>

<div class="container mt-4">