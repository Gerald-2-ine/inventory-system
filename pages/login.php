<?php
// Start session at the top before any HTML
session_start();

// Include your database connection
include_once "../includes/db.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $hashedPassword = $user['password'];

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Invalid username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Login</title>
    <link rel="stylesheet" href="../css/styles.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="logo-container">
            <img src="../assets/images/logo.png" alt="App Logo" width="50" height="50">
        </div>
    </header>

    <!-- Success message after signup -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div id="flash-message" style="
            background: #28a745;
            color: #fff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        ">
            <?= htmlspecialchars($_SESSION['success_message']); ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <!-- Logout & Error Messages -->
    <?php if (isset($_GET['message'])): ?>
        <div id="flash-message" style="
            background: #d2b48c;
            color: #001f3f;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        ">
            <?= htmlspecialchars($_GET['message']) ?>
        </div>
    <?php elseif (isset($error)): ?>
        <div id="flash-message" style="
            background: #dc3545;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        ">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <main>
        <form action="login.php" method="POST">
            <h2>Login to Inventory System</h2>

            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>

            <label for="password">Password:</label><br>
            <div style="position: relative; display: inline-block; width: 100%;">
                <input type="password" id="password" name="password" required style="width: 100%; padding-right: 35px;">
                <i id="togglePassword" class="fa-solid fa-eye" style="
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #001f3f;
    "></i>
            </div>
            <br><br>


            <button type="submit" name="login">Login</button>

            <p class="switch-link">
                Don’t have an account? <a href="signup.php">Sign up here</a>
            </p>
        </form>
    </main>

    <script>
        // Auto-hide flash messages after 3 seconds
        window.addEventListener("DOMContentLoaded", () => {
            const msg = document.getElementById("flash-message");
            if (msg) {
                setTimeout(() => {
                    msg.style.transition = "opacity 0.5s ease";
                    msg.style.opacity = "0";
                    setTimeout(() => msg.remove(), 500);
                }, 3000);
            }
        });

        // Password toggle
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");

    togglePassword.addEventListener("click", () => {
        const type = passwordField.type === "password" ? "text" : "password";
        passwordField.type = type;

        // toggle icon between eye and eye-slash
        if (type === "password") {
            togglePassword.classList.remove("fa-eye-slash");
            togglePassword.classList.add("fa-eye");
        } else {
            togglePassword.classList.remove("fa-eye");
            togglePassword.classList.add("fa-eye-slash");
        }
    });

    </script>
</body>

</html>