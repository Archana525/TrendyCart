<?php
require_once 'Config/config.php';
require_once 'includes/header.php'; 

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='container' style='padding:5rem; text-align:center;'><h2>Product not found.</h2><a href='shop.php'>Return to Shop</a></div>";
    require_once 'includes/footer.php';
    exit();
}
?>

<style>
    .product-detail-container {
        max-width: 1000px;
        margin: 4rem auto;
        padding: 2rem;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start;
    }

    .product-img { width: 100%; border: 1px solid #ebdcc5; }
    
    .product-info h1 { font-family: 'Georgia', serif; font-weight: 300; margin-bottom: 1rem; }
    .price-tag { font-size: 1.5rem; color: #b38f4d; font-weight: bold; margin: 1.5rem 0; }
    
    .cart-form { display: flex; gap: 1rem; align-items: center; }
    
    input[type="number"] { padding: 10px; width: 60px; border: 1px solid #ebdcc5; }
    
    .btn { 
        padding: 12px 30px; background: #1a1510; color: #ffffff; 
        text-transform: uppercase; letter-spacing: 1px; border: none; cursor: pointer;
    }
    .btn:hover { background: #b38f4d; }

    @media (max-width: 768px) {
        .product-detail-container { grid-template-columns: 1fr; }
    }
</style>

<div class="product-detail-container">
    <div class="image-section">
        <img src="uploads/productimg/<?php echo htmlspecialchars($product['image']); ?>" 
             class="product-img" 
             onerror="this.src='https://via.placeholder.com/500x500?text=No+Image';">
    </div>

    <div class="product-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p><?php echo htmlspecialchars($product['description'] ?? 'No description available.'); ?></p>
        <p class="price-tag">$<?php echo number_format($product['price'], 2); ?></p>
        
       <form action="cart_action.php" method="POST" class="cart-form">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="hidden" name="action" value="add">
    
    <label for="quantity">Qty:</label>
    <input type="number" id="quantity" name="quantity" value="1" min="1">
    
    <button type="submit" class="btn">Add to Cart</button>
</form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>