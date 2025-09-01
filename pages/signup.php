<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Inventory System</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

    <header>
        <div class="logo-container">
            <img src="../assets/images/logo.png" alt="App Logo" width="50" height="50">
        </div>
    </header>

    <main>
        <form action="signup.php" method="POST">
            <h2>Create an Account</h2>

            <!-- form fields... -->

            <label for="fullname">Full Name:</label><br>
            <input type="text" id="fullname" name="fullname" required><br><br>

            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required><br><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br><br>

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

            </div>
            <br><br>



            <button type="submit" name="signup">Sign Up</button>
            <p class="switch-link">
                Already have an account? <a href="../pages/login.php">Login here</a>
            </p>
        </form>

        <?php
        include_once "../includes/db.php";

        if (isset($_POST['signup'])) {
            $fullName = mysqli_real_escape_string($conn, $_POST['fullname']);
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = mysqli_real_escape_string($conn, $_POST['password']);

            // Check if username or email already exists
            $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
            $result = mysqli_query($conn, $check) or die("Query failed: " . mysqli_error($conn));


            if (mysqli_num_rows($result) > 0) {
                echo "<p style='color:red; text-align:center;'>Username or Email already exists!</p>";
            } else {
                // Hash the password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert into database
                $query = "INSERT INTO users (full_name, username, email, password, role) 
                  VALUES ('$fullName', '$username', '$email', '$hashedPassword', 'user')";

                if (mysqli_query($conn, $query)) {
                    // Redirect to login page with success message
                    header("Location: login.php?message=Signed up successfully! Please log in.");
                    exit();
                } else {
                    echo "<p style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</p>";
                }

            }
        }
        ?>

    </main>

   <script>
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