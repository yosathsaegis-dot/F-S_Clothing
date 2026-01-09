<?php
include 'db.php'; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM user WHERE username='$user'");
    if(mysqli_num_rows($check) > 0) {
        $message = "<p style='color:red;'>Username already taken, bro!</p>";
    } else {
        $sql = "INSERT INTO user (username, email, password) VALUES ('$user', '$email', '$pass')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $message = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | F&S Clothing</title>
    <style>
        :root { --black: #000; --white: #fff; --btn-purple: #E6E1F9; }
        body { font-family: 'Helvetica', Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; margin: 0; }
        .auth-card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 380px; text-align: center; }
        .logo img { height: 50px; margin-bottom: 20px; }
        h2 { margin-bottom: 25px; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; outline: none; }
        .btn { width: 100%; padding: 14px; background: var(--black); color: white; border: none; font-weight: bold; cursor: pointer; border-radius: 4px; text-transform: uppercase; }
        p { margin-top: 20px; font-size: 14px; color: #666; }
        a { color: var(--black); font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="logo"><img src="Images/Langing/logo.png" alt="Logo"></div>
        <h2>Create Account</h2>
        <?php echo $message; ?>
        <form action="signup.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Register</button>
        </form>
        <p>Already a member? <a href="login.php">Sign In</a></p>
    </div>
</body>
</html>