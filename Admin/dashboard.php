<?php
session_start();
// Security Gate: Redirect if not an admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../Config/config.php';

// Product Injection Logic
if(isset($_POST['add_product'])) {
    $name = clean($_POST['name']);
    $category = clean($_POST['category']);
    $price = floatval($_POST['price']);
    $desc = clean($_POST['description']);
    $img = clean($_POST['image']);
    
    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, description, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $desc, $img]);
    header("Location: dashboard.php");
    exit;
}

// Product Deletion Logic
if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([intval($_GET['delete'])]);
    header("Location: dashboard.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Admin Executive Core</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --gold:#b38f4d; --dark:#1a1510; --cream:#faf7f2; --border:#ebdcc5; }
        body { background:var(--cream); font-family:sans-serif; margin:0; display:flex; }
        .sidebar { width:240px; background:var(--dark); min-height:100vh; padding:2rem 1rem; color:white; }
        .sidebar h2 { color:var(--gold); text-align:center; font-size:1.2rem; text-transform:uppercase; letter-spacing:1px; margin-bottom:2rem; }
        .sidebar a { display:block; padding:0.8rem; color:#cbd5e1; text-decoration:none; margin-bottom:0.5rem; border-radius:4px; }
        .sidebar a:hover { background:var(--gold); color:white; }
        .main { flex:1; padding:3rem; }
        .card { background:white; padding:2rem; border:1px solid var(--border); margin-bottom:2rem; }
        .inp { width:100%; padding:0.6rem; border:1px solid var(--border); margin-bottom:1rem; box-sizing:border-box; background:#faf7f2; }
        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:0.8rem; border:1px solid var(--border); text-align:left; }
        th { background:var(--dark); color:white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TrendyCraft Board</h2>
        <a href="#" class="active"><i class="fa fa-gem"></i> Manage Products</a>
        <a href="../index.php"><i class="fa fa-globe"></i> View Website</a>
        <a href="../logout.php" style="margin-top:10rem; color:#ef4444;"><i class="fa fa-sign-out-alt"></i> Terminate Gate</a>
    </div>

    <div class="main">
        <h1>Boutique Operations Dashboard</h1>
        <div class="card">
            <form action="dashboard.php" method="POST">
                <input type="hidden" name="add_product" value="1">
                <label>Item Name</label><input type="text" name="name" required class="inp">
                <label>Category</label>
                <select name="category" class="inp">
                    <option value="Bangles">Bangles</option><option value="Bracelet">Bracelet</option>
                    <option value="Ring">Rings</option><option value="Bags">Bags</option>
                    <option value="Earrings">Earrings</option><option value="Jewelry">Others</option>
                </select>
                <label>Price</label><input type="number" step="0.01" name="price" required class="inp">
                <label>Image Filename</label><input type="text" name="image" required class="inp">
                <label>Description</label><textarea name="description" required class="inp"></textarea>
                <button type="submit" style="background:var(--dark); color:white; padding:0.7rem 2rem; border:none; cursor:pointer;">PUBLISH ITEM</button>
            </form>
        </div>

        <table>
            <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?php echo $p['name']; ?></td>
                    <td><?php echo $p['category']; ?></td>
                    <td>$<?php echo number_format($p['price'], 2); ?></td>
                    <td><a href="dashboard.php?delete=<?php echo $p['id']; ?>" style="color:red;">Drop</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>