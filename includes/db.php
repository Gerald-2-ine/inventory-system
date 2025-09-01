<!-- includes/db.php placeholder -->
 <?php
$host = "localhost";
$user = "root";
$password = "";
$database = "inventory_db"; // change this if your DB name is different

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
