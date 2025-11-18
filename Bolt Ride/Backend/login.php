<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Database connection
$servername = "localhost";
$username = "root"; // change if different
$password = "";     // change if your MySQL root has a password
$dbname = "boltride";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare statement to avoid SQL injection
    $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $fullname, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Login success
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $fullname;
            header("Location: index.php"); // redirect to homepage
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No user found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoltRide | Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        form { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        .input-field { margin-bottom: 15px; }
        .input-field label { display: block; margin-bottom: 5px; }
        .input-field input { width: 100%; padding: 8px; box-sizing: border-box; }
        .login-btn { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <form action="" method="POST">
        <h2>Login</h2>
        <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>
        <div class="input-field">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required />
        </div>

        <div class="input-field">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required />
        </div>

        <button class="login-btn">Login</button>
    </form>
</body>
</html>
