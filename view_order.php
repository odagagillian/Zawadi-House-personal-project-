<?php
session_start();
require 'connect.php';

// Restrict to logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($order_id <= 0) {
    echo "Invalid order ID.";
    exit;
}

// Fetch order details
$stmt = $conn->prepare("SELECT order_id, order_date, status, 
                               full_name, phone_number, house_number, street_name, address 
                        FROM orders WHERE order_id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "Order not found.";
    exit;
}

// Fetch order items
$stmt_items = $conn->prepare("SELECT p.name, oi.quantity, oi.price 
                              FROM order_items oi 
                              JOIN products p ON oi.product_id = p.product_id 
                              WHERE oi.order_id=?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #<?php echo $order['order_id']; ?> - Zawadi House</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        .section { background: #fff8e7; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #8b4513; padding: 10px; text-align: left; }
        th { background: #f7d08a; }
    </style>
</head>
<body>
    <h1>Order #<?php echo $order['order_id']; ?></h1>

    <div class="section">
        <h2>Order Details</h2>
        <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
        <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
    </div>

    <div class="section">
        <h2>Customer Information</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone_number']); ?></p>
        <p><strong>House No.:</strong> <?php echo htmlspecialchars($order['house_number']); ?></p>
        <p><strong>Street:</strong> <?php echo htmlspecialchars($order['street_name']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
    </div>

    <div class="section">
        <h2>Items</h2>
        <table>
            <tr>
                <th>Product</th><th>Quantity</th><th>Price</th><th>Total</th>
            </tr>
            <?php 
            $grand_total = 0;
            while ($item = $items->fetch_assoc()):
                $total = $item['price'] * $item['quantity'];
                $grand_total += $total;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['price'], 2); ?></td>
                <td><?php echo number_format($total, 2); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="3" style="text-align:right;"><strong>Grand Total:</strong></td>
                <td><strong><?php echo number_format($grand_total, 2); ?></strong></td>
            </tr>
        </table>
    </div>
</body>
</html>
