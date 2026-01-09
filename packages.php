<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothing Packages - F&S Clothing</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --black: #000;
            --gray-text: #333;
            --card-bg: #D9D9D9; /* Matching the gray box in your SS */
            --btn-purple: #EBE5F9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff; color: var(--black); }

        .container { width: 90%; max-width: 1200px; margin: 0 auto; }

        /* Header Style from image_7f7bb1.png */
        .pkg-main-header { padding: 40px 0; }
        .pkg-main-header h1 { font-family: 'Times New Roman', serif; font-size: 2.5rem; margin-bottom: 20px; }

        /* Package Section Styling */
        .package-block { margin-bottom: 60px; }
        .package-title { font-family: 'Times New Roman', serif; font-size: 1.4rem; font-weight: 500; margin-bottom: 15px; }
        
        /* Bullet Info from your SS */
        .package-info { display: flex; gap: 25px; list-style: none; font-weight: 800; font-size: 0.9rem; margin-bottom: 20px; }
        .package-info li::before { content: "• "; }

        /* Grid System matching image_7f0b2e.png */
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
            gap: 15px; 
            margin-bottom: 25px;
        }

        /* Product Card Style from image_7f080d.png */
        .product-card { background-color: var(--card-bg); padding: 15px; border-radius: 2px; text-align: left; }
        .product-card img { width: 100%; background: #fff; margin-bottom: 12px; }
        .product-name { font-size: 0.85rem; font-weight: 800; line-height: 1.2; min-height: 35px; margin-bottom: 5px; }
        .product-price { font-size: 0.9rem; font-weight: 800; }

        /* Delivery/Gift Card Badges */
        .badge-card { background: none; padding: 0; }
        .badge-card img { width: 100%; border: 1px solid #eee; border-radius: 4px; }

        /* Buttons matching image_7f7c0d.png */
        .button-group { display: flex; gap: 12px; }
        .btn-pkg { 
            background: var(--btn-purple); 
            color: #444; 
            border: none; 
            padding: 10px 25px; 
            border-radius: 6px; 
            font-weight: 600; 
            font-size: 0.85rem; 
            cursor: pointer;
        }

        /* Footer from footer (1).png */
        footer { background-color: #D9D9D9; padding: 50px 0 20px; margin-top: 80px; }
        .footer-content { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.5fr; gap: 30px; }
        .footer-logo img { height: 60px; margin-bottom: 15px; }
        .footer-text { font-size: 0.85rem; line-height: 1.4; margin-bottom: 20px; }
        .footer-col h5 { margin-bottom: 15px; font-weight: 700; }
        .footer-links { list-style: none; font-size: 0.85rem; line-height: 2; }
        .contact-item { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; margin-bottom: 10px; }
        .social-icons { display: flex; gap: 15px; background: #000; padding: 10px; border-radius: 4px; width: fit-content; margin-top: 15px; }
        .social-icons i { color: #fff; font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="container">
    <header class="pkg-main-header">
        <h1>Clothing Packages</h1>
    </header>

    <section class="package-block">
        <h2 class="package-title">Basic Clothing Package</h2>
        <ul class="package-info">
            <li>2 Casual wear items</li>
            <li>1 Accessory</li>
            <li>Standard delivery only</li>
        </ul>
        <div class="product-grid">
            <div class="product-card">
                <img src="paim/1 (2).png" alt="Tropic Burst">
                <div class="product-name">Tropic Burst Unisex Shirt</div>
                <div class="product-price">LKR 3,320.00</div>
            </div>
            <div class="product-card">
                <img src="paim/2 (2).png" alt="Slim Fit Jeans">
                <div class="product-name">Unisex Super Slim Fit Jeans Grey</div>
                <div class="product-price">LKR 3,990.00</div>
            </div>
            <div class="product-card">
                <img src="paim/3 (2).png" alt="Embroidery Cap">
                <div class="product-name">Men's Embroidery Cap</div>
                <div class="product-price">LKR 1,290.00</div>
            </div>
            <div class="badge-card"><img src="Images/Banners/std-delivery-500.png" alt="Standard Delivery"></div>
        </div>
        <div class="button-group">
            <button class="btn-pkg">Add To Cart</button>
            <button class="btn-pkg">Buy Now</button>
        </div>
    </section>

    <section class="package-block">
        <h2 class="package-title">Standard Clothing Package</h2>
        <ul class="package-info">
            <li>3 Casual wear items</li>
            <li>1 Accessory</li>
            <li>Standard and express delivery</li>
        </ul>
        <div class="product-grid">
            <div class="product-card"><img src="p1.png"><div class="product-name">Tropic Burst Shirt</div><div class="product-price">LKR 3,320.00</div></div>
            <div class="product-card"><img src="p2.png"><div class="product-name">Slim Fit Jeans Grey</div><div class="product-price">LKR 3,990.00</div></div>
            <div class="product-card"><img src="p3.png"><div class="product-name">Unisex Outdoor Mountaineering Jacket</div><div class="product-price">LKR 7,795.00</div></div>
            <div class="product-card"><img src="p4.png"><div class="product-name">Elegant Black Pebble Handbag</div><div class="product-price">LKR 4,895.00</div></div>
            <div class="badge-card"><img src="Images/Banners/std-delivery-500.png"></div>
            <div class="badge-card"><img src="Images/Banners/exp-delivery-1500.png"></div>
        </div>
        <div class="button-group">
            <button class="btn-pkg">Add To Cart</button>
            <button class="btn-pkg">Buy Now</button>
        </div>
    </section>

    <section class="package-block">
        <h2 class="package-title">Deluxe clothing package</h2>
        <ul class="package-info">
            <li>5 Casual wear items</li>
            <li>2 Accessory</li>
            <li>Priority Delivery + Gift Packaging</li>
        </ul>
        <div class="product-grid">
            <div class="product-card"><img src="d1.png"><div class="product-name">Tropic Burst Shirt</div><div class="product-price">LKR 3,320.00</div></div>
            <div class="product-card"><img src="d2.png"><div class="product-name">Slim Fit Jeans Grey</div><div class="product-price">LKR 3,990.00</div></div>
            <div class="product-card"><img src="d3.png"><div class="product-name">Outdoor Jacket</div><div class="product-price">LKR 7,795.00</div></div>
            <div class="product-card"><img src="d4.png"><div class="product-name">TOM DAVID Boys T-Shirt</div><div class="product-price">LKR 1,290.00</div></div>
            <div class="product-card"><img src="d5.png"><div class="product-name">NOLIMIT COSMIC Long Sleeve</div><div class="product-price">LKR 2,290.00</div></div>
            <div class="product-card"><img src="d6.png"><div class="product-name">Pebble Handbag</div><div class="product-price">LKR 4,895.00</div></div>
            <div class="product-card"><img src="d7.png"><div class="product-name">Genuine Leather Wallet</div><div class="product-price">LKR 3,990.00</div></div>
            <div class="badge-card"><img src="Images/Banners/exp-delivery-1500.png"></div>
            <div class="badge-card"><img src="Images/Banners/gift-card-2000.png"></div>
        </div>
        <div class="button-group">
            <button class="btn-pkg">Add To Cart</button>
            <button class="btn-pkg">Buy Now</button>
        </div>
    </section>
</div>

<footer>
    <div class="container footer-content">
        <div class="footer-col">
            <div class="footer-logo"><img src="Images/Langing/logo.png" alt="Logo"></div>
            <p class="footer-text">Your destination for affordable and stylish fashion.</p>
            <img src="Images/Langing/payments.png" alt="Payment Methods" style="height:25px;">
        </div>
        <div class="footer-col">
            <h5>Quick Links</h5>
            <ul class="footer-links">
                <li>About Us</li>
                <li>Shop</li>
                <li>Packages</li>
                <li>Contact</li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Support</h5>
            <ul class="footer-links">
                <li>FAQ</li>
                <li>Shipping</li>
                <li>Returns</li>
                <li>Size Guide</li>
            </ul>
        </div>
        <div class="footer-col">
            <h5>Contact Info</h5>
            <div class="contact-item"><i class="bi bi-telephone"></i> +94 70 746 6664</div>
            <div class="contact-item"><i class="bi bi-envelope"></i> online@fsclothing.lk</div>
            <div class="contact-item"><i class="bi bi-geo-alt"></i> 135 S. De S. Jayasinghe Mawatha, Nugegoda.</div>
            <div class="social-icons">
                <i class="bi bi-facebook"></i>
                <i class="bi bi-instagram"></i>
                <i class="bi bi-whatsapp"></i>
                <i class="bi bi-tiktok"></i>
            </div>
        </div>
    </div>
    <div style="text-align:center; padding-top:30px; font-size: 0.8rem; border-top: 1px solid #ccc; margin-top: 30px;">
        © 2025 F&S Clothing. All rights reserved.
    </div>
</footer>

</body>
</html>