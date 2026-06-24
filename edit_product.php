<?php
include 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid product ID.");
}

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;

    if (!empty($name) && !empty($description) && is_numeric($price)) {
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ? WHERE product_id = ?");
        $stmt->bind_param("ssdi", $name, $description, $price, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: product.php");
        exit;
    } else {
        $error = "All fields required & price must be a number.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
    }

    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #1e3a8a;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-top: 10px;
      font-weight: bold;
    }

    input {
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      margin-top: 20px;
      padding: 12px;
      background-color: #1e3a8a;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background-color: #15317e;
    }

    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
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
</head>
<body>
  <div class="container">
    <h2>Edit Product</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
      <label>Product Name:</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

      <label>Description:</label>
      <input type="text" name="description" value="<?php echo htmlspecialchars($product['description']); ?>" required>

      <label>Price (Rs):</label>
      <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

      <button type="submit">Update Product</button>
    </form>
  </div>
  <footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>
</body>
</html>
