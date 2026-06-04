<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!csrf_check($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session token.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
        $thumbnail = trim($_POST['thumbnail'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $statement = $pdo->prepare('INSERT INTO properties (title, slug, location, price, bedrooms, bathrooms, garage, area, area_sqm, type, status, purpose, featured, is_featured, description, short_description, thumbnail, image_url) VALUES (:title, :slug, :location, :price, :bedrooms, :bathrooms, :garage, :area, :area_sqm, :type, :status, :purpose, :featured, :featured, :description, :short_description, :thumbnail, :thumbnail)');
        $statement->execute([
            'title' => $title,
            'slug' => $slug,
            'location' => trim($_POST['location'] ?? ''),
            'price' => (int) ($_POST['price'] ?? 0),
            'bedrooms' => (int) ($_POST['bedrooms'] ?? 0),
            'bathrooms' => (int) ($_POST['bathrooms'] ?? 0),
            'garage' => (int) ($_POST['garage'] ?? 0),
            'area' => trim($_POST['area'] ?? '0 m2'),
            'area_sqm' => (int) ($_POST['area_sqm'] ?? 0),
            'type' => trim($_POST['type'] ?? 'Rumah'),
            'status' => trim($_POST['status'] ?? 'For Sale'),
            'purpose' => trim($_POST['purpose'] ?? 'Beli'),
            'featured' => isset($_POST['featured']) ? 1 : 0,
            'description' => $description,
            'short_description' => trim($_POST['short_description'] ?? $description),
            'thumbnail' => $thumbnail,
        ]);

        $propertyId = (int) $pdo->lastInsertId();
        $imageStatement = $pdo->prepare('INSERT INTO property_images (property_id, image) VALUES (:property_id, :image)');
        $imageStatement->execute(['property_id' => $propertyId, 'image' => $thumbnail]);

        header('Location: properties.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Property | FIND</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body">
    <aside class="admin-sidebar"><a class="brand" href="../index.php"><span>FIND</span></a><a href="dashboard.php">Dashboard</a><a href="properties.php">Manage Properties</a><a href="logout.php">Logout</a></aside>
    <main class="admin-main">
        <section class="admin-top"><div><p class="section-label">Admin</p><h1>Add Property</h1></div></section>
        <form class="admin-form" method="post">
            <?php if ($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Title<input name="title" required></label>
            <label>Location<input name="location" required></label>
            <label>Price<input type="number" name="price" required></label>
            <div class="form-grid"><label>Bedrooms<input type="number" name="bedrooms"></label><label>Bathrooms<input type="number" name="bathrooms"></label><label>Garage<input type="number" name="garage"></label></div>
            <div class="form-grid"><label>Area<input name="area" placeholder="320 m2"></label><label>Area SQM<input type="number" name="area_sqm"></label><label>Type<input name="type" value="Villa"></label></div>
            <div class="form-grid"><label>Status<input name="status" value="For Sale"></label><label>Purpose<select name="purpose"><option>Beli</option><option>Sewa</option><option>Jual</option></select></label><label>Featured<input type="checkbox" name="featured" value="1"></label></div>
            <label>Thumbnail URL<input name="thumbnail" required></label>
            <label>Short Description<textarea name="short_description"></textarea></label>
            <label>Description<textarea name="description" required></textarea></label>
            <button type="submit">Save Property</button>
        </form>
    </main>
</body>
</html>
