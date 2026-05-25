<?php 
// 1. Ensure session is started immediately
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$configPath = dirname(__DIR__) . '/Config/config.php';
if (file_exists($configPath)) {
    require_once $configPath;
} else {
    require_once 'C:\xampp\htdocs\trendycart\Config\config.php';
}

$error = '';
$return_id = isset($_GET['return_id']) ? intval($_GET['return_id']) : 0;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    // Verify user and password
    if($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role']; 
        
        if($_SESSION['user_role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } elseif($return_id > 0) {
            header("Location: product.php?id=" . $return_id);
        } else {
            header("Location: shop.php");
        }
        exit;
    } else {
        $error = "The validation keys provided do not match our identity arrays.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrendyCraft | Member Clearance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background:#faf7f2; font-family:'Georgia', serif; margin:0; padding-top: 70px; }
        .navbar { background: #1a1510; position: fixed; top: 0; left: 0; right: 0; height: 70px; display: flex; align-items: center; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav-container { width: 90%; max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #fff; font-size: 1.5rem; text-decoration: none; letter-spacing: 2px; font-weight: 400; }
        .nav-links a { color: #dfdfdf; text-decoration: none; margin-left: 20px; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; transition: color 0.3s; font-family: 'Georgia', serif; }
        .nav-links a:hover { color: #b38f4d; }
        .login-container { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 70px); }
        .box { background:white; padding:3rem; width:340px; border:1px solid #ebdcc5; box-shadow:0 10px 30px rgba(0,0,0,0.03); }
        
        /* Updated Input: added padding-right to prevent text overlap with eye icon */
        .inp { width:100%; padding:0.7rem; padding-right: 2.5rem; box-sizing:border-box; margin-bottom:1.2rem; border:1px solid #ebdcc5; background:#faf7f2; outline:none; }
        
        .password-wrapper .inp {
    padding-right: 45px; 
    box-sizing: border-box; /* Important to keep padding inside width */
}

/* The Eye Icon */
.toggle-eye {
    position: absolute;
    right: 12px;
    top: 35%;
    transform: translateY(-50%); /* This perfectly centers it vertically */
    cursor: pointer;
    color: #b38f4d;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">TRENDYCRAFT</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/dashboard.php" style="color:#b38f4d;"><i class="fa fa-gauge"></i> Admin</a>
                <?php endif; ?>
                <a href="cart.php"><i class="fa fa-shopping-cart"></i> Cart</a>
                <a href="logout.php" style="color:#ef4444;"><i class="fa fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="login.php"><i class="fa fa-user"></i> Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="login-container">
    <div class="box">
        <h2 style="text-align:center; text-transform:uppercase; font-weight:400; color:#1a1510; margin-bottom:2rem;">Login</h2>
        <?php if($error): ?><div style="background:#fff5f5; color:#c92a2a; padding:0.7rem; font-size:0.85rem; margin-bottom:1rem; border-left:3px solid #c92a2a;"><?php echo $error; ?></div><?php endif; ?>
        
       <form action="login.php?return_id=<?php echo $return_id; ?>" method="POST" autocomplete="off">
    <label style="display:block; font-size:0.8rem; text-transform:uppercase; margin-bottom:0.3rem;">Email Address</label>
    <input type="email" name="email" required class="inp" placeholder="Enter your email address" autocomplete="off">
    
    <label style="font-size:0.75rem; text-transform:uppercase;">Password</label>
    <div class="password-wrapper">
        <input type="password" name="password" id="pass1" required class="inp" placeholder="Create password" autocomplete="new-password">
         <span id="eyeToggle" class="toggle-eye"><i class="fa-solid fa-eye-slash"></i></span>
    </div>
    
    <button type="submit" style="width:100%; padding:0.8rem; background:#1a1510; color:white; border:none; text-transform:uppercase; cursor:pointer;">Authenticate Identity</button>

    <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: #64748b; font-family: sans-serif;">
        Don't have an account? <a href="register.php" style="color: #b38f4d; text-decoration: none; font-weight: bold;">Register here</a>
    </div>
</form>
    </div>
</div>

<script>
    document.getElementById('eyeToggle').addEventListener('click', function() {
        const pf = document.getElementById('passwordField');
        const icon = this.querySelector('i');
        
        if (pf.type === 'password') {
            pf.type = 'text';
            icon.className = 'fa-solid fa-eye';
        } else {
            pf.type = 'password';
            icon.className = 'fa-solid fa-eye-slash';
        }
    });
</script>
</body>
</html>