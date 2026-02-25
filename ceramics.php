<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zawadi House | Ceramics</title>
    <style>
        /* CSS Variables for the Theme */
        :root {
            --dark-burgundy: #2a0a08;
            --mid-burgundy: #3d0e0a;
            --accent-burgundy: #63130d;
            --cream: #fdf0d5;
            --gold-text: #d4af37; /* For the "Ceramics" header */
        }

        body {
            background-color: var(--dark-burgundy);
            color: var(--cream);
            font-family: 'Times New Roman', Times, serif; /* Using serif for the elegant look in image */
            margin: 0;
            padding: 0;
        }

        /* Hero Header Section */
        .header-section {
            text-align: center;
            padding: 60px 20px;
        }

        .brand-name {
            font-size: 24px;
            letter-spacing: 8px;
            text-transform: uppercase;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .category-title {
            font-size: 100px;
            color: var(--cream);
            margin: 0;
            font-weight: normal;
        }

        .description {
            font-style: italic;
            font-size: 22px;
            max-width: 600px;
            margin: 20px auto;
            line-height: 1.4;
        }

        /* Layout Container */
        .main-content {
            display: flex;
            max-width: 1100px;
            margin: 0 auto;
            gap: 40px;
            padding: 40px 20px;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 300px;
        }

        .filter-group {
            background-color: rgba(0, 0, 0, 0.2); /* Subtle darkening for panels */
            padding: 20px 0;
            margin-bottom: 40px;
        }

        .filter-group h3 {
            font-size: 28px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(253, 240, 213, 0.2);
            padding-bottom: 10px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            font-size: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: color 0.3s;
        }

        .sidebar ul li:hover {
            color: var(--gold-text);
        }

        /* Product Listing Area */
        .listing-area {
            flex: 1;
        }

        .listing-title {
            font-size: 32px;
            text-align: center;
            margin-bottom: 30px;
            text-transform: capitalize;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .product-card {
            text-align: center;
        }

        .image-container {
            background-color: var(--mid-burgundy);
            padding: 20px;
            border: 1px solid rgba(253, 240, 213, 0.1);
            margin-bottom: 15px;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Placeholder image look from your photo */
        .img-placeholder {
            width: 80%;
            height: 80%;
            background-color: #1a0504; 
            border-radius: 50% 50% 10% 10%; /* Makes a vase shape */
        }

        .product-name {
            font-size: 20px;
            margin: 10px 0;
        }

        .product-price {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .view-details {
            display: inline-block;
            text-decoration: underline;
            font-size: 16px;
            opacity: 0.8;
            cursor: pointer;
        }

    </style>
</head>
<body>

    <header class="header-section">
        <div class="brand-name">Zawadi House</div>
        <h1 class="category-title">Ceramics</h1>
        <p class="description">Hand-crafted earthenwares and functional art pieces for your home.</p>
    </header>

    <main class="main-content">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="filter-group">
                <h3></h3>
                <ul>
                    <li><a href="dashboard.php" class="btn-outline">Dashboard</a></li>
                    <li><a href="orders.php">View Orders</a></li>
                    <li>Need Help?</li>
                    <li><a href="logout.php">Logout</a></li>
                    
                </ul>

            <div class="filter-group">
                <h3>Categories</h3>
                <ul>
                    <li>All Ceramics</li>
                    <li>Pots</li>
                    <li>Vases</li>
                    <li>Bowls</li>
                    <li>Decorative Pieces</li>
                </ul>
            </div>
        </aside>

        <!-- Product Listing -->
        <section class="listing-area">
            <h2 class="listing-title">Product Listing</h2>
            
            <div class="product-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="image-container">
                        
                    <div class="img-placeholder" style="width: 20%; height: 10%; border-radius: 10% 40% 20% 20%;"></div>
                    <img src="pot.jpg" alt="Hand-Thrown Vase">
                    </div>
                    <p class="product-name">Hand-Thrown Vase</p>
                    <p class="product-price">$120.00</p>
                    <span class="view-details">View details</span>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="image-container">
                        <div class="img-placeholder" style="width: 80%; height: 70%; border-radius: 20% 20% 50% 50%;"></div>
                    </div>
                    <p class="product-price">$90.00</p>
                    <span class="view-details">View details</span>
                </div>
            </div>
        </section>
    </main>

</body>
</html>
