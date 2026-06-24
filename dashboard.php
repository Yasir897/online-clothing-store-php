<!-- style.css (Stylesheet for all pages) -->


<!-- 1. Home Page (index.html) -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cloth Brand - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
  }

  body {
    background-color: #f7f7f7;
    color: #333;
  }

  header {
    background-color: #1e3a8a;
    padding: 20px;
    color: white;
    text-align: center;
  }


  header h1{

    color:while;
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

  h2{

        color:1e3a8a;

  }
  h1 {
    color:rgb(255, 255, 255);
    margin-bottom: 25px;
  }

  main, div, form {
    margin-top: 20px;
    padding: 15px;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  form label {
    display: block;
    margin: 10px 0 5px;
  }

  form input {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }

  button {
    background-color: #1e3a8a;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  button:hover {
    background-color: #16326d;
  }

  .product {
    border-bottom: 1px solid #ddd;
    padding: 10px 0;
  }

  .product:last-child {
    border-bottom: none;
  }
  .categories {
  margin-top: 30px;
}

.categories h2 {
  color: #1e3a8a;
  text-align: center;
  margin-bottom: 20px;
}

.category-grid {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 20px;
}

.category-card {
  background: #ffffff;
  border-radius: 10px;
  overflow: hidden;
  width: 220px;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.category-card h3 {
  padding: 10px;
  font-size: 18px;
  color: #333;
}

.category-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
#arrival{


    display: flex;
    justify-item:center;
    align-items:center;
    gap: 10px;
    flex-direction:column;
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
}

</style>
<body>
  <header>
            <h1>Welcome to Cloth Brand</h1>

    <nav>
      <a href="dashboard.php">Home</a>
      <a href="product.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="checkout.php">Checkout</a>
      <a href="logout.php">Logout </a>
    
    </nav>

  </header>
  <div id="arrival">
    <h2>New Arrivals</h2>
    <p>Explore the latest trends in fashion.</p>
    <a href="product.php"> <button>View Products</button></a>

</div>
  <div class="categories">
  <h2>Featured Categories</h2>
  <div class="category-grid">
    <div class="category-card">
      <img src="man.jpg" alt="Men" />
      <h3>Men</h3>
    </div>
    <div class="category-card">
      <img src="women.jpg" alt="Women" />
      <h3>Women</h3>
    </div>
    <div class="category-card">
      <img src="kid.jpg" alt="Kids" />
      <h3>Kids</h3>
    </div>
  </div>
</div>

<footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>
</body>
</html>

