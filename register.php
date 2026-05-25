<?php
// 1. Ensure session is started
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 2. Dynamic path configuration
$configPath = __DIR__ . '/Config/config.php';
if (!file_exists($configPath)) { $configPath = __DIR__ . '/config/config.php'; }
require_once file_exists($configPath) ? $configPath : 'C:\xampp\htdocs\trendycart\Config\config.php';

// 3. Handle Registration Logic
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['full_name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = preg_replace('/[^0-9]/', '', $_POST['phone']); // Removes non-numeric chars
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Validation Checks
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($phone) < 7 || strlen($phone) > 15) {
        $error = "Please enter a valid phone number (7-15 digits).";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = "Password must include both letters and numbers.";
    } else {
        // 2. Check Database for Existing User
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            // 3. Securely Insert User
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $ins = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
            
            if ($ins->execute([$name, $email, $phone, $hashed])) {
                $_SESSION['success_msg'] = "Profile created successfully! Please log in.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Database error. Please try again later.";
            }
        }
    }
}
require_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TrendyCraft | Register Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #faf7f2; font-family: 'Georgia', serif; margin: 0; }
        .form-wrapper { display: flex; align-items: center; justify-content: center; min-height: calc(100vh - 120px); padding: 2rem 1rem; box-sizing: border-box; }
        .box { background: white; padding: 2.5rem; width: 100%; max-width: 360px; border: 1px solid #ebdcc5; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .inp { width: 100%; padding: 0.7rem; box-sizing: border-box; margin-bottom: 1rem; border: 1px solid #ebdcc5; background: #faf7f2; outline: none; }
        .password-wrapper {
    position: relative;
    width: 100%;
}

/* Ensure text doesn't overlap the icon */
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

<div class="form-wrapper">
    <div class="box">
        <h2 style="text-align:center; text-transform:uppercase; font-weight:400; color:#1a1510; margin-bottom:1.5rem; letter-spacing:1px;">Create Account</h2>
        
        <?php if($error): ?>
            <div style="background:#fff5f5; color:#c92a2a; padding:0.7rem; font-size:0.85rem; margin-bottom:1rem; border-left:3px solid #c92a2a;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form action="register.php" method="POST" autocomplete="off">
            <label style="font-size:0.75rem; text-transform:uppercase;">Full Name</label>
            <input type="text" name="full_name" required class="inp" placeholder="Enter your full name!">
            
            <label style="font-size:0.75rem; text-transform:uppercase;">Email Address</label>
            <input type="email" name="email" required class="inp" placeholder="Enter your email address!">
            
            <label style="font-size:0.75rem; text-transform:uppercase;">Phone</label>
            <input type="text" name="phone" required class="inp" placeholder="Enter your phone number!">
            
            <label style="font-size:0.75rem; text-transform:uppercase;">Password</label>
    <div class="password-wrapper">
        <input type="password" name="password" id="pass1" required class="inp" placeholder="Create password" autocomplete="new-password">
         <span id="eyeToggle" class="toggle-eye"><i class="fa-solid fa-eye-slash"></i></span>
    </div>

    <label style="font-size:0.75rem; text-transform:uppercase;">Confirm Password</label>
    
    <div class="password-wrapper">
        <input type="password" name="confirm_password" id="pass2" required class="inp" placeholder="Repeat password" autocomplete="new-password">
        <span id="eyeToggle" class="toggle-eye"><i class="fa-solid fa-eye-slash"></i></span>
    </div>
            
            <button type="submit" style="width:100%; padding:0.8rem; background:#1a1510; color:white; border:none; text-transform:uppercase; cursor:pointer;">Register Profile</button>
        </form>
        
        <p style="text-align:center; font-size:0.85rem; margin-top:1.2rem; color:#64748b;">Member? <a href="login.php" style="color:#b38f4d; text-decoration:none;">Log In</a></p>
    </div>
</div>

<script>
    document.getElementById('eyeToggle').addEventListener('click', function() {
        const p1 = document.getElementById('pass1');
        const p2 = document.getElementById('pass2');
        const icon = this.querySelector('i');
        const type = p1.type === 'password' ? 'text' : 'password';
        p1.type = p2.type = type;
        icon.className = type === 'password' ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
    });
</script>
</body>
</html>