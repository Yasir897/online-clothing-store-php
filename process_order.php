<?php
include 'db.php';

session_start();
$user_id = $_SESSION['user_id'] ?? 1; // Replace with real login later

// Get cart items
$result = $conn->query("SELECT c.product_id, p.price, c.quantity FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = $user_id");

$total = 0;
$items = [];

while ($row = $result->fetch_assoc()) {
    $total += $row['price'] * $row['quantity'];
    $items[] = $row;
}

// Insert order
$conn->query("INSERT INTO orders (user_id, total_amount) VALUES ($user_id, $total)");
$order_id = $conn->insert_id;

foreach ($items as $item) {
    $pid = $item['product_id'];
    $qty = $item['quantity'];
    $price = $item['price'];
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $pid, $qty, $price)");
}

$conn->query("DELETE FROM cart WHERE user_id = $user_id");
echo "Order placed successfully!";
?>
