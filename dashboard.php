<?php
session_start();
require 'connect.php';

// Restrict to logged-in customers
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch customer profile
$stmt = $conn->prepare("SELECT full_name, phone_number, address, house_number, street_name FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if profile is incomplete
$profile_incomplete = empty($user['full_name']) || empty($user['phone_number']) || empty($user['address']) || empty($user['house_number']) || empty($user['street_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zawadi House | Product Listing</title>
    <style>
        :root {
            --burgundy: #63130d;
            --cream: #fdf0d5;
            --dark-text: #2a0a08;
        }

        body {
            background-color: var(--burgundy);
            color: var(--cream);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Banner for profile reminder */
        .banner {
            background: #ffcccc;
            color: #2a0a08;
            padding: 15px;
            border: 2px solid red;
            margin: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
        }
        .banner a {
            color: #63130d;
            text-decoration: none;
            font-weight: bold;
        }
        .banner a:hover {
            text-decoration: underline;
        }

        /* Header & Nav */
        .top-bar {
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            font-size: 12px;
        }

        .main-nav {
            background-color: var(--cream);
            color: var(--burgundy);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo { margin: 0; font-size: 28px; font-weight: 900; }

        .main-nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            font-weight: bold;
            font-size: 14px;
        }

        /* Layout */
        .container {
            display: flex;
            max-width: 1200px;
            margin: 40px auto;
            gap: 40px;
            padding: 0 20px;
        }

        .sidebar { width: 250px; }

        .filter-card {
            background-color: var(--cream);
            color: var(--dark-text);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .filter-card h3 { margin-top: 0; font-size: 22px; }

        .filter-card ul { list-style: none; padding: 0; line-height: 2; font-size: 18px; }

        /* Product Grid */
        .content { flex: 1; }
        .page-title { font-size: 48px; margin-top: 0; margin-bottom: 30px; }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .product-card {
            background-color: #4a0e0a;
            border-radius: 8px;
            overflow: hidden;
        }

        .product-img {
            height: 180px;
            background-color: #380a07;
            margin: 10px;
            border-radius: 4px;
        }

        .product-info {
            background-color: var(--cream);
            color: var(--dark-text);
            padding: 12px;
            font-weight: bold;
        }

        .product-info .price { margin: 5px 0 0 0; font-size: 18px; }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 40px;
        }

        .page, .next {
            background-color: var(--cream);
            color: var(--dark-text);
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .page.active { opacity: 0.8; }

        /* Navigation Link Styling */
        .main-nav ul li a {
            text-decoration: none;
            color: var(--burgundy);
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .main-nav ul li a:hover {
            background-color: var(--burgundy);
            color: var(--cream);
        }

        .main-nav ul li a.active {
            border-bottom: 2px solid var(--burgundy);
        }
    </style>
</head>
<body>

    <header>
        <div class="top-bar">
            <span>My Account | <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <button onclick="window.location.href='index.php'">Home</button>
            <span>|</span>
            <span>Contact Us: +254 704 809 39</span>
        </div>
        <nav class="main-nav">
            <h1 class="logo">ZAWADI HOUSE</h1>
            <ul>
                <li><a href="giftpackage.php" class="nav-btn">GIFT STORE</a></li>
                <li><a href="jewelry.php" class="nav-btn">JEWELRY</a></li>
                <li><a href="ceramics.php" class="nav-btn">CERAMICS</a></li>
                <li><a href="textiles.php" class="nav-btn">TEXTILES</a></li>
                <li><a href="collectibles.php" class="nav-btn">COLLECTIBLES</a></li>
                <li><a href="blog.php" class="nav-btn">BLOG</a></li>
            </ul>
        </nav>
    </header>

    <?php if ($profile_incomplete): ?>
        <div class="banner">
            ⚠️ Your profile is incomplete. Please <a href="customer_profile.php">complete your profile</a> to place orders.
        </div>
    <?php endif; ?>

    <main class="container">
        <aside class="sidebar">
            <section class="filter-card">
                <h3>All Categories</h3>
                <ul>
                    <li>Pots</li>
                    <li>Jewelry</li>
                    <li>Textiles</li>
                    <li>Artifacts</li>
                    <li>Collectibles</li>
                    <li>Artistic Materials</li>
                </ul>
            </section>

            <section class="filter-card">
                <h3>Filter By Price</h3>
                <div class="range-container">
                    <input type="range" min="60" max="140" value="100">
                    <div class="range-labels">
                        <span>60</span>
                        <span>140</span>
                    </div>
                </div>
                <h3>Availability</h3>
                <label class="checkbox-container">
                    <input type="checkbox">
                    <span class="checkmark"></span> in stock
                </label>
            </section>
        </aside>

        <section class="content">
            <h2 class="page-title">Product Listing</h2>
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-img placeholder-1"></div>
                    <div class="product-info">
                        <p class="name">Ceramic Pot</p>
                        <p class="price">$90.00</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img placeholder-2"></div>
                    <div class="product-info">
                        <p class="name">Beaded Necklaces</p>
                        <p class="price">$43.00</p>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img placeholder-3"></div>
                    <div class="product-info">
                        <p class="name">African Textile</p>
                        <p class="price">$15.00</p>
                    </div>
                </div>
            </div>

            <div class="pagination">
                <span class="page active">1</span>
                <span class="page">2</span>
