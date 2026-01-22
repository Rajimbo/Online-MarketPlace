<?php
include "config.php";
if(session_status() == PHP_SESSION_NONE){ session_start(); }

if(!isset($_SESSION['seller_id'])){
    header("Location: login_seller.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

// Fetch categories
$categories = mysqli_query($con,"SELECT * FROM categories");

// Handle form submission
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($con,$_POST['name']);
    $desc = mysqli_real_escape_string($con,$_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $category = intval($_POST['category']);
    $seller_name = mysqli_real_escape_string($con,$_POST['seller_name']);
    $location = mysqli_real_escape_string($con,$_POST['location']);

    // Image upload
    $target_dir = "uploads/";
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . uniqid() . "." . $imageFileType;

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
        $sql = "INSERT INTO products 
            (seller_id, category_id, name, description, price, quantity, status, image)
            VALUES ($seller_id, $category, '$name','$desc',$price,$quantity,'PENDING','$target_file')";

        if(mysqli_query($con,$sql)){
            // Redirect seller directly to marketplace after submit
            header("Location: marketplace.php?added=1");
            exit;
        }else{
            $error = "Database error: ".mysqli_error($con);
        }
    }else{
        $error = "Image upload failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Seller</title>
    <style>
        body{font-family:sans-serif; background:#f4f6f8; margin:0; padding:20px;}
        h2{color:#27ae60;}
        form{background:white; padding:20px; border-radius:10px; max-width:500px; margin:auto; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        input, select, textarea{width:100%; padding:8px; margin:5px 0 15px 0; border:1px solid #ccc; border-radius:5px;}
        button{background:#27ae60; color:white; padding:10px 15px; border:none; border-radius:6px; cursor:pointer;}
        button:hover{background:#1e8449;}
        .error{color:red; margin-bottom:10px;}
        a.back-btn{display:inline-block; margin-bottom:10px; text-decoration:none; color:#27ae60; font-weight:bold;}
        a.back-btn:hover{text-decoration:underline;}
    </style>
</head>
<body>

<a href="seller_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

<h2>Add Product</h2>

<?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>

<form method="post" enctype="multipart/form-data">
    Seller Name: <input type="text" name="seller_name" value="<?= htmlspecialchars($_SESSION['seller_name']); ?>" readonly required>
    Location: <input type="text" name="location" required>
    Name: <input type="text" name="name" required>
    Description: <textarea name="description" required></textarea>
    Price: <input type="number" step="0.01" name="price" required>
    Quantity: <input type="number" name="quantity" value="1" required>
    Category:
    <select name="category" required>
        <?php while($cat=mysqli_fetch_assoc($categories)){ ?>
            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
        <?php } ?>
    </select>
    Image: <input type="file" name="image" required>
    <button type="submit" name="submit">Submit Product</button>
</form>

</body>
</html>
