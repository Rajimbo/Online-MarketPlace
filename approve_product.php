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

// Update product status to APPROVED
mysqli_query($con,"UPDATE products SET status='APPROVED' WHERE id=$product_id");

// Redirect back to products tab
header("Location: manager_dashboard.php?page=products");
exit;
?>
