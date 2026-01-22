<?php
include "config.php";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($con,$_POST['email']);
    $password = mysqli_real_escape_string($con,$_POST['password']);

    // Manager role_id assumed 1
    $query = "SELECT * FROM users WHERE email='$email' AND role_id=1";
    $res = mysqli_query($con,$query);

    if(mysqli_num_rows($res)==1){
        $user = mysqli_fetch_assoc($res);
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'manager';
            header("Location: manager_dashboard.php"); // ensure this file exists in same folder
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No manager found with this email!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Login - Agriconnect</title>
    <style>
        body{font-family:sans-serif; background:#f4f6f8; display:flex; justify-content:center; align-items:center; height:100vh;}
        .login-box{background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 20px rgba(0,0,0,0.1);}
        input{width:100%; padding:10px; margin:10px 0; border-radius:8px; border:1px solid #ccc;}
        button{width:100%; padding:10px; background:#27ae60; color:#fff; font-weight:bold; border:none; border-radius:8px; cursor:pointer;}
        button:hover{background:#2ecc71;}
        .error{color:red; margin-bottom:10px;}
        a{display:block; text-align:center; margin-top:10px; color:#27ae60;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>Manager Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <a href="marketplace.php">Back to Marketplace</a>
</div>
</body>
</html>
