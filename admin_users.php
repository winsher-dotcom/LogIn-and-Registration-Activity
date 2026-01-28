<?php
require 'db_connect.php';
// Add 'role' column to your users table if not present:
// ALTER TABLE users ADD COLUMN role VARCHAR(10) DEFAULT 'user';

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
    $userId = intval($_POST['user_id']);
    $role = ($_POST['role'] === 'admin') ? 'admin' : 'user';
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $role, $userId);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT user_id, last_name, first_name, middle_name, birthdate, gender, phone, email, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - User List</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>User List (Admin)</h2>
        <table border="1" cellpadding="8" style="margin:auto;">
            <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Birthdate</th>
                <th>Gender</th>
                <th>Phone (+63)</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($user['user_id']) ?></td>
                    <td><?= htmlspecialchars($user['last_name'] . ', ' . $user['first_name'] . ' ' . $user['middle_name']) ?></td>
                    <td><?= htmlspecialchars($user['birthdate']) ?></td>
                    <td><?= htmlspecialchars($user['gender']) ?></td>
                    <td>+63<?= htmlspecialchars($user['phone']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <select name="role">
                                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <?php $conn->close(); ?>
        <p style="text-align:center;"><a href="index.php">Log out</a></p>
    </div>
</body>
</html>
