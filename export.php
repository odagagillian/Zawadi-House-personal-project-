<?php
session_start();
require 'connect.php';

// Restrict to admins
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}

// Handle export
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];       // orders, products, payments
    $range = $_POST['range'];     // monthly, yearly

    $filename = $type . "_" . $range . "_export.csv";

    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=$filename");

    $output = fopen('php://output', 'w');

    if ($type == "orders") {
        fputcsv($output, ['Order ID','Customer','Email','Date','Status','Payment Status']);

        if ($range == "monthly") {
            $query = "SELECT o.order_id, u.full_name, u.email, o.order_date, o.status, o.payment_status
                      FROM orders o JOIN users u ON o.user_id=u.user_id
                      WHERE MONTH(o.order_date)=MONTH(CURDATE()) AND YEAR(o.order_date)=YEAR(CURDATE())
                      ORDER BY o.order_date DESC";
        } else {
            $query = "SELECT o.order_id, u.full_name, u.email, o.order_date, o.status, o.payment_status
                      FROM orders o JOIN users u ON o.user_id=u.user_id
                      WHERE YEAR(o.order_date)=YEAR(CURDATE())
                      ORDER BY o.order_date DESC";
        }

        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
    }

    elseif ($type == "products") {
        fputcsv($output, ['Product ID','Name','Description','Price','Stock','Category']);

        if ($range == "monthly") {
            $query = "SELECT * FROM products WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())";
        } else {
            $query = "SELECT * FROM products WHERE YEAR(created_at)=YEAR(CURDATE())";
        }

        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
    }

    elseif ($type == "payments") {
        fputcsv($output, ['Payment ID','Order ID','Amount','Method','Status','Date']);

        if ($range == "monthly") {
            $query = "SELECT * FROM payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())";
        } else {
            $query = "SELECT * FROM payments WHERE YEAR(payment_date)=YEAR(CURDATE())";
        }

        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
    }

    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Export Data</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        form { background: #fff8e7; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        select, button { padding: 10px; margin: 10px 0; width: 100%; }
        button { background: #8b4513; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #3b1f0a; }
    </style>
</head>
<body>
    <h1>Export Data</h1>
    <form method="POST">
        <label for="type">Choose Data Type:</label>
        <select name="type" required>
            <option value="orders">Orders</option>
            <option value="products">Products</option>
            <option value="payments">Payments</option>
        </select>

        <label for="range">Choose Range:</label>
        <select name="range" required>
            <option value="monthly">Monthly</option>
            <option value="yearly">Yearly</option>
        </select>

        <button type="submit">📤 Export</button>
    </form>
</body>
</html>
