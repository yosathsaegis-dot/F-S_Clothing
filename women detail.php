<?php 
session_start(); // Track the user session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pink Sleeveless tight Crop Top | F&S Clothing</title>
    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --gray-card: #e0e0e0;
            --footer-bg: #e8e8e8;
            --btn-purple: #E6E1F9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }

        /* --- HEADER --- */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: var(--white); position: sticky; top: 0; z-index: 1000;
        }
        .logo img { height: 45px; }
        .search-container { background: #f1f1f5; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; width: 300px; }
        .search-container input { border: none; background: transparent; outline: none; width: 100%; padding-left: 10px; }
        .nav-links a { text-decoration: none; color: var(--black); margin: 0 10px; font-weight: 500; font-size: 14px; }
        
        /* Dynamic User Styles */
        .user-info { font-size: 14px; font-weight: bold; color: var(--black); text-decoration: none; display: flex; align-items: center; gap: 5px; }
        .logout-link { font-size: 11px; color: red; text-decoration: none; }

        .nav-icons { display: flex; gap: 15px; align-items: center; }
        .nav-icons img { width: 24px; height: 24px; cursor: pointer; }

        .cart-wrapper { 
            position: relative; 
            display: flex; 
            align-items: center; 
            text-decoration: none;
        }
        
        #cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: bold;
            display: none; 
        }

        /* --- MAIN PRODUCT --- */
        .product-main { display: flex; padding: 60px 10%; gap: 60px; align-items: flex-start; }
        .product-img { flex: 1; max-width: 450px; }
        .product-img img { width: 100%; border-radius: 4px; }
        .product-info { flex: 1; }
        .product-info h1 { font-size: 24px; margin-bottom: 8px; }
        .product-price { font-size: 20px; font-weight: bold; margin-bottom: 25px; }
        .color-txt { font-size: 14px; color: #555; margin-bottom: 15px; }
        
        .size-header { font-size: 16px; font-weight: bold; margin-bottom: 15px; }
        .size-row { display: flex; gap: 10px; margin-bottom: 30px; }
        .size-box {
            background: #2d2d2d; color: white; padding: 10px 15px; 
            font-size: 12px; border-radius: 4px; border: none; cursor: pointer;
        }
        .size-box:hover { background: #000; }
        .add-cart { background: var(--btn-purple); border: none; padding: 12px 30px; border-radius: 5px; font-weight: bold; cursor: pointer; }

        /* --- RELATED PRODUCTS --- */
        .related-section { padding: 40px 10% 80px; }
        .related-section h2 { margin-bottom: 40px; font-size: 28px; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .p-card { background: var(--gray-card); padding: 15px; border-radius: 2px; text-decoration: none; color: inherit; }
        .p-card img { width: 100%; background: white; aspect-ratio: 1/1.2; object-fit: cover; margin-bottom: 15px; }
        .p-title { font-weight: bold; font-size: 14px; margin-bottom: 5px; min-height: 40px; }
        .p-price { font-weight: bold; font-size: 16px; }

        /* --- FOOTER --- */
        footer { background: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; }
        .f-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; }
        .f-col h4 { margin-bottom: 20px; font-size: 15px; }
        .f-col li, .f-col p { font-size: 13px; list-style: none; margin-bottom: 8px; color: #444; }
        .social-bar { background: black; padding: 10px; border-radius: 4px; width: fit-content; margin-top: 15px; }
        .social-bar img { height: 20px; display: block; }
        .copyright { text-align: center; border-top: 1px solid #bbb; padding-top: 20px; margin-top: 30px; font-size: 12px; }

        @media (max-width: 900px) {
            .product-main { flex-direction: column; align-items: center; text-align: center; }
            .size-row { justify-content: center; }
            .product-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="index.php"><img src="Images/Langing/logo.png" alt="F&S"></a></div>
        <div class="search-container">
            <input type="text" placeholder="Search products...">
        </div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="women.php">Women</a>
            <a href="men.php">Men</a>
            <a href="kids.php">Kids</a>
            <a href="#">Size Guide</a>
        </nav>
        <div class="nav-icons">
            <a href="cart.php" class="cart-wrapper">
                <img src="Images/Langing/cart.png" alt="Cart">
                <span id="cart-count">0</span>
            </a>
            <a href="checkout.php"><img src="Images/Langing/check out.png"></a>
            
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

    <main>
        <section class="product-main">
            <div class="product-img">
                <img src="wdpdimage/1 (2).png" alt="Pink Sleeveless tight Crop Top">
            </div>
            <div class="product-info">
                <h1>Pink Sleeveless tight Crop Top</h1> 
                <p class="product-price">LKR 895.00</p> 
                <p class="color-txt">COLOUR: Pink</p> 
                <h4 class="size-header">5 Sizes</h4> 
                <div class="size-row">
                    <button class="size-box">X Small</button>
                    <button class="size-box">Small</button>
                    <button class="size-box">Medium</button>
                    <button class="size-box">Large</button>
                    <button class="size-box">X Large</button>
                </div>
                <button class="add-cart">Add To Cart</button> 
            </div>
        </section>

        <section class="related-section">
            <h2>Related products</h2> 
            <div class="product-grid">
                <a href="#" class="p-card">
                    <img src="wdpdimage/2 (2).png">
                    <p class="p-title">Light Blue Contrast Trim Crop Top</p> <p class="p-price">LKR 1,795.00</p>
                </a>
                <a href="#" class="p-card">
                    <img src="wdpdimage/3 (2).png">
                    <p class="p-title">Women's Maroon Solid Crop top</p> <p class="p-price">LKR 1,595.00</p>
                </a>
                <a href="#" class="p-card">
                    <img src="wdpdimage/4 (2).png">
                    <p class="p-title">Women's Textured Knit Pink Crop Top</p> <p class="p-price">LKR 1,895.00</p>
                </a>
            </div>
        </section>
    </main>

    <footer>
        <div class="f-grid">
            <div class="f-col">
                <img src="ft/logo.png" width="120" style="margin-bottom:15px;">
                <p>Your destination for affordable and stylish fashion.</p> 
                <img src="ft/pay.png" width="200" style="margin-top:10px;">
            </div>
            <div class="f-col">
                <h4>Quick Links</h4>
                <li>About Us</li><li>Shop</li><li>Packages</li><li>Contact</li>
            </div>
            <div class="f-col">
                <h4>Support</h4>
                <li>FAQ</li><li>Shipping</li><li>Returns</li><li>Size Guide</li>
            </div>
            <div class="f-col">
                <h4>Contact Info</h4>
                <p>📞 +94 70 746 6664</p> <p>✉️ online@fsclothing.lk</p>
                <p>📍 135 S. De S. Jayasinghe Mawatha, Nugegoda.</p>
                <div class="social-bar"><img src="ft/socail.png"></div> 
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

    // 1. Handle Size Selection
    const sizeButtons = document.querySelectorAll('.size-box');
    let selectedSize = null;

    sizeButtons.forEach(button => {
        button.addEventListener('click', () => {
            sizeButtons.forEach(btn => btn.style.outline = "none");
            button.style.outline = "2px solid #000";
            selectedSize = button.innerText;
        });
    });

    // 2. Add to Cart Logic
    document.querySelector('.add-cart').addEventListener('click', () => {
        if (!selectedSize) {
            alert("Please select a size first.");
            return;
        }

        const product = {
            name: document.querySelector('h1').innerText,
            price: document.querySelector('.product-price').innerText,
            size: selectedSize,
            image: document.querySelector('.product-img img').src
        };

        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.push(product);
        localStorage.setItem('cart', JSON.stringify(cart));

        updateCartCounter(); // Instant refresh
        alert(`Success! ${product.name} (Size: ${product.size}) added to cart.`);
    });

    updateCartCounter(); // Initial load
</script>
</body>
</html>