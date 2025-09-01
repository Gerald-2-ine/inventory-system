<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

// Fetch items from the database
$sql = "SELECT * FROM items ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Items - Inventory</title>
  <link rel="stylesheet" href="../css/view-items.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Back to Dashboard link -->
  <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

  <div class="topbar">
    <h1>Inventory Items</h1>

    <!-- Search box -->
    <input type="text" id="searchInput" placeholder="Search items..." onkeyup="filterTable()" />
  </div>
  <!-- Table -->
  <div class="table-container">
    <table id="itemsTable">
      <thead>
        <tr>
          <th>Item Name</th>
          <th>Category</th>
          <th>Quantity</th>
          <th>Date Added</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td data-label="Item Name"><?= htmlspecialchars($row['item_name']); ?></td>
              <td data-label="Category"><?= htmlspecialchars($row['category']); ?></td>
              <td data-label="Quantity"><?= htmlspecialchars($row['quantity']); ?></td>
              <td data-label="Date Added"><?= date("F j, Y, g:i a", strtotime($row['created_at'])); ?></td>
              <td data-label="Actions">
                <a href="edit-item.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
                <a href="delete-item.php?id=<?= $row['id']; ?>" class="btn btn-danger"
                  onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5">No items found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script>
    function filterTable() {
      const input = document.getElementById("searchInput").value.toLowerCase();
      const rows = document.querySelectorAll("#itemsTable tbody tr");

      rows.forEach(row => {
        const name = row.cells[0].textContent.toLowerCase();
        const category = row.cells[1].textContent.toLowerCase();
        row.style.display = name.includes(input) || category.includes(input) ? "" : "none";
      });
    }
  </script>

</body>

</html>