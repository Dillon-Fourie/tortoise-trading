<?php

session_start();
include 'includes/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // CLEAN INPUTS (important fix for your issue)
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Get user
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Validate user + password
    if ($user && password_verify($password, $user['password'])) {

        // SESSION DATA
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['first_name'];

        // ROLE-BASED REDIRECT (RBAC)
        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
            exit();
        }

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid email or password.";
    }
}

include 'includes/header.php';
?>

<!-- LOGIN UI -->

<h2 class="mb-4">Login</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" class="card p-4 shadow-sm">

    <input
        type="email"
        name="email"
        class="form-control mb-3"
        placeholder="Email Address"
        required
    >

    <input
        type="password"
        name="password"
        class="form-control mb-3"
        placeholder="Password"
        required
    >

    <button class="btn btn-success w-100">
        Login
    </button>

</form>

<?php include 'includes/footer.php'; ?>