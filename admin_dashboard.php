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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imani Kamau Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #3b1f0a;
            --bg-sidebar: #2b1606;
            --bg-main: #fdf2d1;
            --card-light: #f7d08a;
            --card-accent: #8b4513;
            --text-dark: #3b1f0a;
            --text-light: #fdf2d1;
            --text-muted: #c4a484;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* --- Sidebar --- */
        aside {
            width: 260px;
            background-color: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            padding: 30px 0;
            color: var(--text-light);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            padding: 0 30px;
            margin-bottom: 40px;
        }

        .profile-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #f7d08a; /* Placeholder for user image */
            margin: 0 auto 15px;
            border: 3px solid var(--card-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .profile-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
        }

        .profile-email {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        nav {
            flex-grow: 1;
        }

        nav ul {
            list-style: none;
        }

        nav li {
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 0.95rem;
        }

        nav li.active {
            background-color: var(--bg-dark);
            border-right: 4px solid var(--card-light);
        }

        nav li:hover {
            background-color: rgba(255,255,255,0.05);
        }

        /* --- Main Content --- */
        main {
            flex-grow: 1;
            background-color: var(--bg-main);
            border-top-left-radius: 40px;
            border-bottom-left-radius: 40px;
            padding: 40px;
            overflow-y: auto;
            color: var(--text-dark);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
        }

        .header-tools {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .search-bar {
            background: var(--card-light);
            padding: 8px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input {
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-dark);
        }

        /* --- Grid Layout --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: auto auto auto;
            gap: 20px;
        }

        .card {
            background-color: var(--card-light);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
        }

        .card.dark {
            background-color: var(--card-accent);
            color: var(--text-light);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        /* Large Cards */
        .card-users { grid-column: span 1; }
        .card-sales-chart { 
            grid-column: span 2; 
            grid-row: span 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-top-stores { grid-column: span 2; grid-row: span 2; text-align: left;}
        .card-expense { grid-column: span 1; }

        .progress-item {
            margin-bottom: 15px;
        }
        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .progress-bar {
            height: 10px;
            background: rgba(0,0,0,0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: var(--bg-dark);
        }

        .donut-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 20px auto;
            border: 15px solid var(--bg-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
        }
:root {
    --bg: #ffffff;
    --text: #000000;
    --card-bg: #f5f5f5;
}

/* Dark mode overrides */
[data-theme="dark"] {
    --bg: #121212;
    --text: #fdf0d5;
    --card-bg: #1e1e1e;
}

/* Apply variables */
body {
    background-color: var(--bg);
    color: var(--text);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

.card {
    background-color: var(--card-bg);
    color: var(--text);
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

    </style>
</head>
<body>

    <aside>
        <div class="logo">Dashboard</div>
        <div class="profile-section">
            <div class="profile-img">
                <span style="font-size: 3rem;">👤</span>
            </div>
            <div class="profile-name">ChaWoGiRu</div>
            <div class="profile-email">ChaWoGiRu@example.com</div>
        </div>
       <nav>
    <ul>
        <li class="active"><span>📊</span> Dashboard</li>
        <li><a href="manage_products.php"><span>📦</span> Products</a></li>
        <li><a href="manage_orders.php"><span>📜</span> Orders</a></li>
        <li><a href="manage_users.php"><span>👥</span> Users</a></li>
        <li><a href="reports.php"><span>📄</span> Reports</a></li>
        <li><a href="settings.php"><span>⚙️</span> Settings</a></li>
    </ul>
</nav>

        <div style="padding: 20px 30px; cursor: pointer;">
            <span>🚪</span> Logout
        </div>
    </aside>

    <main>
        <header>
            <h1>Welcome ChaWoGiRu!</h1>
            <div class="header-tools">
                <div class="search-bar">
                    <span>🔍</span>
                    <input type="text" placeholder="Search">
                </div>
            </div>
        </header>

        <?php
// Example: count products
$result = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$row = $result->fetch_assoc();
$total_products = $row['total_products'];
?>

<div class="card">
    <span class="stat-icon">🎁</span>
    <span class="stat-value"><?php echo $total_products; ?></span>
    <span class="stat-label">Total Products</span>
</div>

            <?php
// Example: count orders
$result = $conn->query("SELECT COUNT(*) AS total_orders FROM orders");
$row = $result->fetch_assoc();
$total_orders = $row['total_orders'];
?>

<div class="card">
    <span class="stat-icon">📜</span>
    <span class="stat-value"><?php echo $total_orders; ?></span>
    <span class="stat-label">Total Orders</span>
</div>



            <div class="card card-users">
                <h3 style="font-family: 'Playfair Display';">No of users</h3>
                <div style="font-size: 2rem; margin: 10px 0;">👤👤👤</div>
                <span class="stat-value">583 K</span>
                <span class="stat-label">Total Customers</span>
            </div>

            <div class="card card-sales-chart">
                <h3 style="font-family: 'Playfair Display'; font-size: 1.5rem;">Top 10 Stores by sales</h3>
                <div class="donut-container">68%</div>
                <div style="font-size: 3rem;">🏺 🥛</div>
            </div>

                
                <div style="margin-top: 20px; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h4 style="font-family: 'Playfair Display';">Top 10 Stores by sales</h4>
                        <div class="progress-bar" style="width: 100px; margin-top: 10px;"><div class="progress-fill" style="width: 60%;"></div></div>
                    </div>
                    <div style="font-size: 3rem;">🪘</div>
                </div>
            </div>

            <div class="card card-expense">
                <h3 style="font-family: 'Playfair Display';">Expense vs Profit</h3>
                <div style="height: 60px; background: var(--bg-dark); margin-top: 20px; clip-path: polygon(0 100%, 20% 70%, 40% 90%, 70% 40%, 100% 100%);"></div>
            </div>
        </div>
    </main>

</body>
</html>