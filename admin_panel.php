<?php
include 'db.php';

// Fetch all products
$result = mysqli_query($conn, "SELECT * FROM products");

// Handle delete (optional: move to separate `delete_product.php` for better practice)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE product_id = $id");
    header("Location: product.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin - Product Table</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background-color: #f4f4f4;
      font-family: Arial, sans-serif;
    }

    header {
      background-color: #1e3a8a;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      margin-top: 10px;
    }

    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1000px;
      margin: 30px auto;
      background-color: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #1e3a8a;
      margin-bottom: 25px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }

    table th {
      background-color: #1e3a8a;
      color: white;
    }

    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
    }

    .edit-btn {
      background-color: #4CAF50;
    }

    .delete-btn {
      background-color: #e74c3c;
    }

    .edit-btn:hover {
      background-color: #45a049;
    }

    .delete-btn:hover {
      background-color: #c0392b;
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

<header>
  <h1>Admin Panel</h1>
  <nav>
    <a href="admin_panel.php">Manage Products</a>
    <a href="add_product.php">Add Product</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <h2>All Products</h2>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price (Rs)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['product_id']; ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['description']); ?></td>
          <td><?php echo number_format($row['price'], 2); ?></td>
          <td>
            <a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="action-btn edit-btn">Edit</a>
            <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>

          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
  <footer>

<p><i>&copy; Copyright  Developed by Group Memebers</i></p>
</footer>

</body>
</html>
