<?php
include "config.php";
$message = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)){
        $message = "<p class='error'>All fields are required!</p>";
    } elseif($password != $confirm_password){
        $message = "<p class='error'>Passwords do not match!</p>";
    } else {
        // check if email already exists
        $check = mysqli_query($con,"SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $message = "<p class='error'>Email already registered!</p>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // role_id = 1 for manager, status = APPROVED
            $sql = "INSERT INTO users (name,email,phone,password,role_id,status) 
                    VALUES ('$name','$email','$phone','$hashed_password',1,'APPROVED')";
            if(mysqli_query($con,$sql)){
                $message = "<p class='success'>Manager registered successfully. <a href='login.php'>Login here</a></p>";
            } else {
                $message = "<p class='error'>Error: ".mysqli_error($con)."</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Manager - Agriconnect</title>
    <style>
        body{
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg,#74ebd5,#ACB6E5);
            display:flex; justify-content:center; align-items:center;
            min-height:100vh;
        }
        .card{
            background:#fff; padding:40px; border-radius:12px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2); width:100%; max-width:400px; text-align:center;
        }
        h1{margin-bottom:20px; color:#2c3e50;}
        input{width:100%; padding:12px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc;}
        input:focus{border-color:#27ae60; outline:none; box-shadow:0 0 5px rgba(39,174,96,0.5);}
        button{width:100%; padding:12px; border:none; border-radius:8px; background:#27ae60; color:#fff; font-size:16px; cursor:pointer;}
        button:hover{background:#2ecc71; transform:translateY(-2px);}
        .success{background:#d4edda; color:#155724; padding:12px; border-radius:8px; margin-bottom:15px;}
        .error{background:#f8d7da; color:#721c24; padding:12px; border-radius:8px; margin-bottom:15px;}
        a{color:#2980b9; text-decoration:none;}
        a:hover{text-decoration:underline;}
        .login-link{display:block; margin-top:15px;}
    </style>
</head>
<body>
    <div class="card">
        <h1>Register Manager</h1>
        <?php echo $message; ?>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <a class="login-link" href="login.php">Already have an account? Login here</a>
    </div>
</body>
</html>
