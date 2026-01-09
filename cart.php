<?php 
session_start(); // Track the user session for the header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | F&S Clothing</title>
    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --gray-bg: #d9d9d9;
            --footer-bg: #f2f2f2;
            --btn-purple: #E6E1F9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }

        /* --- HEADER --- */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: var(--white); border-bottom: 1px solid #eee;
            position: sticky; top: 0; z-index: 1000;
        }
        .logo img { height: 45px; }
        .nav-links a { text-decoration: none; color: var(--black); margin: 0 10px; font-weight: 600; font-size: 14px; }
        
        /* Dynamic User Styles */
        .user-info { font-size: 14px; font-weight: bold; color: var(--black); display: flex; align-items: center; gap: 5px; }
        .logout-link { font-size: 11px; color: red; text-decoration: none; }

        .nav-icons { display: flex; gap: 15px; align-items: center; }
        .nav-icons img { width: 25px; height: 25px; cursor: pointer; }
        
        .cart-wrapper { position: relative; display: flex; align-items: center; text-decoration: none; }
        #cart-count {
            position: absolute; top: -8px; right: -8px; background: red; color: white;
            border-radius: 50%; padding: 2px 6px; font-size: 10px; font-weight: bold; display: none; 
        }

        /* --- CART CONTAINER --- */
        .cart-container { padding: 60px 10%; min-height: 60vh; }
        .cart-title { font-size: 32px; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        
        .cart-item { 
            display: flex; align-items: center; justify-content: space-between; 
            padding: 20px; background: #f9f9f9; margin-bottom: 15px; border-radius: 8px; 
        }
        .cart-item img { width: 100px; height: 120px; object-fit: cover; border-radius: 4px; }
        .item-details { flex: 1; margin-left: 20px; }
        .item-details h3 { font-size: 18px; margin-bottom: 5px; }
        
        .remove-btn { 
            color: red; cursor: pointer; font-size: 14px; margin-top: 10px; 
            border: 1px solid red; background: none; padding: 5px 10px; border-radius: 4px;
        }
        .remove-btn:hover { background: red; color: white; }

        .cart-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; }
        .clear-btn { background: #666; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        
        .checkout-link { text-decoration: none; }
        .checkout-btn { background: var(--btn-purple); padding: 15px 40px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; color: var(--black); }

        /* --- FOOTER --- */
        footer { background-color: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; margin-top: 50px; }
        .footer-content { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 30px; }
        .footer-logo img { width: 150px; margin-bottom: 15px; }
        .footer-col h4 { margin-bottom: 20px; font-size: 16px; text-transform: uppercase; }
        .footer-col p, .footer-col li { font-size: 14px; color: #444; margin-bottom: 10px; list-style: none; }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="index.php"><img src="Images/Langing/logo.png" alt="Logo"></a></div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="women.php">Women</a>
            <a href="men.php">Men</a>
            <a href="kids.php">Kids</a>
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

    <div class="cart-container">
        <h1 class="cart-title">Your Shopping Bag</h1>
        <div id="cart-list"></div>
        
        <div class="cart-actions" id="cart-actions" style="display: none;">
            <button class="clear-btn" onclick="clearCart()">Clear Entire Cart</button>
            <a href="checkout.php" class="checkout-link">
                <button class="checkout-btn">Proceed to Checkout</button>
            </a>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <div class="footer-logo"><img src="ft/logo.png"></div>
                <p>Your destination for affordable and stylish fashion.</p>
                <div class="payment-methods"><img src="ft/pay.png" width="200"></div>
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

        function displayCart() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const list = document.getElementById('cart-list');
            const actions = document.getElementById('cart-actions');
            
            if (cart.length === 0) {
                list.innerHTML = '<p style="text-align:center; font-size:1.2rem; margin-top:50px;">Your cart is empty, bro! Let\'s go shopping.</p>';
                actions.style.display = "none";
                updateCartCounter();
                return;
            }

            actions.style.display = "flex";
            list.innerHTML = cart.map((item, index) => `
                <div class="cart-item">
                    <img src="${item.image}">
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <p>Size: ${item.size}</p>
                        <p><strong>${item.price}</strong></p>
                        <button class="remove-btn" onclick="removeItem(${index})">Remove Item</button>
                    </div>
                </div>
            `).join('');
            updateCartCounter();
        }

        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
        }

        function clearCart() {
            localStorage.removeItem('cart');
            displayCart();
        }

        displayCart();
    </script>
</body>
</html>