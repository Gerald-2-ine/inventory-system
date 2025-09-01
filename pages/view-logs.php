<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

// Fetch all logs, newest first, now including remarks
$sql = "SELECT id, item_name, action_type, quantity, performed_by, performed_at, remarks
        FROM inventory_log 
        ORDER BY performed_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Inventory Logs</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="../css/view-logs.css">
</head>

<body>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    <h1>Inventory Activity Log</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Action</th>
                    <th>Quantity</th>
                    <th>Performed By</th>
                    <th>Timestamp</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                        <td data-label="Item Name"><?= htmlspecialchars($row['item_name']) ?></td>
                        <td data-label="Action"><?= htmlspecialchars($row['action_type']) ?></td>
                        <td data-label="Quantity"><?= htmlspecialchars($row['quantity']) ?></td>
                        <td data-label="Performed By"><?= htmlspecialchars($row['performed_by']) ?></td>
                        <td data-label="Timestamp"><?= htmlspecialchars($row['performed_at']) ?></td>
                        <td data-label="Remarks"><?= htmlspecialchars($row['remarks']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No log records found.</p>
    <?php endif; ?>

</body>

</html>