<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$property = null;

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf_token'] ?? '')) {
    $statement = $pdo->prepare('UPDATE properties SET title = :title, location = :location, price = :price, bedrooms = :bedrooms, bathrooms = :bathrooms, garage = :garage, area = :area, area_sqm = :area_sqm, type = :type, status = :status, purpose = :purpose, featured = :featured, is_featured = :featured, short_description = :short_description, description = :description, thumbnail = :thumbnail, image_url = :thumbnail WHERE id = :id');
    $statement->execute([
        'id' => $id,
        'title' => trim($_POST['title'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'price' => (int) ($_POST['price'] ?? 0),
        'bedrooms' => (int) ($_POST['bedrooms'] ?? 0),
        'bathrooms' => (int) ($_POST['bathrooms'] ?? 0),
        'garage' => (int) ($_POST['garage'] ?? 0),
        'area' => trim($_POST['area'] ?? ''),
        'area_sqm' => (int) ($_POST['area_sqm'] ?? 0),
        'type' => trim($_POST['type'] ?? ''),
        'status' => trim($_POST['status'] ?? ''),
        'purpose' => trim($_POST['purpose'] ?? 'Beli'),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'short_description' => trim($_POST['short_description'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'thumbnail' => trim($_POST['thumbnail'] ?? ''),
    ]);
    header('Location: properties.php');
    exit;
}

if ($pdo && $id > 0) {
    $statement = $pdo->prepare('SELECT * FROM properties WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $id]);
    $property = $statement->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Property | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar"><a class="brand" href="../index.php"><span>FIND</span></a><a href="dashboard.php">Dashboard</a><a href="properties.php">Manage Properties</a><a href="logout.php">Logout</a></aside>
    <main class="admin-main">
        <section class="admin-top"><div><p class="section-label">Admin</p><h1>Edit Property</h1></div></section>
        <?php if ($property): ?>
            <form class="admin-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $property['id'] ?>">
                <label>Title<input name="title" value="<?= e($property['title']) ?>" required></label>
                <label>Location<input name="location" value="<?= e($property['location']) ?>" required></label>
                <label>Price<input type="number" name="price" value="<?= (int) $property['price'] ?>" required></label>
                <div class="form-grid"><label>Bedrooms<input type="number" name="bedrooms" value="<?= (int) $property['bedrooms'] ?>"></label><label>Bathrooms<input type="number" name="bathrooms" value="<?= (int) $property['bathrooms'] ?>"></label><label>Garage<input type="number" name="garage" value="<?= (int) $property['garage'] ?>"></label></div>
                <div class="form-grid"><label>Area<input name="area" value="<?= e($property['area']) ?>"></label><label>Area SQM<input type="number" name="area_sqm" value="<?= (int) $property['area_sqm'] ?>"></label><label>Type<input name="type" value="<?= e($property['type']) ?>"></label></div>
                <div class="form-grid"><label>Status<input name="status" value="<?= e($property['status']) ?>"></label><label>Purpose<select name="purpose"><option <?= $property['purpose'] === 'Beli' ? 'selected' : '' ?>>Beli</option><option <?= $property['purpose'] === 'Sewa' ? 'selected' : '' ?>>Sewa</option><option <?= $property['purpose'] === 'Jual' ? 'selected' : '' ?>>Jual</option></select></label><label>Featured<input type="checkbox" name="featured" value="1" <?= $property['featured'] ? 'checked' : '' ?>></label></div>
                <label>Thumbnail URL<input name="thumbnail" value="<?= e($property['thumbnail']) ?>" required></label>
                <label>Short Description<textarea name="short_description"><?= e($property['short_description']) ?></textarea></label>
                <label>Description<textarea name="description" required><?= e($property['description']) ?></textarea></label>
                <button type="submit">Update Property</button>
            </form>
        <?php else: ?>
            <section class="admin-panel">Property not found.</section>
        <?php endif; ?>
    </main>
</body>
</html>
