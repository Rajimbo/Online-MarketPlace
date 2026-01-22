<?php
include "config.php";

// Start session if not already started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Handle form submission
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($con,$_POST['name']);
    $email = mysqli_real_escape_string($con,$_POST['email']);
    $phone = mysqli_real_escape_string($con,$_POST['phone']);
    $location = mysqli_real_escape_string($con,$_POST['location']);
    $password = mysqli_real_escape_string($con,$_POST['password']);

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into DB
    $sql = "INSERT INTO users (name,email,phone,location,password,role,status)
            VALUES ('$name','$email','$phone','$location','$hashedPassword','seller','ACTIVE')";

    if(mysqli_query($con,$sql)){
        echo "<script>alert('Seller registered successfully'); window.location='login_seller.php';</script>";
        exit;
    }else{
        echo "<script>alert('Error: ".mysqli_error($con)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register as Seller - Agriconnect</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f8;
            margin:0;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .form-container{
            background:white;
            padding:30px 40px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            width:360px;
            position:relative;
        }

        .form-container h2{
            text-align:center;
            margin-bottom:20px;
            color:#27ae60;
        }

        .form-container label{
            display:block;
            margin:10px 0 5px;
        }

        .form-container input[type=text],
        .form-container input[type=email],
        .form-container input[type=tel],
        .form-container input[type=password]{
            width:100%;
            padding:8px 10px;
            border-radius:6px;
            border:1px solid #ccc;
            margin-bottom:10px;
        }

        .form-container button{
            width:100%;
            padding:10px;
            background:#27ae60;
            border:none;
            color:white;
            font-weight:bold;
            border-radius:6px;
            cursor:pointer;
            transition:0.3s;
        }

        .form-container button:hover{
            background:#219150;
        }

        .login-link{
            text-align:center;
            margin-top:15px;
        }

        .login-link a{
            color:#27ae60;
            text-decoration:none;
            font-weight:bold;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

        /* Back button */
        .back-btn{
            position:absolute;
            top:10px;
            left:10px;
            background:#2980b9;
            color:white;
            padding:6px 10px;
            border-radius:6px;
            text-decoration:none;
            font-size:13px;
            transition:0.3s;
        }
        .back-btn:hover{
            background:#1f6391;
        }
    </style>
</head>
<body>

<div class="form-container">
    <a href="marketplace.php" class="back-btn">⬅ Back to Dashboard</a>

    <h2>Register as Seller</h2>
    <form method="post">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="phone">Phone / WhatsApp</label>
        <input type="text" name="phone" id="phone" required>

        <label for="location">Location</label>
        <input type="text" name="location" id="location" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <button type="submit" name="submit">Register</button>
    </form>

    <div class="login-link">
        Already registered? <a href="login_seller.php">Login as Seller</a>
    </div>
</div>

</body>
</html>
