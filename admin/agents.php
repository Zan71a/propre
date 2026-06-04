<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$agents = $pdo ? $pdo->query('SELECT * FROM agents ORDER BY created_at DESC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Manage Agents | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar"><a class="brand" href="../index.php"><span>FIND</span></a><a href="dashboard.php">Dashboard</a><a href="properties.php">Manage Properties</a><a href="agents.php">Manage Agents</a><a href="testimonials.php">Testimonials</a><a href="logout.php">Logout</a></aside>
    <main class="admin-main">
        <section class="admin-top"><div><p class="section-label">Admin</p><h1>Agents</h1></div></section>
        <section class="admin-panel">
            <table>
                <thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Phone</th></tr></thead>
                <tbody>
                    <?php foreach ($agents as $agent): ?>
                        <tr><td><?= e($agent['name']) ?></td><td><?= e($agent['role']) ?></td><td><?= e($agent['email']) ?></td><td><?= e($agent['phone']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
