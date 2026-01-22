<?php
include "config.php";

// Start session only if not already started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$error = "";

// Check if form submitted
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    // Check seller account
    $sql = "SELECT * FROM users WHERE email='$email' AND role='seller' LIMIT 1";
    $res = mysqli_query($con, $sql);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        // Verify password
        if(password_verify($password, $row['password'])){
            // Save session
            $_SESSION['seller_id'] = $row['id'];
            $_SESSION['seller_name'] = $row['name'];
            
            // Redirect to seller dashboard
            header("Location: seller_dashboard.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No seller account found with this email!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login as Seller - Agriconnect</title>
    <style>
        body{font-family:sans-serif; background:#f4f6f8; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
        .login-box{background:#fff; padding:30px; border-radius:10px; box-shadow:0 5px 20px rgba(0,0,0,0.1); width:320px;}
        h2{text-align:center; margin-bottom:20px; color:#27ae60;}
        input[type="email"], input[type="password"]{width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc;}
        button{width:100%; padding:10px; background:#27ae60; color:white; border:none; border-radius:6px; cursor:pointer; font-weight:bold;}
        button:hover{background:#219150;}
        .error{color:red; font-size:14px; text-align:center;}
        .back-link{display:block; text-align:center; margin-top:10px; text-decoration:none; color:#27ae60;}
        .back-link:hover{color:#1f8a4d;}
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login as Seller</h2>
    <?php if($error != ""){ echo "<p class='error'>$error</p>"; } ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <a class="back-link" href="marketplace.php">⬅ Back to Marketplace</a>
</div>

</body>
</html>
