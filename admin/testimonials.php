<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$testimonials = $pdo ? $pdo->query('SELECT * FROM testimonials ORDER BY created_at DESC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Testimonials | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar"><a class="brand" href="../index.php"><span>FIND</span></a><a href="dashboard.php">Dashboard</a><a href="properties.php">Manage Properties</a><a href="agents.php">Manage Agents</a><a href="testimonials.php">Testimonials</a><a href="logout.php">Logout</a></aside>
    <main class="admin-main">
        <section class="admin-top"><div><p class="section-label">Admin</p><h1>Testimonials</h1></div></section>
        <section class="admin-panel">
            <table>
                <thead><tr><th>Client</th><th>Quote</th></tr></thead>
                <tbody>
                    <?php foreach ($testimonials as $testimonial): ?>
                        <tr><td><?= e($testimonial['client_name']) ?></td><td><?= e($testimonial['quote']) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
