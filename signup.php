<?php
require 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $error = "Invalid email format";
    } elseif (empty($password) || strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        try {
            $stmt->execute([$email, $hashedPassword]);
            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "Email already exists";
        }
    }
}
?>

<form method="post">
    <h2>Signup</h2>
    <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <input type="email" name="email" required><br><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Signup</button>
</form>
