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
    $full_name = trim($_POST['full_name']);
    $new_username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (!empty($full_name) && !empty($new_username) && !empty($email) && !empty($password) && !empty($role)) {
        // Email format validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";
        } else {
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
                $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $full_name, $new_username, $email, $hashed_password, $role);
                if ($stmt->execute()) {
                    $message = "User added successfully!";
                } else {
                    $message = "Error adding user: " . $stmt->error;
                }
            }
            $stmt->close();
        }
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
            <div class="add-user-card">
                <h2>Add New User</h2>
                <div class="add-user-fields">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" name="full_name" id="full_name" required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" name="email" id="email" required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select name="role" id="role" required>
                            <option value="">Select</option>
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="form-group form-group-btn">
                        <button type="submit" name="add_user" class="submit-btn">Add User</button>
                    </div>
                </div>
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