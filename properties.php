<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';

$filters = [
    'location' => trim($_GET['location'] ?? ''),
    'min_price' => trim($_GET['min_price'] ?? ''),
    'max_price' => trim($_GET['max_price'] ?? ''),
    'bedrooms' => trim($_GET['bedrooms'] ?? ''),
    'bathrooms' => trim($_GET['bathrooms'] ?? ''),
    'type' => trim($_GET['type'] ?? ''),
];

$properties = [];
if ($pdo) {
    $where = [];
    $params = [];

    if ($filters['location'] !== '') {
        $where[] = 'location LIKE :location';
        $params['location'] = '%' . $filters['location'] . '%';
    }
    if ($filters['min_price'] !== '' && is_numeric($filters['min_price'])) {
        $where[] = 'price >= :min_price';
        $params['min_price'] = (int) $filters['min_price'];
    }
    if ($filters['max_price'] !== '' && is_numeric($filters['max_price'])) {
        $where[] = 'price <= :max_price';
        $params['max_price'] = (int) $filters['max_price'];
    }
    if ($filters['bedrooms'] !== '' && is_numeric($filters['bedrooms'])) {
        $where[] = 'bedrooms >= :bedrooms';
        $params['bedrooms'] = (int) $filters['bedrooms'];
    }
    if ($filters['bathrooms'] !== '' && is_numeric($filters['bathrooms'])) {
        $where[] = 'bathrooms >= :bathrooms';
        $params['bathrooms'] = (int) $filters['bathrooms'];
    }
    if ($filters['type'] !== '') {
        $where[] = 'type = :type';
        $params['type'] = $filters['type'];
    }

    $sql = 'SELECT properties.*, properties.type AS property_type FROM properties';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY featured DESC, created_at DESC';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $properties = $statement->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties | FIND</title>
    <meta name="description" content="Search luxury properties by location, price, bedrooms, bathrooms, and type.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php $navBase = ''; $isOverlay = false; include __DIR__ . '/includes/navbar.php'; ?>
    <main class="property-index-page">
        <section class="property-index-hero">
            <div>
                <p class="section-label">Private Collection</p>
                <h1>Find a property with real context.</h1>
                <p>Curated residences, investment spaces, and commercial addresses reviewed for location strength, lifestyle fit, and transaction readiness.</p>
            </div>
            <aside class="index-snapshot">
                <span><?= count($properties) ?></span>
                <strong>Available Matches</strong>
                <p>Use the filters below to narrow by location, price, rooms, and property type.</p>
            </aside>
        </section>

        <section class="search-panel page-search property-index-search">
            <form class="property-search" method="get">
                <label>Location<input name="location" value="<?= e($filters['location']) ?>" placeholder="Jakarta Selatan"></label>
                <label>Min Price<input type="number" name="min_price" value="<?= e($filters['min_price']) ?>" placeholder="1000000000"></label>
                <label>Max Price<input type="number" name="max_price" value="<?= e($filters['max_price']) ?>" placeholder="9000000000"></label>
                <label>Bedrooms<input type="number" name="bedrooms" value="<?= e($filters['bedrooms']) ?>" min="0"></label>
                <label>Bathrooms<input type="number" name="bathrooms" value="<?= e($filters['bathrooms']) ?>" min="0"></label>
                <label>Type<select name="type"><option value="">Any</option><?php foreach (['Villa', 'Penthouse', 'Ruko', 'Rumah', 'Apartemen', 'Tanah'] as $type): ?><option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?></select></label>
                <button type="submit">Search</button>
            </form>
        </section>

        <section class="property-index-layout">
            <aside class="collection-aside">
                <p class="section-label">Advisor Note</p>
                <h2>Shortlist with confidence.</h2>
                <p>Bandingkan properti bukan cuma dari foto. Lihat area, harga, dokumen, akses, dan potensi resale sebelum booking viewing.</p>
                <div class="collection-points">
                    <span>Legal check ready</span>
                    <span>Private viewing support</span>
                    <span>Negotiation guidance</span>
                </div>
            </aside>

            <div class="listing-grid property-index-grid">
                <?php if ($properties): ?>
                    <?php foreach ($properties as $property): ?>
                        <article class="property-card index-property-card">
                            <a class="index-card-media" href="property/detail.php?slug=<?= e($property['slug']) ?>">
                                <img src="<?= e($property['image_url']) ?>" alt="<?= e($property['title']) ?>" loading="lazy">
                                <span><?= e($property['purpose']) ?></span>
                            </a>
                            <div class="property-body">
                                <div class="property-meta"><span><?= e($property['property_type']) ?></span><span><?= e($property['location']) ?></span></div>
                                <h3><a href="property/detail.php?slug=<?= e($property['slug']) ?>"><?= e($property['title']) ?></a></h3>
                                <p><?= e($property['short_description']) ?></p>
                                <div class="property-facts"><span><?= (int) $property['bedrooms'] ?> KT</span><span><?= (int) $property['bathrooms'] ?> KM</span><span><?= (int) $property['area_sqm'] ?> m2</span></div>
                                <div class="index-card-footer">
                                    <strong><?= e(rupiah((int) $property['price'])) ?></strong>
                                    <a href="property/detail.php?slug=<?= e($property['slug']) ?>">View Detail</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Belum ada properti yang cocok. Coba ubah filter atau hubungi advisor untuk shortlist manual.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

