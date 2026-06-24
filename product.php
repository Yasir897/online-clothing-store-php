<!-- 2. Products Page (products.php) -->
<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="style.css">
</head>
<style>

    /* Global Styles */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f8f9fa;
  margin: 0;
  padding: 0;
  color: #333;
}


.heading{

        background-color:#1e3a8a;
        padding: 5px;

    
}
h1 {

  text-align: center;
  color:rgb(255, 255, 255);
}



/* Product Card */
.product {
  background-color: #ffffff;
  border: 1px solid #e0e0e0;
  border-radius: 15px;
  width: 300px;
  padding: 20px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.15);
}

.product h2 {
  font-size: 22px;
  color: #333;
  margin-bottom: 10px;
}

.product p {
  margin: 5px 0;
  color: #555;
  font-size: 16px;
}

/* Button */
.product button {
  background-color: #1e3a8a;
  color: #fff;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 15px;
  transition: background-color 0.3s ease;
}

.product button:hover {
  background-color: #16306f;
}
.product-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
}
header {
    background-color: #1e3a8a;
    padding: 20px;
    color: white;
    text-align: center;
            margin-bottom:30px;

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
<body>



    <div class="heading">
  <h1>Our Products</h1>

    </div>
    <header>
    <nav>
      <a href="dashboard.php">Home</a>
      <a href="product.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="checkout.php">Checkout</a>
            <a href="logout.php">Logout </a>

   
    </nav>
  </header>
<div class="product-container">
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product">
      <h2><?php echo $row['name']; ?></h2>
      <p><?php echo $row['description']; ?></p>
      <p>Price: Rs.<?php echo $row['price']; ?></p>
      
      <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit">Add to Cart</button>
      </form>
    </div>
  <?php } ?>
</div>
  <footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>
</body>
</html>