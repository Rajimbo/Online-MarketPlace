<?php
include "config.php";

/* ---------------- FETCH CATEGORIES ---------------- */
$categories = mysqli_query($con, "SELECT * FROM categories");

/* ---------------- FETCH PRODUCTS ---------------- */
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

if($cat_id > 0){
    $products = mysqli_query($con,"
        SELECT * FROM products 
        WHERE status='APPROVED' AND category_id=$cat_id 
        ORDER BY id DESC
    ");
}else{
    $products = mysqli_query($con,"
        SELECT * FROM products 
        WHERE status='APPROVED'
        ORDER BY id DESC
    ");
}

/* ---------------- FETCH TOP PRODUCTS FOR MARQUEE ---------------- */
$topProducts = mysqli_query($con,"
    SELECT * FROM products 
    WHERE status='APPROVED'
    ORDER BY id DESC
    LIMIT 8
");
?>

<!DOCTYPE html>
<html>
<head>
<title>AgroConnect Tanzania</title>
<meta charset="UTF-8">

<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
}

/* HEADER */
.main-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 5%;
    background: white;
}

.logo {
    color: #A0522D;
    font-size: 26px;
    font-weight: bold;
}

.logo span { color: #2e7d32; }

.user-nav a {
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 13px;
    text-decoration: none;
    margin-left: 8px;
}

.btn-primary { background: #ff6a00; color: white; }
.btn-secondary { background: #eee; color: #333; }

/* CATEGORY BAR */
.category-bar {
    display: flex;
    gap: 8px;
    padding: 15px 5%;
    background: white;
    flex-wrap: wrap;
}

.cat-btn {
    text-decoration: none;
    padding: 6px 14px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
    background: #eee;
    color: #555;
}

.cat-btn:hover,
.cat-btn.active {
    background: #2e7d32;
    color: white;
}

/* ---------------- MARQUEE ---------------- */
.marquee-wrapper {
    background: #fff;
    overflow: hidden;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.marquee-title {
    padding: 8px 5%;
    font-weight: bold;
    color: #ff6a00;
}

.marquee-track {
    display: flex;
    width: max-content;
    animation: scroll 35s linear infinite;
}

.marquee-wrapper:hover .marquee-track {
    animation-play-state: paused;
}

@keyframes scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

.marquee-item {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 260px;
    padding: 10px 15px;
    border-right: 1px solid #eee;
    cursor: pointer;
}

.marquee-item img {
    width: 60px;
    height: 45px;
    object-fit: cover;
    border-radius: 5px;
}

.marquee-item span {
    font-size: 13px;
    white-space: nowrap;
}

/* PRODUCTS GRID */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    padding: 20px 5%;
}

.product-card {
    background: white;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.product-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 5px;
}

.price {
    font-weight: bold;
    color: #2e7d32;
}

.btn {
    display: inline-block;
    margin-top: 6px;
    padding: 6px 10px;
    background: #ff6a00;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 12px;
}

/* Responsive */
@media(max-width:1000px){
    .product-grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
    .product-grid{grid-template-columns:repeat(1,1fr);}
}
</style>
</head>

<body>

<!-- HEADER -->
<header class="main-header">
    <div class="logo">AgroConnect<span> Tanzania</span></div>

    <nav class="user-nav">
        <a href="login_seller.php" class="btn-secondary">Login</a>
        <a href="register_seller.php" class="btn-primary">Sign up as Seller</a>
    </nav>
</header>

<!-- CATEGORY BAR -->
<div class="category-bar">
    <a href="marketplace.php" class="cat-btn <?=($cat_id==0?'active':'')?>">All Categories</a>
    <?php while($cat=mysqli_fetch_assoc($categories)){ ?>
        <a href="marketplace.php?cat=<?=$cat['id']?>"
           class="cat-btn <?=($cat_id==$cat['id']?'active':'')?>">
           <?= htmlspecialchars($cat['name']) ?>
        </a>
    <?php } ?>
</div>

<!-- MARQUEE TOP PRODUCTS -->
<div class="marquee-wrapper">
    <div class="marquee-title">🔥 Trending Products</div>

    <div class="marquee-track">
        <?php while($top=mysqli_fetch_assoc($topProducts)){ ?>
            <a class="marquee-item" href="send_inquiry.php?product_id=<?=$top['id']?>">
                <img src="<?= $top['image'] ?: 'placeholder.png' ?>">
                <span><?= htmlspecialchars($top['name']) ?> — 
                    Tsh <?= number_format($top['price']) ?>
                </span>
            </a>
        <?php } ?>

        <!-- duplicate for smooth looping -->
        <?php mysqli_data_seek($topProducts,0);
        while($top=mysqli_fetch_assoc($topProducts)){ ?>
            <a class="marquee-item" href="send_inquiry.php?product_id=<?=$top['id']?>">
                <img src="<?= $top['image'] ?: 'placeholder.png' ?>">
                <span><?= htmlspecialchars($top['name']) ?> — 
                    Tsh <?= number_format($top['price']) ?>
                </span>
            </a>
        <?php } ?>
    </div>
</div>

<!-- PRODUCTS GRID -->
<main>
<div class="product-grid">

<?php if(mysqli_num_rows($products)>0){ 
    while($row=mysqli_fetch_assoc($products)){ ?>
    
    <div class="product-card">
        <img src="<?= $row['image'] ?: 'placeholder.png' ?>">
        <h4><?= htmlspecialchars($row['name']) ?></h4>
        <div class="price">TSh <?= number_format($row['price']) ?></div>
        <p><?= substr($row['description'],0,60) ?>...</p>

        <a class="btn" href="send_inquiry.php?product_id=<?=$row['id']?>">
            Send Inquiry
        </a>
    </div>

<?php }} else { ?>
    <p>No products available.</p>
<?php } ?>

</div>
</main>

</body>
</html>
