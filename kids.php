<?php 
session_start(); // Start session to track logged-in users
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids' Shop | F&S Clothing</title>
    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --gray-card: #e0e0e0;
            --footer-bg: #e8e8e8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }

        /* Navigation Bar */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: var(--white); position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid #eee;
        }
        .logo img { height: 45px; }
        .search-box { background: #f1f1f1; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; width: 300px; }
        .search-box input { border: none; background: transparent; outline: none; width: 100%; padding-left: 10px; }
        .nav-links a { text-decoration: none; color: var(--black); margin: 0 10px; font-weight: 600; font-size: 14px; }
        
        /* Dynamic User Styles */
        .user-info { font-size: 14px; font-weight: bold; color: var(--black); text-decoration: none; display: flex; align-items: center; gap: 5px; }
        .logout-link { font-size: 11px; color: red; text-decoration: none; }

        .nav-icons { display: flex; gap: 15px; align-items: center; }
        .nav-icons img { width: 26px; height: 26px; cursor: pointer; }

        .cart-wrapper { 
            position: relative; 
            display: flex; 
            align-items: center; 
            text-decoration: none;
        }
        
        #cart-count {
            position: absolute; top: -8px; right: -8px; background: red; color: white;
            border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; display: none; 
        }

        /* Filters */
        .filter-nav { display: flex; justify-content: center; gap: 10px; padding: 30px 5%; flex-wrap: wrap; }
        .filter-btn { background: #333; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 12px; }

        /* Grid Layout */
        .container { padding: 0 5% 60px; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product-card { background: var(--gray-card); padding: 15px; border-radius: 2px; display: flex; flex-direction: column; }
        .image-container { background: white; width: 100%; aspect-ratio: 1/1.1; margin-bottom: 12px; overflow: hidden; }
        .image-container img { width: 100%; height: 100%; object-fit: cover; }
        .title { font-weight: bold; font-size: 0.9rem; color: var(--black); margin-bottom: 5px; height: 38px; overflow: hidden; }
        .price { font-weight: bold; font-size: 1rem; color: var(--black); }

        /* Footer Section */
        footer { background: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; }
        .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .footer-logo img { width: 140px; margin-bottom: 15px; }
        .footer-desc { font-size: 14px; line-height: 1.4; margin-bottom: 20px; }
        .pay-strip img { width: 220px; }
        .footer-col h4 { margin-bottom: 20px; font-size: 15px; text-transform: uppercase; }
        .footer-col p, .footer-col li { font-size: 14px; margin-bottom: 10px; list-style: none; color: #444; }
        .social-strip { background: black; padding: 10px; border-radius: 4px; width: fit-content; margin-top: 15px; }
        .social-strip img { height: 22px; display: block; }
        .copyright { text-align: center; border-top: 1px solid #bbb; padding-top: 20px; font-size: 13px; color: #555; }

        @media (max-width: 900px) { .product-grid { grid-template-columns: repeat(2, 1fr); } .footer-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 600px) { .product-grid { grid-template-columns: 1fr; } .nav-links, .search-box { display: none; } }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <a href="index.php"><img src="Images/Langing/logo.png" alt="F&S Clothing"></a>
        </div> 
        <div class="search-box"><input type="text" placeholder="Search products..."></div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="women.php">Women</a>
            <a href="men.php">Men</a>
            <a href="#">Size Guide</a>
        </nav>
        <div class="nav-icons">
            <a href="cart.php" class="cart-wrapper">
                <img src="Images/Langing/cart.png" alt="Cart">
                <span id="cart-count">0</span>
            </a>
            <a href="checkout.php"><img src="Images/Langing/check out.png" alt="Checkout"></a>
            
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

    <div class="filter-nav">
        <button class="filter-btn">Boys</button>
        <button class="filter-btn">Girls</button>
        <button class="filter-btn">Toys</button>
        <button class="filter-btn">Footwear</button>
        <button class="filter-btn">Accessory</button>
    </div>

    <main class="container">
        <div class="product-grid">
            <div class="product-card">
                <a href="boy-detail.php" style="text-decoration: none; color: inherit;">
                    <div class="image-container"><img src="kpdimage/1 (1).png"></div>
                    <h3 class="title">TOM DAVID Boys T-Shirt Navy Blue</h3>
                </a>
                <p class="price">LKR 1,290.00</p>
            </div>
            
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (2).png"></div><p class="title">TOM DAVID Boys T-Shirt Black</p><p class="price">LKR 1,290.00</p></div>             
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (3).png"></div><p class="title">TOM DAVID Polo Collar Plain Boys T-Shirt</p><p class="price">LKR 2,350.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (4).png"></div><p class="title">NOLIMIT COSMIC GRUNGE Girls Long Sleeve Purple</p><p class="price">LKR 2,290.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (5).png"></div><p class="title">WARNER BROS Girls Oversized T-Shirt Black</p><p class="price">LKR 2,490.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (6).png"></div><p class="title">WARNER BROS Girls Oversized T-Shirt White</p><p class="price">LKR 2,290.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (7).png"></div><p class="title">Laser Tracking Watches</p><p class="price">LKR 10,990.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (8).png"></div><p class="title">Water Gun 6+</p><p class="price">LKR 4,990.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (9).png"></div><p class="title">Sensor Heli</p><p class="price">LKR 2,990.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (10).png"></div><p class="title">Fashion Doll 3+</p><p class="price">LKR 5,990.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (11).png"></div><p class="title">Vtech Lullaby Teddy Projector Pink</p><p class="price">Rs. 12,200.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (12).png"></div><p class="title">LEGO Friends Magical Caravan</p><p class="price">Rs. 37,900.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (13).png"></div><p class="title">Labubu Nursery Back Pack Assorted</p><p class="price">LKR 2,490.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (14).png"></div><p class="title">Super Man Nursery Back Pack</p><p class="price">LKR 1,790.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (15).png"></div><p class="title">Double Shoulder School Bag / Backpack</p><p class="price">LKR 4,690.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (16).png"></div><p class="title">Boy's Transparent electronic Digital Sports watch</p><p class="price">LKR 2,990.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (17).png"></div><p class="title">Large Capacity Jumbo Pencil Box</p><p class="price">LKR 1,500.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (18).png"></div><p class="title">Pencil Case</p><p class="price">LKR 1,495.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (19).png"></div><p class="title">Velocity Sport Pro Shoe</p><p class="price">LKR 6,295.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (20).png"></div><p class="title">Urban Active Sneaker</p><p class="price">LKR 5,990.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (21).png"></div><p class="title">White & Blue Chunky Urban Active Sneaker</p><p class="price">LKR 6,295.00</p></div>

            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (22).png"></div><p class="title">Barbie Slide Covered Slippers Pink</p><p class="price">LKR 1,750.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (23).png"></div><p class="title">Women's Sports Running Shoe Pink</p><p class="price">LKR 7,795.00</p></div>
            <div class="product-card"><div class="image-container"><img src="kpdimage/1 (24).png"></div><p class="title">Women's New Thick-Soled Dad Shoes</p><p class="price">LKR 11,895.00</p></div>
        </div>
    </main>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-logo"><img src="ft/logo.png"></div>
                <p class="footer-desc">Your destination for affordable and stylish fashion.</p>
                <div class="pay-strip"><img src="ft/pay.png"></div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <li>About Us</li><li>Shop</li><li>Packages</li><li>Contact</li>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <li>FAQ</li><li>Shipping</li><li>Returns</li><li>Size Guide</li>
            </div>
            <div class="footer-col">
                <h4>Contact Info</h4>
                <p>📞 +94 70 746 6664</p>
                <p>✉️ online@fsclothing.lk</p>
                <p>📍 135 S. De S. Jayasinghe Mawatha, Nugegoda.</p>
                <div class="social-strip"><img src="ft/socail.png"></div>
            </div>
        </div>
        <p class="copyright">© 2025 F&S Clothing. All rights reserved.</p>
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