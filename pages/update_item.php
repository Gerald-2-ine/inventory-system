<!-- update_stock.php placeholder -->
 <?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $item_id = (int)$_POST['item_id'];
    $item_name = trim($_POST['item_name']);
    $category = trim($_POST['category']);
    $quantity = (int)$_POST['quantity'];

    if (!empty($item_name) && !empty($category) && $quantity >= 0) {

        // 1️⃣ Update the item in the items table
        $stmt = $conn->prepare("UPDATE items SET item_name=?, category=?, quantity=? WHERE id=?");
        $stmt->bind_param("ssii", $item_name, $category, $quantity, $item_id);

        if ($stmt->execute()) {
            
            // 2️⃣ Insert into inventory_log
            $action_type = "updated";
            $performed_by = $_SESSION['username'];
            $log_stmt = $conn->prepare(
                "INSERT INTO inventory_log (item_name, action_type, quantity, performed_by, performed_at) 
                 VALUES (?, ?, ?, ?, NOW())"
            );
            $log_stmt->bind_param("ssis", $item_name, $action_type, $quantity, $performed_by);
            $log_stmt->execute();

            header("Location: view-items.php?success=1");
            exit();
        } else {
            $error = "Error updating item. Please try again.";
        }
    } else {
        $error = "All fields are required and quantity must be 0 or more.";
    }
}
?>

<?php if (isset($error)): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

