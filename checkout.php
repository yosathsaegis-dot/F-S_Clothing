<?php 
session_start(); // Start session to access logged-in user data
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | F&S Clothing</title>
    <style>
        :root {
            --black: #000000;
            --white: #ffffff;
            --btn-purple: #E6E1F9;
            --footer-bg: #f2f2f2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }

        /* --- HEADER --- */
        header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 5%; background: var(--white); border-bottom: 1px solid #eee;
        }
        .logo img { height: 45px; }

        /* --- CHECKOUT LAYOUT --- */
        .checkout-container {
            display: flex;
            padding: 60px 10%;
            gap: 50px;
            align-items: flex-start;
        }

        .shipping-info { flex: 1.5; }
        .order-summary { 
            flex: 1; 
            background: #f9f9f9; 
            padding: 30px; 
            border-radius: 8px; 
            border: 1px solid #ddd;
        }

        h2 { font-size: 22px; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 10px; }

        /* --- FORM STYLES --- */
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 14px; }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        /* --- SUMMARY STYLES --- */
        .summary-item { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 15px; 
            font-size: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .total-row { 
            display: flex; 
            justify-content: space-between; 
            margin-top: 20px; 
            font-size: 20px; 
            font-weight: bold; 
            color: var(--black);
        }

        .place-order-btn {
            width: 100%;
            background: var(--black);
            color: white;
            border: none;
            padding: 15px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            border-radius: 6px;
            margin-top: 30px;
            transition: 0.3s;
        }
        .place-order-btn:hover { background: #333; }

        /* --- FOOTER --- */
        footer { background: var(--footer-bg); padding: 50px 5% 20px; border-top: 1px solid #ccc; margin-top: 50px; }
        .footer-content { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 40px; }
        .footer-col h4 { margin-bottom: 15px; }
        .footer-col p { font-size: 14px; color: #444; margin-bottom: 8px; }

        @media (max-width: 900px) {
            .checkout-container { flex-direction: column; }
            .order-summary { width: 100%; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo"><a href="index.php"><img src="Images/Langing/logo.png" alt="Logo"></a></div>
    </header>

    <main class="checkout-container">
        <div class="shipping-info">
            <h2>Shipping Details</h2>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="custName" placeholder="Enter your full name" 
                value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" id="custPhone" placeholder="+94 7X XXX XXXX">
            </div>
            <div class="form-group">
                <label>Delivery Address</label>
                <textarea id="custAddress" rows="3" placeholder="Enter your full street address"></textarea>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" id="custCity" placeholder="Colombo, Kandy, etc.">
            </div>
        </div>

        <div class="order-summary">
            <h2>Order Summary</h2>
            <div id="summary-items-list"></div>
            <div class="total-row">
                <span>Total Amount</span>
                <span id="grand-total">LKR 0.00</span>
            </div>
            <button class="place-order-btn" onclick="handlePlaceOrder()">Complete Order</button>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h4>F&S Clothing</h4>
                <p>Your destination for affordable and stylish fashion.</p>
            </div>
            <div class="footer-col">
                <h4>Contact Info</h4>
                <p>📞 +94 70 746 6664</p>
                <p>✉️ online@fsclothing.lk</p>
            </div>
        </div>
    </footer>

    <script>
        function loadSummary() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const list = document.getElementById('summary-items-list');
            let total = 0;

            if (cart.length === 0) {
                window.location.href = "index.php"; 
                return;
            }

            list.innerHTML = cart.map(item => {
                const priceValue = parseFloat(item.price.replace(/[^\d.]/g, ''));
                total += priceValue;

                return `
                    <div class="summary-item">
                        <div>
                            <strong>${item.name}</strong><br>
                            <small>Size: ${item.size}</small>
                        </div>
                        <span>${item.price}</span>
                    </div>
                `;
            }).join('');

            document.getElementById('grand-total').innerText = "LKR " + total.toLocaleString();
        }

        function handlePlaceOrder() {
            const name = document.getElementById('custName').value;
            const phone = document.getElementById('custPhone').value;

            if (!name || !phone) {
                alert("Please fill in your name and phone number, bro!");
                return;
            }

            alert(`Success, ${name}! Your order has been placed. We will call you at ${phone} soon.`);
            
            // Clear the cart memory
            localStorage.removeItem('cart');
            
            // Redirect to home
            window.location.href = "index.php";
        }

        loadSummary();
    </script>
</body>
</html>