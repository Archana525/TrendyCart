<?php
require_once '../Config/config.php';
require_once 'auth.php'; // This checks the admin credentials first

session_start();
if($_SESSION['user_role'] !== 'admin') die("Access Denied");

$users = $pdo->query("SELECT id, username, email, role FROM users")->fetchAll();
?>
<table>
    <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>
    <?php foreach($users as $u): ?>
    <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo $u['role']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>