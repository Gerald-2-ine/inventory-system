<!-- delete_product.php placeholder -->
 <?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];

    // 1️⃣ Get the item details before deleting (so we can log them)
    $item_stmt = $conn->prepare("SELECT item_name, quantity FROM items WHERE id = ?");
    $item_stmt->bind_param("i", $item_id);
    $item_stmt->execute();
    $result = $item_stmt->get_result();

    if ($result->num_rows > 0) {
        $item = $result->fetch_assoc();
        $item_name = $item['item_name'];
        $quantity = $item['quantity'];

        // 2️⃣ Delete the item from the items table
        $delete_stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
        $delete_stmt->bind_param("i", $item_id);

        if ($delete_stmt->execute()) {
            // 3️⃣ Log the deletion in inventory_log
            $action_type = "deleted";
            $performed_by = $_SESSION['username'];

            $log_stmt = $conn->prepare(
                "INSERT INTO inventory_log (item_name, action_type, quantity, performed_by, performed_at) 
                 VALUES (?, ?, ?, ?, NOW())"
            );
            $log_stmt->bind_param("ssis", $item_name, $action_type, $quantity, $performed_by);
            $log_stmt->execute();

            header("Location: view-items.php?deleted=1");
            exit();
        }
    }
}
?>
