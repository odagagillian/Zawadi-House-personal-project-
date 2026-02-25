<?php
session_start();
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category']; // dropdown value

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category);
    $stmt->execute();

    header("Location: manage_products.php?added=1");
    exit;
}
?>
<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required> <br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>
    <input type="number" name="stock" placeholder="Stock" required><br><br>
    <input type="image" name="image" placeholder="Image URL" required> <btn-onclick> <br><br>

    <!-- Dropdown for categories -->
    <label for="category">Category:</label>
    <select name="category" required>
        <option value="">-- Select Category --</option>
        <option value="Ceramics.php">Ceramics</option>
        <option value="Jewellery.php">Jewellery</option>
        <option value="Collectibles.php">Collectibles</option>
        <option value="Textiles.php">Textiles</option>
        <option value="dashboard.php">Dashboard</option>
    </select>

    <button type="submit">Add Product</button> <br><br>
    <button type="button" onclick="window.location.href='manage_products.php'">Go Back</button>
</form>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        input, textarea, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #8b4513; border-radius: 4px; }
        button { background: #8b4513; color: #fff; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background: #3b1f0a; }
    </style>
</head>
</html>
