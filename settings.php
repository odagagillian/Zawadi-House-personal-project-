<?php
session_start();
require 'connect.php';

// Restrict access to admins only
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zawadi House - Settings</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf2d1; padding: 20px; }
        h1 { color: #3b1f0a; }
        .settings-container {
            background: #fff8e7;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
        }
        .settings-container h2 {
            margin-top: 0;
            color: #8b4513;
        }
        .btn {
            display: inline-block;
            background: #8b4513;
            color: #fff;
            padding: 10px 16px;
            margin: 10px 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        .btn:hover { background: #3b1f0a; }
    </style>
</head>
<body>
    <h1>Settings</h1>
    <div class="settings-container">
        <h2>Admin Tools</h2>
        <p>Manage your account and system data here.</p>

        <!-- Logout button -->
        <form action="logout.php" method="POST" style="display:inline;">
            <button type="submit" class="btn">🚪 Logout</button>
        </form>

        <!-- Export button -->
        <form action="export.php" method="POST" style="display:inline;">
            <button type="submit" class="btn">📤 Export Data</button>
        </form>
    </div>
</body>
</html>
