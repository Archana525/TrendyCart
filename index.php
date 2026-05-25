<?php 
require_once 'Config/config.php'; 
require_once 'includes/header.php';

try {
    // Assuming your products table has a 'rating' column (INT 1-5)
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
    $featured = $stmt->fetchAll();
} catch (PDOException $e) { $featured = []; }
?>

<style>
    /* Hero Button */
    .btn-hero { padding: 15px 30px; background: #1a1510; color: white; border-radius: 30px; text-decoration: none; display: inline-block; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
    .btn-hero:hover { background: #b38f4d; color: #ffffff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(179, 143, 77, 0.3); }

    /* Product Card */
    .product-card { position: relative; background: white; padding: 1rem; border: 1px solid #ebdcc5; border-radius: 15px; text-align: center; display: flex; flex-direction: column; }
    
    /* Heart Icon */
    .fav-btn { position: absolute; top: 15px; right: 15px; background: white; border: none; cursor: pointer; color: #ddd; font-size: 1.2rem; transition: 0.3s; }
    .fav-btn:hover, .fav-btn.active { color: #e74c3c; }

    /* Ratings */
    .rating { color: #f39c12; margin: 0.5rem 0; font-size: 0.8rem; }

    /* Product Button */
    .btn-card { display: block; border: 1px solid #1a1510; padding: 10px; color: #1a1510; text-decoration: none; text-transform: uppercase; font-size: 0.8rem; border-radius: 5px; transition: all 0.3s ease; margin-top: auto; }
    .btn-card:hover { background: #1a1510; color: white; }
</style>

<section class="hero" style="max-width: 1200px; margin: 2rem auto; padding: 4rem 2rem; display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 4rem;">
    <div class="hero-content">
        <h1 style="font-family: 'Georgia', serif; font-size: 3.5rem; line-height: 1.1; margin-bottom: 1.5rem;">Elevate Every Look with TrendyCart</h1>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 2.5rem;">Curated jewelry for every occasion. Discover pieces that define your style.</p>
        <a href="shop.php" class="btn-hero">Explore Our Collections</a>
    </div>
    <div class="hero-promo">
        <img src="uploads/productimg/Heroimg1.jpg" alt="TrendyCart Jewelry" style="width: 100%; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
    </div>
</section>

<div class="container" style="max-width: 1200px; margin: 4rem auto 5rem; padding: 0 2rem;">
    <h2 style="text-align: center; margin-bottom: 3rem; text-transform: uppercase; letter-spacing: 2px; font-family: 'Georgia', serif;">Latest Arrivals</h2>
    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem;">
        <?php foreach($featured as $product): ?>
            <div class="product-card">
                <button class="fav-btn" onclick="this.classList.toggle('active')"><i class="fa-solid fa-heart"></i></button>
                
                <img src="uploads/productimg/<?php echo htmlspecialchars($product['image']); ?>" style="width:100%; height:250px; object-fit:cover; border-radius:10px;">
                
                <h3 style="font-family: 'Georgia', serif; margin: 1rem 0 0.2rem;"><?php echo htmlspecialchars($product['name']); ?></h3>
                
                <div class="rating">
                    <?php 
                    $rating = isset($product['rating']) ? (int)$product['rating'] : 5;
                    for($i=1; $i<=5; $i++) { echo $i <= $rating ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>'; }
                    ?>
                </div>

                <p style="color: #b38f4d; font-weight: bold; margin-bottom: 1rem;">$<?php echo number_format($product['price'], 2); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-card">View Details</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>