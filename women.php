<?php 
session_start(); // Track the user session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Collection | F&S Clothing</title>
    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --gray-bg: #d9d9d9;
            --footer-bg: #f2f2f2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }

        /* --- NAVBAR --- */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: var(--white); border-bottom: 1px solid #eee;
            position: sticky; top: 0; z-index: 1000;
        }

        .logo img { height: 45px; }
        .search-bar { background: #f0f0f5; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; width: 300px; }
        .search-bar input { border: none; background: transparent; outline: none; width: 100%; padding-left: 10px; }
        .nav-links a { text-decoration: none; color: var(--black); margin: 0 10px; font-weight: 600; font-size: 14px; }

        /* User and Logout Styles */
        .user-info { font-size: 14px; font-weight: bold; color: var(--black); text-decoration: none; display: flex; align-items: center; gap: 5px; }
        .logout-link { font-size: 11px; color: red; text-decoration: none; }

        .nav-icons { display: flex; gap: 15px; align-items: center; }
        .nav-icons img { width: 25px; height: 25px; cursor: pointer; }

        .cart-wrapper { position: relative; display: flex; align-items: center; text-decoration: none; }
        #cart-count {
            position: absolute; top: -8px; right: -8px; background: red; color: white;
            border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; display: none; 
        }

        /* --- FILTERS --- */
        .filter-section { display: flex; justify-content: center; gap: 10px; padding: 30px 5%; flex-wrap: wrap; }
        .filter-btn { background: #333; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; }

        /* --- PRODUCT GRID --- */
        .shop-container { padding: 0 5% 50px; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product-card { background: var(--gray-bg); padding: 15px; border-radius: 4px; display: flex; flex-direction: column; }
        .img-box { background: white; width: 100%; aspect-ratio: 1/1.1; margin-bottom: 15px; overflow: hidden; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; }
        .product-title { font-weight: bold; font-size: 0.95rem; margin-bottom: 5px; height: 40px; }
        .product-price { font-weight: bold; font-size: 1rem; }

        /* --- FOOTER --- */
        footer { background-color: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; }
        .footer-content { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 30px; }
        .footer-logo img { width: 150px; margin-bottom: 15px; }
        .payment-methods img { width: 220px; margin-top: 15px; }
        .footer-col h4 { margin-bottom: 20px; font-size: 16px; text-transform: uppercase; }
        .footer-col p, .footer-col li { font-size: 14px; color: #444; margin-bottom: 10px; list-style: none; }
        .copyright { text-align: center; border-top: 1px solid #ccc; padding-top: 20px; font-size: 13px; color: #666; }

        @media (max-width: 900px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-content { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .product-grid { grid-template-columns: 1fr; }
            .nav-links, .search-bar { display: none; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <a href="index.php"><img src="Images/Langing/logo.png" alt="F&S Clothing"></a>
        </div>        
        <div class="search-bar"><input type="text" placeholder="Search products..."></div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="men.php">Men</a>
            <a href="kids.php">Kids</a>
            <a href="#">Size Guide</a>
        </nav>
        <div class="nav-icons">
            <a href="cart.php" class="cart-wrapper">
                <img src="Images/Langing/cart.png" alt="Cart">
                <span id="cart-count">0</span>
            </a>
            <a href="checkout.php"><img src="Images/Langing/check out.png" alt="Box"></a>
            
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

    <div class="filter-section">
        <button class="filter-btn">Crop Top</button>
        <button class="filter-btn">Dresses</button>
        <button class="filter-btn">T Shirt</button>
        <button class="filter-btn">Frocks</button>
        <button class="filter-btn">Accessory</button>
    </div>

    <main class="shop-container">
        <div class="product-grid">
            
            <div class="product-card">
                <a href="women detail.php" style="text-decoration: none; color: inherit;">
                    <div class="img-box"><img src="wpgimage/1.png" alt="Pink Crop Top"></div>
                    <h3 class="product-title">Relaxed Fit Round-Neck Top</h3>
                </a>
                <p class="product-price">LKR 1,395.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/2.png"></div>
                <h3 class="product-title">Black "Tee Love" Cropped Top</h3>
                <p class="product-price">LKR 1,995.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/3.png"></div>
                <h3 class="product-title">Women's Maroon Solid Crop Top</h3>
                <p class="product-price">LKR 1,595.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/4.png"></div>
                <h3 class="product-title">Sweetheart Sheath Pleated Dress</h3>
                <p class="product-price">LKR 8,995.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/5.png"></div>
                <h3 class="product-title">Black Glitter Cowl Neck Midi Dress</h3>
                <p class="product-price">LKR 5,395.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/6.png"></div>
                <h3 class="product-title">Navy Blue Cowl Neck Corset Dress</h3>
                <p class="product-price">LKR 9,995.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/7.png"></div>
                <h3 class="product-title">Textured Top Round Neck</h3>
                <p class="product-price">LKR 1,795.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/8.png"></div>
                <h3 class="product-title">Exclusive Unisex Black Car T-Shirt</h3>
                <p class="product-price">LKR 3,500.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/9.png"></div>
                <h3 class="product-title">Women's Black Labubu Oversize Tshirt</h3>
                <p class="product-price">LKR 2,495.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/10.png"></div>
                <h3 class="product-title">Ladies Grey Chunky Fashion Sneakers</h3>
                <p class="product-price">LKR 6,295.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/11.png"></div>
                <h3 class="product-title">DEEDAT Women's Hyper Slide Pink</h3>
                <p class="product-price">LKR 5,990.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/12.png"></div>
                <h3 class="product-title">White & Brown Chunky Sneakers</h3>
                <p class="product-price">LKR 6,295.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/13.png"></div>
                <h3 class="product-title">Elegant Black Pebble Handbag</h3>
                <p class="product-price">LKR 4,895.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/14.png"></div>
                <h3 class="product-title">Trendy Small Handbag Gold Chain</h3>
                <p class="product-price">LKR 1,795.00</p>
            </div>

            <div class="product-card">
                <div class="img-box"><img src="wpgimage/15.png"></div>
                <h3 class="product-title">Daisy Straw Embellishments Handbag</h3>
                <p class="product-price">LKR 3,895.00</p>
            </div>

        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <div class="footer-logo"><img src="ft/logo.png"></div>
                <p>Your destination for affordable and stylish fashion.</p>
                <div class="payment-methods"><img src="ft/pay.png"></div>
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
                <img src="ft/socail.png">
            </div>
        </div>
        <div class="copyright">© 2025 F&S Clothing. All rights reserved.</div>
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