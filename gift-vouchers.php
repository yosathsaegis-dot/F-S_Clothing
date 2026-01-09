<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gift Vouchers - F&S Clothing</title>
    <style>
        .voucher-container { padding: 50px 5%; background: #fff; text-align: center; }
        .voucher-header { margin-bottom: 40px; }
        .voucher-header h1 { font-family: 'Times New Roman', serif; font-size: 2.5rem; }

        .voucher-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); 
            gap: 30px; 
            margin-bottom: 50px;
        }

        .voucher-card { background: #fff; transition: 0.3s; padding: 10px; }
        .voucher-card img { width: 100%; border: 1px solid #eee; border-radius: 4px; margin-bottom: 15px; }
        
        .btn-add-voucher { 
            background: #EBE5F9; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer; 
            width: 100%;
            font-size: 0.9rem;
        }
        .btn-add-voucher:hover { background: #ded5f7; }
    </style>
</head>
<body>

<div class="voucher-container">
    <div class="voucher-header">
        <h1>Gift Vouchers</h1>
        <p>Give the gift of choice with an F&S Clothing gift card.</p>
    </div>

    <div class="voucher-grid">
        <div class="voucher-card">
            <img src="gf/500.jpeg" alt="Gift Card 500">
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="vouch_500">
                <input type="hidden" name="product_name" value="F&S Gift Voucher LKR 500">
                <input type="hidden" name="product_price" value="500">
                <button type="submit" class="btn-add-voucher">Add To Cart</button>
            </form>
        </div>

        <div class="voucher-card">
            <img src="gf/1000.jpeg" alt="Gift Card 1000">
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="vouch_1000">
                <input type="hidden" name="product_name" value="F&S Gift Voucher LKR 1000">
                <input type="hidden" name="product_price" value="1000">
                <button type="submit" class="btn-add-voucher">Add To Cart</button>
            </form>
        </div>

        <div class="voucher-card">
            <img src="gf/200.jpeg" alt="Gift Card 2000">
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="vouch_2000">
                <input type="hidden" name="product_name" value="F&S Gift Voucher LKR 2000">
                <input type="hidden" name="product_price" value="2000">
                <button type="submit" class="btn-add-voucher">Add To Cart</button>
            </form>
        </div>

        <div class="voucher-card">
            <img src="gf/5000.jpeg" alt="Gift Card 5000">
            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="vouch_5000">
                <input type="hidden" name="product_name" value="F&S Gift Voucher LKR 5000">
                <input type="hidden" name="product_price" value="5000">
                <button type="submit" class="btn-add-voucher">Add To Cart</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>