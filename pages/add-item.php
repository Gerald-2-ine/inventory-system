<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['items'])) {
// echo 'here';
    $items = $_POST['items'];
    $username = $_SESSION['username'];
    $successCount = 0;
    $errorCount = 0;

    foreach ($items as $item) {
        // Ensure array keys exist
        $item_name = isset($item['item_name']) ? trim($item['item_name']) : '';
        $category = isset($item['category']) ? trim($item['category']) : '';
        $quantity = isset($item['quantity']) ? (int)$item['quantity'] : -1;

        if (!empty($item_name) && !empty($category) && $quantity >= 0) {
            // Insert into items table
            $stmt = $conn->prepare("INSERT INTO items (item_name, category, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $item_name, $category, $quantity);

            if ($stmt->execute()) {
                // Log action
                $action_type = 'added';
                $log_stmt = $conn->prepare("INSERT INTO inventory_log (item_name, action_type, quantity, performed_by) VALUES (?, ?, ?, ?)");
                $log_stmt->bind_param("ssis", $item_name, $action_type, $quantity, $username);
                $log_stmt->execute();

                $successCount++;
            } else {
                $errorCount++;
            }
        } else {
            $errorCount++;
        }
    }

    header("Location: dashboard.php?success={$successCount}&errors={$errorCount}");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Multiple Items</title>
    <link rel="stylesheet" href="../css/add-items.css">
    <script>
        function addRow() {
            const tableBody = document.getElementById("itemsTableBody");
            const row = document.createElement("tr");
            row.innerHTML = `
                <td><input type="text" name="items[${tableBody.rows.length}][item_name]" required></td>
                <td><input type="text" name="items[${tableBody.rows.length}][category]" required></td>
                <td><input type="number" name="items[${tableBody.rows.length}][quantity]" min="0" required></td>
                <td><button type="button" class="remove-row" onclick="removeRow(this)">Remove</button></td>
            `;
            tableBody.appendChild(row);
        }

        function removeRow(button) {
            button.closest("tr").remove();
        }
    </script>
</head>
<body>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    <h1>Add Multiple Items</h1>

    <form method="POST">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="itemsTableBody">
                    <tr>
                        <td><input type="text" name="items[0][item_name]" required></td>
                        <td><input type="text" name="items[0][category]" required></td>
                        <td><input type="number" name="items[0][quantity]" min="0" required></td>
                        <td><button type="button" class="remove-row" onclick="removeRow(this)">Remove</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" id="addRowBtn" onclick="addRow()">+ Add Row</button>
        <button type="submit" class="submit-btn">Save Items</button>
    </form>
</body>
</html>
