<?php
include "config.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Current tab
$page = isset($_GET['page']) ? $_GET['page'] : 'buyers';

// Buyers (Inquiries)
$buyers = mysqli_query($con,"
    SELECT i.*, 
           p.name AS product_name,
           u.name AS seller_name
    FROM inquiries i
    JOIN products p ON i.product_id = p.id
    JOIN users u ON p.seller_id = u.id
    ORDER BY i.id DESC
");

// Products
$products = mysqli_query($con,"
    SELECT p.*, u.name AS seller_name 
    FROM products p
    JOIN users u ON p.seller_id = u.id
");

// Sellers
$sellers = mysqli_query($con,"
    SELECT * FROM users WHERE role='seller'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manager Dashboard - Agriconnect</title>
<style>
body{margin:0;font-family:Arial;background:#f4f6f8;}
.wrapper{display:flex;height:100vh;}
.sidebar{
    width:230px;
    background:#2c3e50;
    color:white;
    padding:20px;
}
.sidebar h2{text-align:center;margin-bottom:20px;}
.sidebar a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    margin:6px 0;
    border-radius:5px;
}
.sidebar a:hover{background:#1abc9c;}

.content{
    flex:1;
    padding:20px;
    overflow:auto;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.back-btn{
    background:#2980b9;
    color:white;
    padding:10px 16px;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}
.back-btn:hover{background:#1f6391;}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    margin-bottom:20px;
}
th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:left;
    vertical-align:middle;
}
th{background:#27ae60;color:white;}
.action-btn{
    text-decoration:none;
    margin-right:5px;
    font-size:18px;
}
.action-btn:hover{opacity:0.7;}
img.product-img{width:80px; height:60px; object-fit:cover; border-radius:5px;}
</style>
</head>

<body>
<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>AGRICONNECT</h2>
    <a href="manager_dashboard.php?page=buyers">📦 Buyers / Inquiries</a>
    <a href="manager_dashboard.php?page=products">🛒 Products</a>
    <a href="manager_dashboard.php?page=sellers">👨‍🌾 Sellers</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOP BAR -->
    <div class="top-bar">
        <h2>Manager Dashboard</h2>
        <a href="marketplace.php" class="back-btn">⬅ Back to Marketplace</a>
    </div>

<?php if($page == 'buyers'){ ?>
<h3>Buyer Inquiries</h3>

<table>
<tr>
    <th>Buyer</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Location</th>
    <th>Product</th>
    <th>Seller</th>
    <th>Qty</th>
    <th>Message</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($buyers)){ ?>
<tr>
    <td><?= htmlspecialchars($row['buyer_name']); ?></td>
    <td><?= htmlspecialchars($row['buyer_phone']); ?></td>
    <td><?= htmlspecialchars($row['buyer_email']); ?></td>
    <td><?= htmlspecialchars($row['buyer_location']); ?></td>
    <td><?= htmlspecialchars($row['product_name']); ?></td>
    <td><?= htmlspecialchars($row['seller_name']); ?></td>
    <td><?= $row['quantity']; ?></td>
    <td><?= htmlspecialchars($row['message']); ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <?php if($row['status']=='PENDING'){ ?>
            <a class="action-btn" href="approve_inquiry.php?id=<?= $row['id']; ?>" title="Approve">✅</a>
            <a class="action-btn" href="reject_inquiry.php?id=<?= $row['id']; ?>" title="Reject">❌</a>
        <?php } else { echo "-"; } ?>
    </td>
</tr>
<?php } ?>
</table>

<?php } elseif($page == 'products'){ ?>
<h3>All Products</h3>

<table>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Seller</th>
    <th>Price (TZS)</th>
    <th>Quantity</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($products)){ ?>
<tr>
    <td>
        <?php if(!empty($row['image'])){ ?>
            <img class="product-img" src="<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['name']); ?>">
        <?php } else { ?>
            <img class="product-img" src="placeholder.png" alt="No Image">
        <?php } ?>
    </td>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['seller_name']); ?></td>
    <td><?= number_format($row['price'],2); ?></td>
    <td><?= $row['quantity']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a class="action-btn" href="edit_product.php?id=<?= $row['id']; ?>" title="Edit Product">✏️</a>
        <?php if($row['status']=='PENDING'){ ?>
            <a class="action-btn" href="approve_product.php?id=<?= $row['id']; ?>" title="Approve Product">✅</a>
        <?php } ?>
        <a class="action-btn" href="reject_product.php?id=<?= $row['id']; ?>" title="Reject Product">❌</a>
    </td>
</tr>
<?php } ?>
</table>

<?php } elseif($page == 'sellers'){ ?>
<h3>Registered Sellers</h3>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sellers)){ ?>
<tr>
    <td><?= htmlspecialchars($row['name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td><?= htmlspecialchars($row['phone']); ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>
</table>

<?php } ?>

</div>
</div>
</body>
</html>
