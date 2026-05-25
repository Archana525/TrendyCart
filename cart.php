<?php
// 1. Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Load configuration and header
require_once 'Config/config.php';
require_once 'includes/header.php'; 

// 3. Initialize variables
$items = []; 
$total = 0;
$user_id = $_SESSION['user_id'] ?? 0;

// Handle Item Removal
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    // FIXED: Used 'id' instead of 'cart_id'
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$remove_id, $user_id]);
    header("Location: cart.php");
    exit();
}

// 4. Fetch Cart Items
if ($user_id > 0) {
    // FIXED: Selected 'c.id' instead of 'c.cart_id'
    $stmt = $pdo->prepare("
        SELECT c.id, c.quantity, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
}
?>

<style>
    :root { --royal-dark: #1a1510; --heritage-gold: #b38f4d; --border-soft: #ebdcc5; --bg-warm: #faf7f2; }
    body { background-color: var(--bg-warm); font-family: 'Georgia', serif; color: var(--royal-dark); }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .section-title { text-align: center; text-transform: uppercase; margin-top: 3rem; margin-bottom: 2.5rem; font-size: 1.8rem; }
    .btn { display: inline-block; padding: 0.8rem 2rem; background: var(--royal-dark); color: white; text-decoration: none; border: none; cursor: pointer; }
    .btn:hover { background: var(--heritage-gold); }
</style>

<div class="container" style="margin-top:4rem; min-height:60vh;">
    <h2 class="section-title">Your Selective Shopping Vault</h2>
    
    <?php if(!empty($items)): ?>
        <table style="width:100%; border-collapse:collapse; background:white; border:1px solid #ebdcc5;">
            <thead>
                <tr style="background:#1a1510; color:white;">
                    <th style="padding:1rem;">Product</th>
                    <th style="padding:1rem;">Price</th>
                    <th style="padding:1rem;">Quantity</th>
                    <th style="padding:1rem;">Subtotal</th>
                    <th style="padding:1rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <tr style="border-bottom:1px solid #ebdcc5;">
                        <td style="padding:1rem; display:flex; align-items:center; gap:1rem;">
                            <img src="uploads/products/<?php echo htmlspecialchars($item['image']); ?>" onerror="this.src='https://via.placeholder.com/80x80?text=Item';" style="width:60px; height:60px; object-fit:cover;">
                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                        </td>
                        <td style="padding:1rem;">$<?php echo number_format($item['price'], 2); ?></td>
                        <td style="padding:1rem;"><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td style="padding:1rem;">$<?php echo number_format($subtotal, 2); ?></td>
                        <td style="padding:1rem;">
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" style="color:#ef4444; text-decoration:none;">Drop</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align:right; margin-top:2rem;">
            <h3>Grand Total: <span style="color:#b38f4d;">$<?php echo number_format($total, 2); ?></span></h3>
            <a href="checkout.php" class="btn">Proceed to Billing</a>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding:5rem 0;">
            <p>Your shopping vault is empty.</p>
            <a href="shop.php" class="btn">Explore Premium Shop</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>