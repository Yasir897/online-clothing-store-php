<!DOCTYPE html>
<html>
<head>
  <title>Checkout</title>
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

    h1 {
      text-align: center;
      color:rgb(246, 248, 255);
      margin-top: 30px;
    }

    .checkout-container {
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    form label {
      font-weight: bold;
      display: block;
      margin: 15px 0 5px;
      color: #333;
    }

    form input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background-color: #1e3a8a;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background-color: #16326d;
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
    <h1>Checkout</h1>
    <nav>
      <a href="dashboard.php">Home</a>
      <a href="product.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="checkout.php">Checkout</a>
            <a href="logout.php">Logout </a>

    </nav>
  </header>

  <div class="checkout-container">
    <form action="process_order.php" method="post">
      <label for="name">Name:</label>
      <input type="text" name="name" id="name" required>

      <label for="address">Address:</label>
      <input type="text" name="address" id="address" required>

      <label for="phone">Phone:</label>
      <input type="text" name="phone" id="phone" required>

      <button type="submit">Place Order</button>
    </form>
  </div>
 <footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>
</body>
</html>
