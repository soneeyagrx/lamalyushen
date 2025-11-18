<?php
require_once "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Check passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $email, $hashed_password);
            if ($stmt->execute()) {
                $success = "Registration successful! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BoltRide | Register</title>
<style>
body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
form { background: #fff; padding: 20px; border-radius: 10px; width: 300px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
.input-field { margin-bottom: 15px; }
.input-field label { display: block; margin-bottom: 5px; }
.input-field input { width: 100%; padding: 8px; }
.register-btn { width: 100%; padding: 10px; background: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
.error { color: red; margin-bottom: 15px; }
.success { color: green; margin-bottom: 15px; }
</style>
</head>
<body>
<form action="" method="POST">
<h2>Register</h2>
<?php 
if($error != "") echo "<div class='error'>$error</div>";
if($success != "") echo "<div class='success'>$success</div>";
?>
<div class="input-field">
<label>Full Name</label>
<input type="text" name="fullname" placeholder="Enter your full name" required>
</div>
<div class="input-field">
<label>Email</label>
<input type="email" name="email" placeholder="Enter your email" required>
</div>
<div class="input-field">
<label>Password</label>
<input type="password" name="password" placeholder="Enter your password" required>
</div>
<div class="input-field">
<label>Confirm Password</label>
<input type="password" name="confirm_password" placeholder="Confirm your password" required>
</div>
<button class="register-btn">Register</button>
<p style="margin-top:10px;">Already have an account? <a href="login.php">Login here</a>.</p>
</form>
</body>
</html>
