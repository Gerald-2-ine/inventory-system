<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch current item details before editing
    $stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    // Prepare remarks for log
    $changes = [];

    if ($item['item_name'] !== $item_name) {
        $changes[] = "Name changed from '{$item['item_name']}' to '{$item_name}'";
    }

    if ($item['category'] !== $category) {
        $changes[] = "Category changed from '{$item['category']}' to '{$category}'";
    }

    if ($item['quantity'] != $quantity) {
        $changes[] = "Quantity changed from {$item['quantity']} to {$quantity}";
    }

    $remarks = !empty($changes) ? implode("; ", $changes) : "No changes detected";

    // Update the item
    $stmt = $conn->prepare("UPDATE items SET item_name = ?, category = ?, quantity = ? WHERE id = ?");
    $stmt->bind_param("ssii", $item_name, $category, $quantity, $id);

    if ($stmt->execute()) {
        // Log the update
        $action_type = "updated";
        $performed_by = $_SESSION['username'];

        $log_stmt = $conn->prepare(
            "INSERT INTO inventory_log (item_name, action_type, quantity, performed_by, performed_at, remarks) 
             VALUES (?, ?, ?, ?, NOW(), ?)"
        );
        $log_stmt->bind_param("ssiss", $item_name, $action_type, $quantity, $performed_by, $remarks);
        $log_stmt->execute();

        header("Location: view-items.php?updated=1");
        exit();
    } else {
        echo "Error updating item.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="../css/dashboard.css"> <!-- Button styling -->
    <link rel="stylesheet" href="../css/edit-item.css">  <!-- Form styling -->
</head>
<body>

<div class="container">
    <h2>Edit Item</h2>
    <form method="POST">
        <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" value="<?php echo htmlspecialchars($item['category']); ?>" required>
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" required>
        </div>

        <div class="button-group">
            <button type="submit" class="btn">Update Item</button>
            <a href="view-items.php" class="btn btn-secondary">Back to View Items</a>
        </div>
    </form>
</div>

</body>
</html>
