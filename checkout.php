<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch customer profile
$stmt = $conn->prepare("SELECT full_name, phone_number, address, house_number, street_name FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if profile is complete
if (empty($user['full_name']) || empty($user['phone_number']) || empty($user['address']) || empty($user['house_number']) || empty($user['street_name'])) {
    header("Location: customer_profile.php?error=incomplete");
    exit;
}

// Example: assume cart is stored in session
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "Your cart is empty.";
    exit;
}

// Create order
$stmt = $conn->prepare("INSERT INTO orders 
    (user_id, full_name, phone_number, house_number, street_name, address, status) 
    VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
$stmt->bind_param("isssss", 
    $user_id, 
    $user['full_name'], 
    $user['phone_number'], 
    $user['house_number'], 
    $user['street_name'], 
    $user['address']
);
$stmt->execute();
$order_id = $stmt->insert_id;


// Insert order items
foreach ($cart as $product_id => $item) {
    $quantity = $item['quantity'];
    $price = $item['price'];

    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt_item->bind_param("iiid", $order_id, $product_id, $quantity, $price);
    $stmt_item->execute();
}
<label for="payment_method">Choose Payment Method:</label>
<select name="payment_method" required>
    <option value="Mpesa">Mpesa</option>
    <option value="Card">Card</option>
    <option value="Cash">Cash</option>
    <option value="BankTransfer">Bank Transfer</option>
</select>
$stmt = $conn->prepare("INSERT INTO payments (order_id, amount, method, status) VALUES (?, ?, ?, 'Pending')");
$stmt->bind_param("ids", $order_id, $total_amount, $payment_method);
$stmt->execute();


// Clear cart
unset($_SESSION['cart']);

echo "<h2>Order placed successfully!</h2>";
echo "<p>Thank you, " . htmlspecialchars($user['full_name']) . ". Your order ID is #" . $order_id . ".</p>";
?>
