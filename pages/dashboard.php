<?php
session_start();
// echo '<pre>'; print_r($_SESSION); echo '</pre>'; // Debug line
// ...existing code...
require_once '../includes/db.php'; // Make sure this points to your database connection

// Get total number of items
$total_items = 0;
$low_stock = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM items");
if ($result && $row = $result->fetch_assoc()) {
  $total_items = $row['total'];
}

// Get number of low stock items (quantity < 5)
$result = $conn->query("SELECT COUNT(*) AS low_stock FROM items WHERE quantity < 5");
if ($result && $row = $result->fetch_assoc()) {
  $low_stock = $row['low_stock'];
}

// Get 5 most recent items
$recent_items = [];
$result = $conn->query("SELECT item_name, quantity, created_at FROM items ORDER BY created_at DESC LIMIT 5");
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $recent_items[] = $row;
  }
}

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Inventory</title>
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Mobile Navbar Toggle -->
  <div class="menu-toggle">
    <img src="../assets/images/logo.png" alt="Logo" width="40px" height="40px" />
    <h2>Inventory System</h2>
    <span class="menu-icon" onclick="openSidebar()">&#9776;</span>
  </div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="logo">
      <img src="../assets/images/logo.png" alt="Logo" />
      <span style="font-size: 1.2rem;">Inventory</span>
      <span class="close-icon" onclick="closeSidebar()">&#10006;</span>
    </div>
<?php
// ...existing code...
?>
<div class="nav">
  <a href="dashboard.php" class="active">Dashboard</a>
  <a href="add-item.php">Add Item</a>
  <a href="view-items.php">View Items</a>
  <a href="view-logs.php">View Logs</a>
  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="manage-users.php">Manage Users</a>
  <?php endif; ?>
  <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
</div>
<?php
// ...existing code...
?>
  </div>

  <!-- Main Content -->
  <div class="main" style="margin-top: 0;">
    <div class="topbar">
      <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
      <input type="text" placeholder="Search inventory..." />
    </div>

    <div class="card users">
      <h3>Total Items</h3>
      <p><?php echo $total_items; ?></p>
    </div>
    <div class="card warning">
      <h3>Low Stock</h3>
      <p><?php echo $low_stock; ?></p>
    </div>


    <div class="quick-add">
      <h2>Quick Add Item</h2>
      <form action="add-item.php" method="POST">
        <input type="text" name="item_name" placeholder="Item Name" required />
        <input type="text" name="category" placeholder="Category" required />
        <input type="number" name="quantity" placeholder="Quantity" required />
        <button type="submit" name="add">Add</button>
      </form>
    </div>

    <?php
    $recent_query = "SELECT item_name, quantity, created_at FROM items ORDER BY created_at DESC LIMIT 5";
    $recent_result = mysqli_query($conn, $recent_query);
    ?>

    <div class="recent-activity">
      <h2>Recent Activity</h2>
      <?php if (count($recent_items) > 0): ?>
        <ul>
          <?php foreach ($recent_items as $item): ?>
            <li>
              <strong><?php echo htmlspecialchars($item['item_name']); ?></strong> —
              <?php echo (int) $item['quantity']; ?> units added on
              <?php echo date("M d, Y h:i A", strtotime($item['created_at'])); ?>
            </li>
          <?php endforeach; ?>
        </ul>

        <!-- View All Items Button -->
        <a href="view-items.php" class="view-all-btn">View All Items</a>
        <a href="view-logs.php" class="view-logs-btn">View All Logs</a>

      <?php else: ?>
        <p>No recent activity.</p>
      <?php endif; ?>
    </div>
  </div>


  <!-- Sidebar Toggle Script -->
  <script>
    function openSidebar() {
      document.getElementById('sidebar').classList.add('active');
    }

    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('active');
    }
  </script>

</body>

</html>