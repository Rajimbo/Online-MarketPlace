<?php
include "config.php";
session_start();

// Buyer info from POST
$buyer_name = mysqli_real_escape_string($con, $_POST['buyer_name']);
$buyer_phone = mysqli_real_escape_string($con, $_POST['buyer_phone']);
$buyer_email = mysqli_real_escape_string($con, $_POST['buyer_email']);
$buyer_location = mysqli_real_escape_string($con, $_POST['buyer_location']);
$quantity = intval($_POST['quantity']);
$message = mysqli_real_escape_string($con, $_POST['message']);
$product_id = intval($_POST['product_id']);

// Save inquiry to database
$insert = "INSERT INTO inquiries
    (product_id, buyer_name, buyer_location, quantity, buyer_phone, buyer_email, message)
    VALUES ($product_id, '$buyer_name', '$buyer_location', $quantity, '$buyer_phone', '$buyer_email', '$message')";

if(mysqli_query($con, $insert)){
    // Fetch product + seller info from users table
    $sql = "SELECT p.*, u.name AS seller_name, u.phone AS seller_phone
            FROM products p
            JOIN users u ON p.seller_id = u.id
            WHERE p.id=$product_id";

    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    // Optional: send notification to manager / display success
    echo "<script>
            alert('Inquiry sent successfully to manager!');
            window.location='marketplace.php';
          </script>";
} else {
    echo "<script>
            alert('Failed to submit inquiry!');
            window.history.back();
          </script>";
}
?>
