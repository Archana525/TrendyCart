<?php 
require_once 'Config/config.php'; 
require_once 'includes/header.php'; 

// Fetch product details based on URL ID
$product = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
}
?>

<style>
    <style>
    /* Grid Layout */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        padding: 3rem 1.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Fixed Product Card Structure */
    .product-card {
        background: #ffffff;
        border: 1px solid #ebdcc5;
        display: flex;
        flex-direction: column; /* Stacks image, info, and button vertically */
        transition: transform 0.3s ease;
        overflow: hidden;
    }

    /* Force the image container to a fixed height */
    .product-card img {
        width: 100%;
        height: 250px; /* Fixed height for uniformity */
        object-fit: cover;
    }

    /* Ensure info takes up all remaining space so button aligns at bottom */
    .product-info {
        padding: 1.5rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        flex-grow: 1; /* Pushes the button to the bottom */
    }

    /* Prevents title from pushing the button unevenly */
    .product-info h3 {
        margin: 0 0 0.8rem 0;
        font-size: 1.1rem;
        height: 3em; /* Ensures 2 lines of text height for consistency */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Limits title to 2 lines */
        -webkit-box-orient: vertical;
    }

    .price {
        color: #b38f4d;
        font-size: 1.2rem;
        font-weight: bold;
        margin-top: auto; /* Keeps price right above the button */
        margin-bottom: 1.5rem;
    }

    /* Button styling remains the same */
    .btn-inspect {
        display: block;
        padding: 12px;
        background: #1a1510;
        color: #ffffff;
        text-decoration: none;
        text-transform: uppercase;
        font-size: 0.85rem;
        margin-top: auto; /* Forces it to the bottom */
    }
</style>
</style>

<div class="container">
    <?php if ($product): ?>
        <div class="product-showroom">
            <div class="showroom-image">
                <img src="uploads/productimg/<?php echo htmlspecialchars($product['image']); ?>" onerror="this.src='https://via.placeholder.com/500x445?text=Product+Image';">
            </div>
            <div class="showroom-content">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="price" style="font-size: 1.5rem; color: var(--heritage-gold);">$<?php echo number_format($product['price'], 2); ?></p>
                
                <form action="cart_action.php" method="POST" id="mainForm">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="action" id="actionField" value="add">

                    <div class="quantity-control">
                        <label>Quantity:</label>
                        <button type="button" class="qty-btn" onclick="updateQty(-1)">-</button>
                        <input type="text" name="quantity" id="qty" value="1" readonly class="qty-input">
                        <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
                    </div>

                    <div class="purchase-actions-box">
                        <button type="button" class="action-btn-cart" onclick="submitForm('add')">Add to Cart</button>
                        <button type="button" class="action-btn-buy" onclick="submitForm('instant_buy')">Buy Now</button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <h2>Product not found.</h2>
    <?php endif; ?>
</div>

<script>
    function updateQty(val) {
        let qty = document.getElementById('qty');
        let newQty = parseInt(qty.value) + val;
        if (newQty > 0) qty.value = newQty;
    }
    function submitForm(action) {
        document.getElementById('actionField').value = action;
        document.getElementById('mainForm').submit();
    }
</script>
<?php require_once 'includes/footer.php'; ?>