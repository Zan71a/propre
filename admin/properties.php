<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo && csrf_check($_POST['csrf_token'] ?? '')) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $statement = $pdo->prepare('DELETE FROM properties WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}

$properties = $pdo ? $pdo->query('SELECT id, title, slug, location, price, status, featured, created_at FROM properties ORDER BY created_at DESC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Manage Properties | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand" href="../index.php"><span>FIND</span></a>
        <a href="dashboard.php">Dashboard</a>
        <a href="properties.php">Manage Properties</a>
        <a href="property-add.php">Add Property</a>
        <a href="logout.php">Logout</a>
    </aside>
    <main class="admin-main">
        <section class="admin-top">
            <div><p class="section-label">Admin</p><h1>Properties</h1></div>
            <a class="primary-action" href="property-add.php">Add Property</a>
        </section>
        <section class="admin-panel">
            <table>
                <thead><tr><th>Title</th><th>Location</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                        <tr>
                            <td><?= e($property['title']) ?></td>
                            <td><?= e($property['location']) ?></td>
                            <td><?= e(rupiah($property['price'])) ?></td>
                            <td><?= e($property['status']) ?></td>
                            <td class="admin-actions">
                                <a href="property-edit.php?id=<?= (int) $property['id'] ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Delete this property?')">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $property['id'] ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
