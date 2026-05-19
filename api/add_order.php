<?php
include("../config/db.php");

$name = $_POST['customer'];
$phone = $_POST['phone'];
$product = $_POST['product'];
$price = $_POST['price'];

$conn->query("INSERT INTO orders (customer_name, phone, items, total, status, seen)
VALUES ('$name', '$phone', '$product', '$price', 'pending', 0)");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:linear-gradient(135deg,#0b0b0b,#1a1a1a);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* CARD */
.card{
    width:90%;
    max-width:420px;
    background:#141416;
    border:1px solid #2a2a2a;
    border-radius:22px;
    padding:25px;
    text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,0.6);
    animation:pop 0.4s ease;
}

/* ANIMATION */
@keyframes pop{
    from{transform:scale(0.8);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

/* CHECK ICON */
.check{
    width:80px;
    height:80px;
    margin:auto;
    border-radius:50%;
    background:#34c759;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:40px;
    font-weight:bold;
    animation:zoom 0.6s ease;
}

@keyframes zoom{
    from{transform:scale(0);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

h1{
    margin:15px 0 5px;
    color:#ffb347;
}

p{
    color:#b5b5b5;
    font-size:14px;
    line-height:1.5;
}

/* DETAILS BOX */
.details{
    background:#1d1d20;
    padding:15px;
    border-radius:14px;
    margin-top:15px;
    text-align:left;
}

.details span{
    display:block;
    margin:5px 0;
    font-size:14px;
}

/* BUTTON */
.btn{
    display:block;
    margin-top:18px;
    padding:12px;
    background:#ffb347;
    color:black;
    text-decoration:none;
    font-weight:700;
    border-radius:12px;
    transition:0.2s;
}

.btn:hover{
    background:white;
}

.small{
    font-size:12px;
    color:#888;
    margin-top:10px;
}

</style>
</head>

<body>

<div class="card">

    <div class="check">✓</div>

    <h1>Order Confirmed</h1>

    <p>
        Your order has been received successfully.<br>
        We are preparing your food 
    </p>

    <div class="details">
        <span>Product: <b><?php echo $product; ?></b></span>
        <span> Total: <b><?php echo $price; ?> RWF</b></span>
        <span> Phone: <b><?php echo $phone; ?></b></span>
    </div>

    <a href="../shop.php" class="btn">Back to Menu</a>

    <div class="small">La Galette • Fast Delivery System</div>

</div>

</body>
</html>
