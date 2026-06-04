<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$stats = ['properties' => 0, 'agents' => 0, 'messages' => 0];
$properties = [];
$messages = [];
if ($pdo) {
    $stats['properties'] = (int) $pdo->query('SELECT COUNT(*) FROM properties')->fetchColumn();
    $stats['agents'] = (int) $pdo->query('SELECT COUNT(*) FROM agents')->fetchColumn();
    $stats['messages'] = (int) $pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
    $properties = $pdo->query('SELECT title, location, price, created_at FROM properties ORDER BY created_at DESC LIMIT 6')->fetchAll();
    $messages = $pdo->query('SELECT name, email, message, created_at FROM inquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand" href="../index.php"><span>FIND</span></a>
        <a href="dashboard.php">Dashboard</a>
        <a href="properties.php">Manage Properties</a>
        <a href="agents.php">Manage Agents</a>
        <a href="testimonials.php">Testimonials</a>
        <a href="logout.php">Logout</a>
    </aside>
    <main class="admin-main">
        <section class="admin-top"><div><p class="section-label">Admin</p><h1>Dashboard</h1></div><a class="primary-action" href="../index.php">View Site</a></section>
        <section class="admin-stats">
            <article><span><?= $stats['properties'] ?></span>Properties</article>
            <article><span><?= $stats['agents'] ?></span>Agents</article>
            <article><span><?= $stats['messages'] ?></span>Messages</article>
        </section>
        <section class="admin-panel">
            <h2>Latest Properties</h2>
            <table>
                <thead><tr><th>Title</th><th>Location</th><th>Price</th></tr></thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                        <tr><td><?= e($property['title']) ?></td><td><?= e($property['location']) ?></td><td>Rp<?= number_format((int) $property['price'], 0, ',', '.') ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section class="admin-panel">
            <h2>Latest Leads</h2>
            <?php foreach ($messages as $message): ?>
                <article class="lead-item"><strong><?= e($message['name']) ?></strong><span><?= e($message['email']) ?></span><p><?= e($message['message']) ?></p></article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>

