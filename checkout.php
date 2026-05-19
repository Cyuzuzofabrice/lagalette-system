<?php include("config/db.php"); ?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

<h2>Checkout</h2>

<form action="api/add_order.php" method="POST">

<input type="text" name="name" placeholder="Your Name" required>
<input type="text" name="phone" placeholder="Phone" required>
<textarea name="items" placeholder="Your Order"></textarea>

<button class="btn">Place Order</button>

</form>

</div>

</body>
</html>