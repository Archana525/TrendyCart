<?php
require_once 'config/config.php';
require_once 'includes/header.php'; 

// Kick out users who aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch up-to-date user details from the database
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>TrendyCraft | My Profile</title>
    <style>
        body { background:#faf7f2; font-family:'Georgia', serif; margin:0; }
        .profile-container { max-width: 600px; margin: 4rem auto; background: white; padding: 3rem; border: 1px solid #ebdcc5; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .info-group { margin-bottom: 1.5rem; border-bottom: 1px solid #faf7f2; padding-bottom: 0.5rem; }
        .label { font-size: 0.8rem; text-transform: uppercase; color: #b38f4d; letter-spacing: 1px; }
        .val { font-size: 1.2rem; color: #1a1510; margin-top: 0.2rem; }
    </style>
</head>
<body>

<div class="profile-container">
    <h2 style="text-transform: uppercase; font-weight: 400; color: #1a1510; letter-spacing: 1px; margin-bottom: 2rem;">Customer Profile Treasury</h2>
    
    <div class="info-group">
        <div class="label">Full Account Identity</div>
        <div class="val"><?php echo htmlspecialchars($user['full_name']); ?></div>
    </div>
    
    <div class="info-group">
        <div class="label">Registered Email Address</div>
        <div class="val"><?php echo htmlspecialchars($user['email']); ?></div>
    </div>
    
    <div class="info-group">
        <div class="label">Phone Connection Network</div>
        <div class="val"><?php echo htmlspecialchars($user['phone']); ?></div>
    </div>
    
    <div class="info-group">
        <div class="label">Membership Status Tier</div>
        <div class="val" style="text-transform: uppercase; font-size: 0.9rem; background: #faf7f2; display: inline-block; padding: 0.2rem 0.8rem; border: 1px solid #ebdcc5; color: #b38f4d;">
            Verified <?php echo htmlspecialchars($user['role']); ?>
        </div>
    </div>
</div>

</body>
</html>