<?php
session_start();
require 'connect.php';

// Restrict to admins only
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    header("Location: manage_products.php?deleted=1");
    exit;
}

// Fetch all products
$result = $conn->query("SELECT product_id, name, description, price, stock, category FROM products ORDER BY product_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zawadi House - Manage Products</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #8b4513; padding: 10px; text-align: left; }
        th { background: #f7d08a; }
        a, button { background: #8b4513; color: #fff; padding: 6px 10px; border-radius: 4px; text-decoration: none; }
        a:hover, button:hover { background: #3b1f0a; }
        .add-btn { margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>
    <h1>Manage Products</h1>

    <?php if (isset($_GET['deleted'])): ?>
        <p style="color:green;">Product deleted successfully!</p>
    <?php endif; ?>

    <a href="add_product.php" class="add-btn">➕ Add New Product</a>
    <a href="admin_dashboard.php" style="float:right;">🏠 Back to Dashboard</a>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Category</th><th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['product_id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $row['product_id']; ?>">✏️ Edit</a>
                <a href="manage_products.php?delete=<?php echo $row['product_id']; ?>" onclick="return confirm('Delete this product?');">🗑️ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
