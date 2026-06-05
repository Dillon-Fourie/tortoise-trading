<?php

session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Access denied");
}

include '../includes/db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $role = $_POST['role'];

    $stmt = $conn->prepare(
        "UPDATE users SET role=? WHERE user_id=?"
    );

    $stmt->bind_param("si", $role, $id);
    $stmt->execute();

    header("Location: users.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE user_id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

include '../includes/header.php';
?>

<h2>Edit User</h2>

<form method="POST">

    <select name="role" class="form-control mb-3">

        <option value="buyer"
            <?= $user['role']=="buyer" ? "selected" : "" ?>>
            Buyer
        </option>

        <option value="seller"
            <?= $user['role']=="seller" ? "selected" : "" ?>>
            Seller
        </option>

        <option value="admin"
            <?= $user['role']=="admin" ? "selected" : "" ?>>
            Admin
        </option>

    </select>

    <button class="btn btn-success">
        Update User
    </button>

</form>

<?php include '../includes/footer.php'; ?>