<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php?error=AccessDenied");
    exit();
}

require_once '../includes/db.php';

$message = "";

// Handle Add User
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_user'])) {
    $new_username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (!empty($new_username) && !empty($password) && !empty($role)) {
        // Check for duplicate username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $new_username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $new_username, $hashed_password, $role);
            if ($stmt->execute()) {
                $message = "User added successfully!";
            } else {
                $message = "Error adding user.";
            }
        }
        $stmt->close();
    } else {
        $message = "All fields are required.";
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    // Prevent admin from deleting themselves
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->bind_result($del_username);
    $stmt->fetch();
    $stmt->close();
    if ($del_username === $_SESSION['username']) {
        $message = "You cannot delete your own account!";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $message = "User deleted successfully!";
        } else {
            $message = "Error deleting user.";
        }
        $stmt->close();
    }
}

// Fetch Users
$result = $conn->query("SELECT id, username, role FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/manage-users.css">
</head>

<body>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    <div class="container">
        <h1>User Management</h1>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" class="add-user-form">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Add</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" name="username" required></td>
                            <td><input type="password" name="password" required></td>
                            <td>
                                <select name="role" required>
                                    <option value="">Select</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </td>
                            <td><button type="submit" name="add_user" class="submit-btn">Add</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>

        <h2>All Users</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['username']); ?></td>
                            <td><?= htmlspecialchars($row['role']); ?></td>
                            <td>
                                <?php if ($row['username'] !== $_SESSION['username']): ?>
                                    <a href="manage-users.php?delete=<?= $row['id']; ?>"
                                        onclick="return confirm('Delete this user?');" class="remove-row">Delete</a>
                                <?php else: ?>
                                    <span style="color:gray;">Cannot delete self</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>