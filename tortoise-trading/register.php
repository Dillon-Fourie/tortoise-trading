<?php

session_start();

include 'includes/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $stmt = $conn->prepare(
        "INSERT INTO users
        (first_name,last_name,email,password)
        VALUES (?,?,?,?)"
    );

    $stmt->bind_param(
        "ssss",
        $first_name,
        $last_name,
        $email,
        $password
    );

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed.";
    }
}

include 'includes/header.php';
?>

<h2>Register</h2>

<?php if($message): ?>
    <div class="alert alert-info">
        <?= $message ?>
    </div>
<?php endif; ?>

<form method="POST">

    <input
        type="text"
        name="first_name"
        class="form-control mb-2"
        placeholder="First Name"
        required
    >

    <input
        type="text"
        name="last_name"
        class="form-control mb-2"
        placeholder="Last Name"
        required
    >

    <input
        type="email"
        name="email"
        class="form-control mb-2"
        placeholder="Email"
        required
    >

    <input
        type="password"
        name="password"
        class="form-control mb-2"
        placeholder="Password"
        required
    >

    <button class="btn btn-success">
        Register
    </button>

</form>

<?php include 'includes/footer.php'; ?>