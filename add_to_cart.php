<?php
include 'db.php';

session_start();
$user_id = $_SESSION['user_id'] ?? 1; // Replace with real login later
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $product_id, $quantity);

if ($stmt->execute()) {
    echo "Item added to cart";
    header("Location: cart.php?message=item+added+successfully");
    exit;

} else {
    echo "Error: " . $conn->error;
}
$stmt->close();
?>