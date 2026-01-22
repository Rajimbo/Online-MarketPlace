<?php
include "config.php";
if(session_status() == PHP_SESSION_NONE){ session_start(); }

// Check if seller is logged in
if(!isset($_SESSION['seller_id'])){
    header("Location: login_seller.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];
$seller_name = $_SESSION['seller_name'];

// Handle Delete
if(isset($_GET['delete'])){
    $del_id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM products WHERE id=$del_id AND seller_id=$seller_id");
    header("Location: seller_dashboard.php");
    exit;
}

// Fetch seller products
$sql = "SELECT * FROM products WHERE seller_id=$seller_id ORDER BY created_at DESC";
$products = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard - Agriconnect</title>
    <style>
        body{font-family:sans-serif; background:#f4f6f8; margin:0;}
        header{background:#27ae60; color:white; padding:20px; display:flex; justify-content:space-between; align-items:center;}
        header h1{margin:0; font-size:20px;}
        header a{background:white; color:#27ae60; padding:8px 12px; border-radius:6px; text-decoration:none; font-weight:bold;}
        header a:hover{background:#ecf0f1;}
        .container{max-width:1200px; margin:20px auto;}
        table{width:100%; border-collapse:collapse; background:white; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
        th,td{padding:10px; border:1px solid #ddd; text-align:left;}
        th{background:#27ae60; color:white;}
        .btn-edit, .btn-delete{padding:5px 10px; border:none; border-radius:6px; color:white; cursor:pointer; text-decoration:none;}
        .btn-edit{background:#2980b9;}
        .btn-edit:hover{background:#1f6391;}
        .btn-delete{background:#c0392b;}
        .btn-delete:hover{background:#922b21;}
        img.product-img{width:80px; height:60px; object-fit:cover; border-radius:5px;}
    </style>
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($seller_name); ?></h1>
    <a href="marketplace.php">⬅ Back to Marketplace</a>
</header>

<div class="container">
    <h2>Your Products</h2>
    <a href="add_product.php" class="btn-edit" style="margin-bottom:10px; display:inline-block;">➕ Add New Product</a>
    <table>
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($products)){ ?>
        <tr>
            <td>
                <?php if(!empty($row['image'])){ ?>
                    <img src="<?= htmlspecialchars($row['image']); ?>" class="product-img" alt="<?= htmlspecialchars($row['name']); ?>">
                <?php }else{ ?>
                    <img src="placeholder.png" class="product-img" alt="No Image">
                <?php } ?>
            </td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['description']); ?></td>
            <td>Tsh <?= number_format($row['price']); ?></td>
            <td><?= $row['quantity']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="edit_product.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                <a href="seller_dashboard.php?delete=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        <?php if(mysqli_num_rows($products) == 0){ ?>
            <tr><td colspan="7" style="text-align:center;">No products added yet.</td></tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
