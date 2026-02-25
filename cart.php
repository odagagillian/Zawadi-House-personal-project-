<?php
session_start();
require 'connect.php';

// Restrict to logged-in customers
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle updates
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]); // remove item
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity; // update quantity
        }
    }
    header("Location: cart.php?updated=1");
    exit;
}

$cart = $_SESSION['cart'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zawadi House - My Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #8b4513; padding: 10px; text-align: left; }
        th { background: #f7d08a; }
        input[type=number] { width: 60px; }
        button { background: #8b4513; color: #fff; padding: 8px 12px; border: none; cursor: pointer; }
        button:hover { background: #3b1f0a; }
        .checkout { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>My Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <form method="POST">
            <table>
                <tr>
                    <th>Product</th><th>Price</th><th>Quantity</th><th>Total</th>
                </tr>
                <?php 
                $grand_total = 0;
                foreach ($cart as $product_id => $item): 
                    $total = $item['price'] * $item['quantity'];
                    $grand_total += $total;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <input type="number" name="quantities[<?php echo $product_id; ?>]" value="<?php echo $item['quantity']; ?>" min="0">
                    </td>
                    <td><?php echo number_format($total, 2); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="text-align:right;"><strong>Grand Total:</strong></td>
                    <td><strong><?php echo number_format($grand_total, 2); ?></strong></td>
                </tr>
            </table>
            <button type="submit">Update Cart</button>
        </form>

        <div class="checkout">
            <button onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
        </div>
    <?php endif; ?>
</body>
</html>
