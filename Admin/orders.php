<?php
require_once '../Config/config.php';
require_once 'auth.php'; // This checks the admin credentials first

session_start();
if($_SESSION['user_role'] !== 'admin') die("Access Denied");

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<table>
    <tr><th>Order ID</th><th>User</th><th>Total</th><th>Status</th></tr>
    <?php foreach($orders as $o): ?>
    <tr>
        <td><?php echo $o['id']; ?></td>
        <td><?php echo $o['user_id']; ?></td>
        <td>$<?php echo $o['total_price']; ?></td>
        <td><?php echo $o['status']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>