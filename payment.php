<?php session_start(); ?>
<style>
    .payment-container { padding: 50px 10%; background: #fff; font-family: 'Segoe UI', sans-serif; }
    .payment-title { font-family: 'Times New Roman', serif; font-size: 2rem; margin-bottom: 30px; }
    
    .payment-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
    
    .method-card { 
        border: 2px solid #eee; padding: 20px; border-radius: 8px; cursor: pointer; text-align: center; transition: 0.3s;
    }
    .method-card:hover, .method-card.active { border-color: #000; background: #f9f9f9; }
    .method-card img { height: 40px; margin-bottom: 10px; }
    
    .btn-confirm { background: #000; color: #fff; padding: 15px 40px; border: none; border-radius: 4px; font-weight: bold; margin-top: 40px; cursor: pointer; width: 100%; }
</style>

<div class="payment-container">
    <h1 class="payment-title">Select Payment Method</h1>
    <form action="process_payment.php" method="POST">
        <div class="payment-grid">
            <label class="method-card">
                <input type="radio" name="payment_method" value="card" required hidden>
                <img src="Images/Icons/visa-master.png" alt="Visa/Master">
                <p>Credit / Debit Card</p>
            </label>
            
            <label class="method-card">
                <input type="radio" name="payment_method" value="koko" hidden>
                <img src="Images/Icons/koko.png" alt="Koko">
                <p>Koko Installments</p>
            </label>
            
            <label class="method-card">
                <input type="radio" name="payment_method" value="mintpay" hidden>
                <img src="Images/Icons/mintpay.png" alt="Mintpay">
                <p>Mintpay</p>
            </label>
        </div>
        <button type="submit" class="btn-confirm">Continue to Final Review</button>
    </form>
</div>