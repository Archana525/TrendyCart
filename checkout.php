<?php
// Always load the config first
require_once 'Config/config.php'; 
require_once 'includes/header.php'; 

// Now you can safely use $pdo
$stmt = $pdo->query("SELECT * FROM products");
?>

<style>
    :root {
        --royal-dark: #1a1510;
        --heritage-gold: #b38f4d;
        --border-soft: #ebdcc5;
        --bg-warm: #faf7f2;
    }
    body { background-color: var(--bg-warm); font-family: 'Georgia', serif; color: var(--royal-dark); }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    
    .checkout-btn {
        display: block;
        width: 100%;
        padding: 1rem;
        background: var(--royal-dark);
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        font-family: sans-serif;
        transition: background 0.3s ease;
    }
    .checkout-btn:hover {
        background: var(--heritage-gold);
    }
</style>

<div class="container" style="margin-top:4rem; margin-bottom:4rem; max-width:600px;">
    <div style="background:white; border:1px solid #ebdcc5; padding:2.5rem; box-shadow:0 4px 15px rgba(0,0,0,0.05);">
        <h2 style="font-weight:400; text-transform:uppercase; text-align:center; color:#1a1510; margin-bottom:2rem;">Billing & Shipment Checkout</h2>
        <h3>Order Balance: <span style="color:#b38f4d;">$<?php echo number_format($total, 2); ?></span></h3>
        <hr style="border:0; border-top:1px solid #ebdcc5; margin:1.5rem 0;">
        
        <form action="checkout.php" method="POST">
            <div style="margin-bottom:1.2rem;">
                <label style="display:block; font-size:0.85rem; text-transform:uppercase; margin-bottom:0.4rem; font-family:sans-serif; font-weight:bold; color:#4a4035;">Delivery Address Path</label>
                <textarea name="address" required style="width:100%; height:80px; padding:0.6rem; box-sizing:border-box; border:1px solid #ebdcc5; outline:none; font-family:sans-serif;"></textarea>
            </div>
            <div style="margin-bottom:2rem;">
                <label style="display:block; font-size:0.85rem; text-transform:uppercase; margin-bottom:0.4rem; font-family:sans-serif; font-weight:bold; color:#4a4035;">Settlement Framework</label>
                <select name="payment_method" style="width:100%; padding:0.7rem; border:1px solid #ebdcc5; outline:none; background:#faf7f2; font-family:sans-serif;">
                    <option value="Cash On Delivery">Cash On Delivery (COD)</option>
                    <option value="Bank Wire Remittance">Bank Wire Remittance Gateway</option>
                </select>
            </div>
            <button type="submit" class="checkout-btn">Finalize Procurement Contract</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>