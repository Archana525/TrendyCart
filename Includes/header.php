<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$current_page = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<nav style="background: #1a1510; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; position: relative;">
    
    <div class="logo">
        <a href="index.php" style="color: #b38f4d; text-decoration: none; font-size: 1.5rem; letter-spacing: 2px; text-transform: uppercase; font-family: 'Georgia', serif;">TrendyCart</a>
    </div>

    <div class="search-container" style="flex: 0 1 450px; margin: 0 2rem;">
        <form action="shop.php" method="GET" style="display: flex; align-items: center; background: #2b251f; border-radius: 25px; overflow: hidden; border: 1px solid #333; padding: 2px;">
            <input type="text" name="search" placeholder="Search for necklaces, rings, bangles..." 
                   style="background: transparent; border: none; padding: 10px 20px; color: white; width: 100%; outline: none; font-size: 0.9rem;">
            <button type="submit" style="display: flex; align-items: center; justify-content: center; width: 40px; height: 35px; background: #ffffff; border: none; color: #1a1510; cursor: pointer; border-radius: 20px; margin: 2px; transition: 0.3s;">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>
    
    <div class="nav-links" style="display: flex; gap: 1.5rem; align-items: center;">
        <a href="index.php" class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
        
        <div class="dropdown">
            <a href="shop.php" class="nav-item <?php echo ($current_page == 'shop.php') ? 'active' : ''; ?>">Shop <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem;"></i></a>
            <div class="dropdown-content">
                <a href="shop.php?cat=necklaces">Bracelets</a>
                <a href="shop.php?cat=rings">Rings</a>
                <a href="shop.php?cat=earrings">Earrings</a>
                <a href="shop.php?cat=bangles">Bangles</a>
                <a href="shop.php?cat=others">Others</a>
            </div>
        </div>

        <a href="services.php" class="nav-item <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
        <a href="about.php" class="nav-item <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
        <a href="contact.php" class="nav-item <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="cart.php" class="nav-item"><i class="fa-solid fa-bag-shopping" style="color: #b38f4d;"></i></a>
            
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="Admin/dashboard.php" class="nav-item" style="color: #b38f4d; font-weight: bold;">Dashboard</a>
            <?php endif; ?>
            
            <a href="profile.php" class="nav-item" style="color: #b38f4d; font-weight: bold;">Profile</a>
            <a href="logout.php" class="nav-item" style="color: #ef4444;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="nav-item"><i class="fa-solid fa-user"></i> Login</a>
        <?php endif; ?>
    </div>
</nav>

<style>
    /* ... (Your existing styles remain the same) ... */
    .nav-item { color: white; text-decoration: none; text-transform: uppercase; font-size: 0.8rem; position: relative; padding: 10px 0; transition: 0.3s; }
    .nav-item::after { content: ''; position: absolute; width: 0; height: 1px; bottom: 0; left: 0; background-color: #f7f4ef; transition: width 0.3s ease; }
    .nav-item:hover::after, .nav-item.active::after { width: 100%; background-color: #b38f4d; }
    .nav-item.active { color: #b38f4d !important; }
    .dropdown { position: relative; display: inline-block; }
    .dropdown-content { display: none; position: absolute; background-color: #1a1510; min-width: 150px; z-index: 1000; padding: 10px 0; border: 1px solid #333; top: 100%; right: 0; }
    .dropdown-content a { color: white; padding: 8px 16px; text-decoration: none; display: block; font-size: 0.75rem; }
    .dropdown-content a:hover { background-color: #2b251f; color: #b38f4d; }
    .dropdown:hover .dropdown-content { display: block; }
    .search-container form button:hover { background: #b38f4d; color: #ffffff; }
</style>