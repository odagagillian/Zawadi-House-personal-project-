<?php
session_start();
require 'db_connect.php';

// Restrict to logged-in customers
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for this customer
$stmt = $conn->prepare("SELECT order_id, order_date, status, full_name, phone_number, house_number, street_name, address 
                        FROM orders WHERE user_id=? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zawadi House - My Orders</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #8b4513; padding: 10px; text-align: left; }
        th { background: #f7d08a; }
        .details { margin-top: 10px; padding: 10px; background: #fff8e7; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>My Orders</h1>

    <?php if ($orders->num_rows === 0): ?>
        <p>You have not placed any orders yet.</p>
    <?php else: ?>
        <table>
    <tr>
        <th>Order ID</th><th>Date</th><th>Status</th><th>Delivery Info</th><th>Items</th><th>Actions</th>
    </tr>
    <?php while ($order = $orders->fetch_assoc()): ?>
    <tr>
        <td><?php echo $order['order_id']; ?></td>
        <td><?php echo $order['order_date']; ?></td>
        <td><?php echo $order['status']; ?></td>
        <td>
            <?php echo htmlspecialchars($order['full_name']); ?><br>
            <?php echo htmlspecialchars($order['phone_number']); ?><br>
            House <?php echo htmlspecialchars($order['house_number']); ?>, <?php echo htmlspecialchars($order['street_name']); ?><br>
            <?php echo htmlspecialchars($order['address']); ?>
        </td>
        <td>
            <?php
            $stmt_items = $conn->prepare("SELECT p.name, oi.quantity, oi.price 
                                          FROM order_items oi 
                                          JOIN products p ON oi.product_id = p.product_id 
                                          WHERE oi.order_id=?");
            $stmt_items->bind_param("i", $order['order_id']);
            $stmt_items->execute();
            $items = $stmt_items->get_result();

            while ($item = $items->fetch_assoc()) {
                echo htmlspecialchars($item['name']) . " x " . $item['quantity'] . 
                     " @ $" . number_format($item['price'], 2) . "<br>";
            }
            ?>
        </td>
        <td>
            <a href="view_order.php?id=<?php echo $order['order_id']; ?>">View Details</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
    <?php endif; ?>
</body>
</html>
