<?php
include 'db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = (int)$_GET['id'];

    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        header("Location: admin_panel.php?message=Product+deleted+successfully");
        exit;
    } else {
        echo "❌ Error deleting product: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "⚠️ Invalid product ID.";
}
?>
