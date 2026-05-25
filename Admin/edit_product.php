<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php'; // This checks the admin credentials first
require_once '../Config/config.php';
// Add Auth Check...

$id = intval($_GET['id']);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, description=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $_POST['description'], $id]);
    header("Location: dashboard.php");
    exit;
}

$product = $pdo->prepare("SELECT * FROM products WHERE id=?");
$product->execute([$id]);
$item = $product->fetch();
?>