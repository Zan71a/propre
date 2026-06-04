<?php
session_start();
require __DIR__ . '/../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $statement = $pdo->prepare('SELECT * FROM admin_users WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <main class="admin-login">
        <form method="post">
            <h1>FIND Admin</h1>
            <p>Masuk untuk mengelola properti dan leads.</p>
            <?php if ($error): ?><p class="error-message"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <label>Username<input name="username" value="admin" required></label>
            <label>Password<input type="password" name="password" placeholder="admin123" required></label>
            <button type="submit">Sign In</button>
        </form>
    </main>
</body>
</html>

