<?php
include "config.php";

if(!isset($_GET['product_id'])){
    die("Invalid request!");
}

$product_id = intval($_GET['product_id']);

// Fetch product details
$product_sql = "SELECT * FROM products WHERE id=$product_id";
$product_result = mysqli_query($con,$product_sql);

if(mysqli_num_rows($product_result) == 0){
    die("Product not found.");
}

$product = mysqli_fetch_assoc($product_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Inquiry - Agriconnect</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            margin:0;
            padding:0;
        }
        header{
            background:#27ae60;
            color:white;
            padding:20px;
            text-align:center;
        }
        .container{
            max-width:600px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h2{
            text-align:center;
            color:#27ae60;
        }
        form{
            display:flex;
            flex-direction: column;
        }
        label{
            margin-top:15px;
            margin-bottom:5px;
            font-weight:bold;
        }
        input, textarea{
            padding:10px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:14px;
        }
        textarea{
            resize: vertical;
        }
        .btn{
            margin-top:20px;
            padding:12px;
            background:#e67e22;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }
        .btn:hover{
            background:#d35400;
        }
        .back-link{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#27ae60;
        }
        .product-info{
            background:#ecf0f1;
            padding:15px;
            border-radius:8px;
            margin-bottom:20px;
        }
        .product-info h3{
            margin:0 0 10px 0;
        }
    </style>
</head>
<body>

<header>
    <h1>📩 Send Inquiry</h1>
</header>

<div class="container">

    <div class="product-info">
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
        <p><strong>Price:</strong> Tsh <?php echo number_format($product['price']); ?></p>
    </div>

    <form method="POST" action="save_inquiry.php">
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

        <label>Buyer Name</label>
        <input type="text" name="buyer_name" required>

        <label>Location</label>
        <input type="text" name="buyer_location" required>

        <label>Quantity</label>
        <input type="number" name="quantity" required>

        <label>Phone / WhatsApp</label>
        <input type="text" name="buyer_phone" required>

        <label>Email</label>
        <input type="email" name="buyer_email">

        <label>Message</label>
        <textarea name="message" rows="4" placeholder="Optional message..."></textarea>

        <button type="submit" class="btn">Send Inquiry</button>
    </form>

    <a href="marketplace.php" class="back-link">⬅ Back to Marketplace</a>
</div>

</body>
</html>
