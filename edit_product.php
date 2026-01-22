<?php
include "config.php";
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Get product id
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($product_id == 0){
    die("Invalid product ID");
}

// Fetch product info
$product_res = mysqli_query($con,"SELECT * FROM products WHERE id=$product_id");
if(mysqli_num_rows($product_res) == 0){
    die("Product not found");
}
$product = mysqli_fetch_assoc($product_res);

// Handle form submission
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($con,$_POST['name']);
    $desc = mysqli_real_escape_string($con,$_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);

    // Image upload
    $target_file = $product['image']; // keep existing
    if(isset($_FILES['image']) && $_FILES['image']['tmp_name'] != ''){
        $target_dir = "uploads/";
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $target_file = $target_dir . uniqid() . "." . $imageFileType;
        if(!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            echo "<script>alert('Image upload failed, keeping previous image');</script>";
            $target_file = $product['image']; // fallback
        }
    }

    // Update product
    mysqli_query($con,"UPDATE products SET 
        name='$name',
        description='$desc',
        price=$price,
        quantity=$quantity,
        image='$target_file'
        WHERE id=$product_id
    ");

    echo "<script>alert('Product updated successfully'); window.location='manager_dashboard.php?page=products';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product - Manager</title>
<style>
body{font-family:Arial;background:#f4f6f8;margin:0;padding:20px;}
form{background:#fff;padding:20px;border-radius:12px;max-width:600px;margin:auto;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h2{text-align:center;}
label{display:block;margin-top:10px;font-weight:bold;}
input[type=text], input[type=number], textarea, select{width:100%;padding:10px;margin-top:5px;border-radius:6px;border:1px solid #ccc;}
button{margin-top:15px;padding:12px 20px;background:#27ae60;color:white;border:none;border-radius:6px;font-weight:bold;cursor:pointer;}
button:hover{background:#1e8449;}
img{max-width:150px;margin-top:10px;border-radius:6px;border:1px solid #ccc;}
.back-btn{display:inline-block;margin-bottom:20px;text-decoration:none;color:#2980b9;font-weight:bold;}
.back-btn:hover{color:#1f6391;}
</style>
</head>
<body>

<a href="manager_dashboard.php?page=products" class="back-btn">⬅ Back to Products</a>

<h2>Edit Product</h2>
<form method="post" enctype="multipart/form-data">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($product['description']); ?></textarea>

    <label>Price (TZS)</label>
    <input type="number" step="0.01" name="price" value="<?= $product['price']; ?>" required>

    <label>Quantity</label>
    <input type="number" name="quantity" value="<?= $product['quantity']; ?>" required>

    <label>Current Image</label><br>
    <?php if(!empty($product['image'])){ ?>
        <img src="<?= htmlspecialchars($product['image']); ?>" alt="Product Image">
    <?php } else { ?>
        <p>No image uploaded</p>
    <?php } ?>

    <label>Change Image</label>
    <input type="file" name="image">

    <button type="submit" name="update">Update Product</button>
</form>

</body>
</html>
