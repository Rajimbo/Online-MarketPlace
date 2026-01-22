<?php
include "config.php";

if(!isset($_GET['id'])){
    die("Product ID missing");
}

$id = intval($_GET['id']);

// Fetch product
$result = mysqli_query($con,"SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $target_dir = "uploads/";
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . uniqid() . "." . $imageFileType;

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
        mysqli_query($con,"UPDATE products SET image='$target_file' WHERE id=$id");
        echo "<script>alert('Image updated!'); window.location='manager_dashboard.php';</script>";
    } else {
        echo "<script>alert('Upload failed!');</script>";
    }
}
?>

<h2>Upload Image for <?php echo htmlspecialchars($product['name']); ?></h2>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit" name="submit">Upload</button>
</form>
