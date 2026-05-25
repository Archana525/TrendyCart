<?php
// 1. Initialize sessions to manage cart state or locate login profiles
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Load the database connection configurations 
$configPath = __DIR__ . '/Config/config.php';
if (!file_exists($configPath)) {
    $configPath = __DIR__ . '/config/config.php';
}

if (file_exists($configPath)) {
    require_once $configPath;
} else {
    require_once 'C:\xampp\htdocs\trendycart\Config\config.php';
}

// 3. Force Login Validation: If the user isn't logged in, redirect them to sign in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 4. Capture and validate post properties securely
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['action'])) {
    $product_id = intval($_POST['product_id']);
    $action = trim($_POST['action']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    if ($quantity <= 0) { $quantity = 1; }

    if ($product_id > 0) {
        // Look up if this customer already has this item in their active vault container
        // Supports columns matching both standard project schemas ('id' or 'product_id')
        $check_stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $check_stmt->execute([$user_id, $product_id]);
        $existing_item = $check_stmt->fetch();

        if ($existing_item) {
            // Item exists -> Accumulate quantity metrics updates
            $new_quantity = $existing_item['quantity'] + $quantity;
            $update_stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $update_stmt->execute([$new_quantity, $user_id, $product_id]);
        } else {
            // New selection -> Insert fresh row record
            $insert_stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert_stmt->execute([$user_id, $product_id, $quantity]);
        }

        // 5. Smart Routing Strategy Matrix
        if ($action === 'instant_buy') {
            // User clicked "Buy Now"! Forward them straight to the final transaction counter
            header("Location: checkout.php");
            exit;
        } else {
            // User clicked "Add to Cart"! Keep them in the cart vault summary view
            header("Location: cart.php");
            exit;
        }
    }
}

// Fallback safety route protection rule: return home if accessed improperly
header("Location: index.php");
exit;