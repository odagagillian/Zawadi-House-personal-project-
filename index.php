<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zawadi House | The Art of Giving</title>
   
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400&display=swap" rel="stylesheet">
    <style>
      /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    line-height: 1.6;
    color: #fff;
    background-color: #1a0f08; /* Deep brown fallback */
}

h1, h2, .logo {
    font-family: 'Playfair Display', serif;
    font-weight: 400;
}

/* Hero Section with Pattern Background */
.hero {
    background: linear-gradient(rgba(44, 24, 9, 0.8), rgba(44, 24, 9, 0.8)), 
                url('https://www.transparenttextures.com/patterns/az-subtle.png'), /* Pattern Overlay */
                #3d2516; 
    background-size: cover, 400px, cover;
    padding: 40px 10% 80px;
    min-height: 80vh;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 60px;
}

.logo {
    font-size: 2.5rem;
    color: #d4b483;
    line-height: 0.9;
}

.nav-links {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 25px;
}

.nav-links a {
    text-decoration: none;
    color: #fff;
    font-size: 0.9rem;
}

.btn-outline {
    border: 1px solid #d4b483;
    padding: 8px 18px;
    border-radius: 4px;
}

/* Hero Content */
.hero-content {
    max-width: 850px;
    margin-top: 40px;
}

.hero-content h1 {
    font-size: 4rem;
    margin-bottom: 20px;
    line-height: 1.1;
}

.hero-content p {
    font-size: 1.4rem;
    color: #e0d5c5;
    max-width: 600px;
}

/* Services Section */
.services {
    background-color: #1a0f08;
    padding: 0;
}

.services-container {
    display: flex;
    align-items: center;
}

.services .image-box {
    flex: 1;
}

.services .image-box img {
    width: 100%;
    display: block;
    filter: brightness(0.7);
}

.services .text-box {
    flex: 1;
    padding: 80px;
}

.services h2 {
    font-size: 3rem;
    margin-bottom: 20px;
}

.services p {
    font-size: 1.2rem;
    margin-bottom: 30px;
}

.btn-primary {
    display: inline-block;
    background-color: #c58e4b;
    color: #1a0f08;
    text-decoration: none;
    padding: 12px 40px;
    font-size: 1.2rem;
    border-radius: 4px;
    font-family: 'Playfair Display', serif;
}

/* Our Story Section */
.story {
    background-color: #f2e6d5;
    color: #1a0f08;
    padding: 80px 10%;
}

.story-container {
    display: flex;
    gap: 60px;
    align-items: center;
}

.story-text {
    flex: 1;
}

.story-text h2 {
    font-size: 3.5rem;
    margin-bottom: 20px;
}

.story-text p {
    font-size: 1.2rem;
    max-width: 450px;
}

.story-image {
    flex: 1;
}

.story-image img {
    width: 100%;
    border-radius: 2px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .services-container, .story-container {
        flex-direction: column;
    }
    .hero-content h1 {
        font-size: 2.5rem;
    }
    .nav-links {
        display: none; /* Hide for mobile simplification */
    }
}
    </style>
</head>
<body>

    <header class="hero">
        <nav class="navbar">
            <div class="logo">Zawadi<br>House</div>
            <ul class="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="login.php" class="btn-outline">Login </a></li>
                <li><a href="register.php" class="btn-outline">Join Us</a></li>
                <li><div class="menu-icon"><span></span><span></span><span></span></div></li>
            </ul>
        </nav>

        <div class="hero-content">
            <h1>The Art of Giving and Beauty in Old and African</h1>
            <p>Unique gifts, antiques and handcrafted treasures that tell a story.</p>
        </div>
    </header>

    <section class="services">
        <div class="services-container">
            <div class="image-box">
                <img src="pot.jpg" alt="African Pottery">
            </div>
            <div class="text-box">
                <h2>Services</h2>
                <p> Ceramics, textiles, jewelry and collectibles.</p>
                <a href="#" class="btn-primary">Shop Here</a>
            </div>
        </div>
    </section>

    <section class="story">
        <div class="story-container">
            <div class="story-text">
                <h2>Our Story</h2>
                From the Swahili name <strong>Zawadi</strong> meaning “gift”, Zawadi House
        is a family-based business born from a love for culture, heritage, and
        meaningful gift-giving.
      </p>

      <p>
        Started from our home in Kenya, we are motivated by the desire to bring
        joy and warmth to every gift-giving moment. Our shop focuses not only on
        the art of giving but also on the beauty found in antiques, artifacts,
        and rare collectibles passed down from family archives.
      </p>

      <p>
        We proudly offer pots, jewelry, lesos, shukas, African pattern materials,
        and carefully selected antiques that tell a story. Each item reflects
        craftsmanship, history, and culture — made to add character and soul
        to your home.
      </p>
            </div>
            <div class="story-image">
                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=800&q=80" alt="Gift Box">
            </div>
        </div>
    </section>

</body>
</html>