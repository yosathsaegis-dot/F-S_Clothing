<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oversized Fit Black Textured Tee | F&S Clothing</title>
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .logo img { height: 45px; }
        .search-container { background: #f1f1f5; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; width: 300px; }
        .search-container input { border: none; background: transparent; outline: none; width: 100%; padding-left: 10px; }
        .nav-links a { text-decoration: none; color: var(--black); margin: 0 10px; font-weight: 500; font-size: 14px; }
        
        /* Updated Cart Icon with Bubble */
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
            display: none; /* Hidden by default, shown via JS */
        }

        /* --- MAIN PRODUCT --- */
        .product-main { display: flex; padding: 60px 10%; gap: 60px; align-items: flex-start; }
        .product-img { flex: 1; max-width: 450px; }
        .product-img img { width: 100%; border-radius: 4px; }
        .product-info { flex: 1; }
        .product-info h1 { font-size: 22px; margin-bottom: 8px; line-height: 1.3; }
        .product-price { font-size: 20px; font-weight: bold; margin-bottom: 25px; }
        .color-txt { font-size: 14px; color: #555; margin-bottom: 15px; }
        
        .size-header { font-size: 16px; font-weight: bold; margin-bottom: 15px; }
        .size-row { display: flex; gap: 10px; margin-bottom: 30px; }
        .size-box {
            background: #2d2d2d; color: white; padding: 10px 15px; 
            font-size: 12px; border-radius: 4px; border: none; cursor: pointer;
            transition: 0.2s;
        }
        .size-box:hover { background: #000; }
        .size-box.selected { outline: 2px solid #000; outline-offset: 2px; background: #000; }

        .add-cart { 
            background: var(--btn-purple); border: none; padding: 15px 40px; 
            border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .add-cart:hover { background: #dcd4f5; transform: translateY(-2px); }

        /* --- RELATED PRODUCTS --- */
        .related-section { padding: 40px 10% 80px; border-top: 1px solid #eee; }
        .related-section h2 { margin-bottom: 40px; font-size: 24px; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .p-card { background: var(--gray-card); padding: 15px; border-radius: 2px; text-decoration: none; color: inherit; transition: 0.3s; }
        .p-card:hover { transform: translateY(-5px); }
        .p-card img { width: 100%; background: white; aspect-ratio: 1/1.2; object-fit: cover; margin-bottom: 15px; }
        .p-title { font-weight: bold; font-size: 14px; margin-bottom: 5px; min-height: 40px; }
        .p-price { font-weight: bold; font-size: 16px; }

        /* --- FOOTER --- */
        footer { background: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; margin-top: 40px; }
        .f-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; }
        .f-col h4 { margin-bottom: 20px; font-size: 15px; }
        .f-col li, .f-col p { font-size: 13px; list-style: none; margin-bottom: 8px; color: #444; }

        @media (max-width: 900px) {
            .product-main { flex-direction: column; align-items: center; text-align: center; }
            .size-row { justify-content: center; flex-wrap: wrap; }
            .product-grid { grid-template-columns: 1fr; }
            .f-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="index.html"><img src="Images/Langing/logo.png" alt="F&S"></a></div>
        <div class="search-container">
            <input type="text" placeholder="Search products...">
        </div>
        <nav class="nav-links">
            <a href="index.html">Home</a>
            <a href="women.html">Women</a>
            <a href="men.html">Men</a>
            <a href="kids.html">Kids</a>
            <a href="#">Size Guide</a>
        </nav>
        <div class="nav-icons">
            <a href="cart.html" class="cart-wrapper">
                <img src="Images/Langing/cart.png" alt="Cart">
                <span id="cart-count">0</span>
            </a>
            <img src="Images/Langing/check out.png">
            <img src="Images/Langing/User.png">
        </div>
    </header>

    <main>
        <section class="product-main">
            <div class="product-img">
                <img src="mdpdimage/1 (2).png" alt="Oversized Fit Black Textured Tee">
            </div>
            <div class="product-info">
                <h1>Oversized Fit Black Textured Tee | Geometric Diamond Weave</h1> 
                <p class="product-price">LKR 3,595.00</p> 
                <p class="color-txt">COLOUR: Black</p> 
                <h4 class="size-header">Select Size</h4> 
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
                    <img src="mdpdimage/2 (2).png">
                    <p class="p-title">Men's Navy Blue Textured T-Shirt with Chest Logo Patch</p> 
                    <p class="p-price">LKR 1,995.00</p> 
                </a>
                <a href="#" class="p-card">
                    <img src="mdpdimage/3 (2).png">
                    <p class="p-title">White Graphic T-Shirt with Traditional Asian Demon Art</p> 
                    <p class="p-price">LKR 2,695.00</p> 
                </a>
                <a href="#" class="p-card">
                    <img src="mdpdimage/4 (2).png">
                    <p class="p-title">Men's Navy Blue Textured T-Shirt with Chest Logo Patch</p> 
                    <p class="p-price">LKR 1,995.00</p> 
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
                <p>📞 +94 70 746 6664</p>
                <p>✉️ online@fsclothing.lk</p>
                <p>📍 135 S. De S. Jayasinghe Mawatha, Nugegoda.</p>
                <div class="social-bar"><img src="ft/socail.png"></div>
            </div>
        </div>
    </footer>

<script>
    // 1. Function to update Cart Counter UI
    function updateCartCounter() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const counter = document.getElementById('cart-count');
        if (counter) {
            counter.innerText = cart.length;
            // Only show red bubble if cart is not empty
            counter.style.display = cart.length > 0 ? "block" : "none";
        }
    }

    // 2. Handle Size Selection
    const sizeButtons = document.querySelectorAll('.size-box');
    let selectedSize = null;

    sizeButtons.forEach(button => {
        button.addEventListener('click', () => {
            sizeButtons.forEach(btn => btn.classList.remove('selected'));
            button.classList.add('selected');
            selectedSize = button.innerText;
        });
    });

    // 3. Add to Cart Logic
    document.querySelector('.add-cart').addEventListener('click', () => {
        if (!selectedSize) {
            alert("Please select a size first!");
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

        // Update the counter immediately
        updateCartCounter();

        alert(`Success! ${product.name} (Size: ${product.size}) added to cart.`);
    });

    // Run on load to set initial counter
    updateCartCounter();
</script>
</body>
</html>