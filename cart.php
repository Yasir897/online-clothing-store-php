<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT p.name, c.quantity, p.price FROM cart c JOIN products p ON c.product_id = p.product_id");

// Calculate total price and quantity
$total_price = 0;
$total_quantity = 0;
$cart_items = [];
while($row = mysqli_fetch_assoc($result)) {
  $cart_items[] = $row;
  $total_price += $row['price'] * $row['quantity'];
  $total_quantity += $row['quantity'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <link rel="stylesheet" href="style.css">
  <style>
    header {
      background-color: #1e3a8a;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav a {
      color: white;
      margin: 0 10px;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .cart-container {
      max-width: 800px;
      margin: 30px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
    }

    .cart-item:last-child {
      border-bottom: none;
    }

    .cart-item p {
      font-size: 18px;
      color: #333;
      margin: 0;
    }

    .cart-summary {
      text-align: right;
      margin-top: 20px;
      font-size: 18px;
      color: #333;
    }

    .cart-actions {
      display: flex;
      justify-content: space-between;
      margin-top: 30px;
    }

    .cart-actions a button {
      padding: 10px 20px;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      background-color: #1e3a8a;
      color: white;
      cursor: pointer;
    }

    .cart-actions a button:hover {
      background-color: #16326d;
    }

    h1 {
      text-align: center;
      color:rgb(255, 255, 255);
    }
      footer{

 background-color: #1e3a8a;

 height:30px;
 display:flex;
 justify-content:center;
 justify-items:center;
    font-size:14px;
    align-items:center;
    color:white;
    margin-top:5px;
}
  </style>
</head>
<body>
  <header>
    <h1>Your Cart</h1>
    <nav>
      <a href="dashboard.php">Home</a>
      <a href="product.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="checkout.php">Checkout</a>
            <a href="logout.php">Logout </a>

    </nav>
  </header>

  <div class="cart-container">
    <?php if (count($cart_items) > 0): ?>
      <?php foreach ($cart_items as $item): ?>
        <div class="cart-item">
          <p><?php echo $item['name']; ?></p>
          <p>Qty: <?php echo $item['quantity']; ?> | Rs.<?php echo $item['price'] * $item['quantity']; ?></p>
        </div>
      <?php endforeach; ?>
      <div class="cart-summary">
        <p><strong>Total Items:</strong> <?php echo $total_quantity; ?></p>
        <p><strong>Total Price:</strong> Rs.<?php echo $total_price; ?></p>
      </div>
      <div class="cart-actions">
        <a href="product.php"><button>Continue Shopping</button></a>
        <a href="checkout.php"><button>Proceed to Checkout</button></a>
      </div>
    <?php else: ?>
      <p style="text-align:center; font-size:18px;">Your cart is empty.</p>
    <?php endif; ?>
  </div>
   <footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>
</body>
</html>
