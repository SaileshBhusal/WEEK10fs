<?php
require 'db.php';
require 'session.php';

if (!isset($_SESSION['user_id'])) {
    echo '<a href="login.php">Login</a>';
    exit;
}

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<h2>Dashboard</h2>
<p>Welcome, <?= htmlspecialchars($user['email']) ?></p>

<form method="post" action="logout.php">
    <button type="submit">Logout</button>
</form>
