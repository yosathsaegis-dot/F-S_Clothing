<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F&S Clothing - Official Store</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --black: #000000;
            --gray: #666666;
            --light-bg: #f5f5f5;
            --gold-accent: #d4af37;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { overflow-x: hidden; color: var(--black); }

        /* --- HEADER --- */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: #fff; position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid #eee;
        }
        .logo img { height: 45px; cursor: pointer; }
        .search-box { background: #f0f0f0; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; flex: 0 1 300px; margin: 0 20px; }
        .search-box input { border: none; background: transparent; outline: none; width: 100%; padding-left: 10px; }
        .nav-links { display: flex; gap: 20px; }
        .nav-links a { text-decoration: none; color: var(--black); font-weight: 600; font-size: 14px; }
        .icons { display: flex; gap: 15px; align-items: center; }
        .icons img { width: 24px; height: 24px; cursor: pointer; }

        /* --- HERO --- */
        .hero { position: relative; height: 80vh; width: 100%; display: flex; align-items: center; color: white; overflow: hidden; }
        .hero-banner-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -1; }
        .hero-content { padding: 0 5%; max-width: 650px; }
        .hero-content h1 { font-size: clamp(2.5rem, 5vw, 4rem); margin-bottom: 15px; line-height: 1.1; }
        .hero-content p { font-size: 1.1rem; line-height: 1.6; margin-bottom: 30px; opacity: 0.9; }
        .btn-black { background: black; color: white; padding: 15px 35px; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-black:hover { background: #333; }

        /* --- CATEGORIES & GRID --- */
        .section-container { padding: 60px 5%; }
        .section-title { font-size: 2rem; font-weight: 700; margin-bottom: 35px; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        
        .card { position: relative; text-decoration: none; color: inherit; }
        .card img { width: 100%; border-radius: 8px; transition: 0.3s; }
        .card-btn { position: absolute; bottom: 100px; left: 20px; background: white; border: none; padding: 10px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; }
        .card h3 { margin: 15px 0 5px; font-size: 1.25rem; }
        .card p { color: var(--gray); font-size: 0.95rem; line-height: 1.4; }

        /* --- REWARDS SECTION (Loyalty/Gift) --- */
        .rewards-bg { background-color: #f9f9f9; padding: 80px 5%; text-align: center; }
        .rewards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1200px; margin: 0 auto; }
        .reward-item img { width: 100%; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .reward-item h3 { font-size: 1.5rem; letter-spacing: 1px; margin-bottom: 10px; }
        .reward-item p { color: var(--gray); margin-bottom: 20px; max-width: 400px; margin-left: auto; margin-right: auto; }

        /* --- EXPERIENCE SECTION --- */
        .diff-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 40px; }
        .diff-grid img { width: 100%; border-radius: 5px; border: 1px solid #eee; }

        /* --- FOOTER --- */
        footer { background: #f1f1f1; padding: 60px 5% 20px; border-top: 1px solid #ddd; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.5fr; gap: 40px; margin-bottom: 40px; }
        footer h5 { margin-bottom: 20px; font-weight: 700; }
        footer ul { list-style: none; }
        footer ul li { margin-bottom: 10px; }
        footer ul li a { text-decoration: none; color: var(--black); font-size: 14px; }
        .contact-info p { display: flex; align-items: center; gap: 10px; font-size: 14px; margin-bottom: 12px; }
        .social-icons { display: flex; gap: 15px; margin-top: 20px; font-size: 1.2rem; }

        @media (max-width: 900px) {
            .footer-grid, .rewards-grid { grid-template-columns: 1fr; }
            .diff-grid { grid-template-columns: 1fr; }
            .nav-links, .search-box { display: none; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="index.php"><img src="Images/Langing/logo.png" alt="F&S Clothing"></a></div>
        <nav class="nav-links">
            <a href="women.php">Women</a>
            <a href="men.php">Men</a>
            <a href="kids.php">Kids</a>
            <a href="#">Size Guide</a>
        </nav>
        <div class="search-box">
            <input type="text" placeholder="Search products...">
        </div>
        <div class="icons">
            <a href="checkout.php"><img src="Images/Langing/check out.png" alt="Checkout"></a>
            <a href="cart.php" class="cart-wrapper">
                <img src="Images/Langing/cart.png" alt="Cart">
                <span id="cart-count">0</span>
            </a>
            <?php if(isset($_SESSION['username'])): ?>
                <div class="user-info">
                    <span>Hi, <?php echo $_SESSION['username']; ?></span>
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php"><img src="Images/Langing/User.png" alt="Login"></a>
            <?php endif; ?>
        </div>
    </header>

    <section class="hero">
        <img src="Images/Langing/hero.png" class="hero-banner-img" alt="Hero"> 
        <div class="hero-content">
            <h1>Wear It Like You Mean It</h1>
            <p>Thoughtfully designed for the rhythm of life — where every stitch balances modern simplicity and quiet confidence.</p>
            <button class="btn-black">Explore Collection</button>
        </div>
    </section>

    <section class="section-container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="grid-3">
            <div class="card">
                <img src="Images/Langing/w1.png" alt="Women">
                <button class="card-btn">Explore Women's Collection &rarr;</button>
                <h3>Effortless Style, Real Life</h3>
                <p>From workwear to weekend vibes—pieces that move with you.</p>
            </div>
            <div class="card">
                <img src="Images/Langing/m1.png" alt="Men"> 
                <button class="card-btn">Shop Men's Styles &rarr;</button>
                <h3>Essentials That Move With You</h3>
                <p>Clean cuts, soft fabrics, made for real life—not just photos.</p>
            </div>
            <div class="card">
                <img src="Images/Langing/k1.png" alt="Kids"> 
                <button class="card-btn">See Kids' Favorites &rarr;</button>
                <h3>Grow With Them, Play Hard</h3>
                <p>Clothes that grow with them—stylish, comfy, and built to last.</p>
            </div>
        </div>
    </section>

    <section class="rewards-bg">
        <div class="rewards-grid">
            <div class="reward-item">
                <img src="Images/Langing/loya.jpeg" alt="Loyalty Card">
                <h3>LOYALTY</h3>
                <p>Discover unbeatable deals and exclusive steals with our irresistible offers. Savings that speak louder than words!</p>
                <button class="btn-black">Check It Out</button>
            </div>
            <div class="reward-item">
                <img src="Images/Langing/gift ban.jpeg" alt="Gift Card">
                <h3>GIFT CARDS</h3>
                <p>Gift joy with our versatile gift cards, the perfect present for every occasion. Share the love, one card at a time!</p>
                <button class="btn-black">Check It Out</button>
            </div>
        </div>
    </section>

    <section class="section-container text-center">
        <h2 class="section-title">Experience the Difference</h2>
        <div class="diff-grid">
            <img src="Images/Langing/fre de.png" alt="Free Delivery">
            <img src="Images/Langing/card banner.png" alt="Secure Payment">
            <img src="Images/Langing/packa.png" alt="Premium Packages">
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <img src="ft/logo.png" alt="F&S Clothing" width="140" style="margin-bottom:15px;">
                <p style="font-size:14px; color:var(--gray); margin-bottom:20px;">Your destination for affordable and stylish fashion.</p>
                <img src="ft/pay.png" alt="Payment Methods" height="25">
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="packages.php">Packages</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Support</h5>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Shipping</a></li>
                    <li><a href="#">Size Guide</a></li>
                </ul>
            </div>
            <div class="contact-info">
                <h5>Contact Info</h5>
                <p><i class="bi bi-telephone"></i> +94 70 746 6664</p>
                <p><i class="bi bi-envelope"></i> online@fsclothing.lk</p>
                <p><i class="bi bi-geo-alt"></i> 135 S. De S. Jayasinghe Mawatha, Nugegoda.</p>
                <div class="footer-col">
                <img src="ft/socail.png">
            </div>
            </div>
        </div>
        <hr style="border:0; border-top:1px solid #ccc;">
        <p style="text-align:center; padding-top:20px; font-size:12px; color:var(--gray);">© 2025 F&S Clothing. All rights reserved.</p>
    </footer>

    <script>
        function updateCartCounter() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const counter = document.getElementById('cart-count');
            if (counter) {
                counter.innerText = cart.length;
                counter.style.display = cart.length > 0 ? "block" : "none";
            }
        }
        updateCartCounter();
    </script>
</body>
</html>