<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';
include '../includes/header.php';

$result = $conn->query("
    SELECT user_id, first_name, last_name, email, role
    FROM users
    ORDER BY user_id DESC
");
?>

<h2 class="mb-4">User Management</h2>

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php while($user = $result->fetch_assoc()): ?>

        <tr>

            <td><?= $user['user_id'] ?></td>

            <td>
                <?= htmlspecialchars($user['first_name']) ?>
                <?= htmlspecialchars($user['last_name']) ?>
            </td>

            <td><?= htmlspecialchars($user['email']) ?></td>

            <td><?= htmlspecialchars($user['role']) ?></td>

            <td>

                <a
                    href="edit-user.php?id=<?= $user['user_id'] ?>"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a
                    href="delete-user.php?id=<?= $user['user_id'] ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this user?')">
                    Delete
                </a>

            </td>

        </tr>

    <?php endwhile; ?>

    </tbody>

</table>

<?php include '../includes/footer.php'; ?>