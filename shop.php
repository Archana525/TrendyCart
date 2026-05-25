<?php 
require_once 'Config/config.php'; 

// Fetch Category and Search filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['cat']) ? trim($_GET['cat']) : '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search !== '') {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}
if ($category !== '') {
    $query .= " AND category = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<?php require_once 'includes/header.php'; ?>

<style>
    /* Card Layout */
    .product-card { 
        position: relative; background: #ffffff; border: 1px solid #ebdcc5; 
        padding: 1rem; display: flex; flex-direction: column; transition: 0.3s;
    }
    .product-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    
    .product-info { padding: 1.5rem; text-align: center; display: flex; flex-direction: column; flex-grow: 1; }
    
    /* Ratings & Favorite Icon */
    .rating { color: #f39c12; margin-bottom: 0.5rem; font-size: 0.9rem; }
    .fav-btn {
        position: absolute; top: 10px; right: 10px; background: white; 
        padding: 8px; border-radius: 50%; cursor: pointer; color: #ddd; 
        border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: 0.3s;
    }
    .fav-btn:hover, .fav-btn.active { color: #e74c3c; }

    /* Button Styling */
    .btn-details {
        display: inline-block; width: 80%; padding: 12px; background: #1a1510; 
        color: #ffffff; text-decoration: none; text-transform: uppercase; 
        font-size: 0.8rem; text-align: center; transition: all 0.3s ease;
        border: 1px solid #1a1510; margin-top: auto; margin-left: auto; margin-right: auto;
    }
    .btn-details:hover { background: #b38f4d; border-color: #b38f4d; color: #ffffff; }
</style>

<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem;">
    <h2 style="text-align:center; text-transform:uppercase; font-family: 'Georgia', serif; padding:3rem 0;">Our Collection</h2>
    
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem;">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $product): ?>
                <div class="product-card">
                    <button class="fav-btn" onclick="this.classList.toggle('active')"><i class="fa-solid fa-heart"></i></button>
                    
                    <img src="uploads/productimg/<?php echo htmlspecialchars($product['image']); ?>" 
                         style="width: 100%; height: 250px; object-fit: cover;"
                         onerror="this.src='https://via.placeholder.com/300x250?text=No+Image';">
                    
                    <div class="product-info">
                        <h3 style="font-family: 'Georgia', serif; font-size: 1.1rem; margin-bottom: 0.8rem;"><?php echo htmlspecialchars($product['name']); ?></h3>
                        
                        <div class="rating">
                            <?php 
                            $rating = isset($product['rating']) ? (int)$product['rating'] : 5;
                            for($i=1; $i<=5; $i++) { echo $i <= $rating ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>'; }
                            ?>
                        </div>

                        <p style="color: #b38f4d; font-weight: bold; margin-bottom: 1.5rem;">$<?php echo number_format($product['price'], 2); ?></p>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-details">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; grid-column: 1/-1; padding: 3rem;">No products found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>