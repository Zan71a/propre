<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../includes/helpers.php';

$slug = $_GET['slug'] ?? '';
$sent = false;
$property = null;
$images = [];
$related = [];

if ($pdo && $slug !== '') {
    $statement = $pdo->prepare('SELECT properties.*, properties.type AS property_type FROM properties WHERE slug = :slug LIMIT 1');
    $statement->execute(['slug' => $slug]);
    $property = $statement->fetch();

    if ($property) {
        $imageStatement = $pdo->prepare('SELECT image FROM property_images WHERE property_id = :property_id ORDER BY id ASC');
        $imageStatement->execute(['property_id' => $property['id']]);
        $images = $imageStatement->fetchAll();

        $relatedStatement = $pdo->prepare('SELECT properties.*, properties.type AS property_type FROM properties WHERE id != :id AND type = :type ORDER BY featured DESC, created_at DESC LIMIT 3');
        $relatedStatement->execute(['id' => $property['id'], 'type' => $property['type']]);
        $related = $relatedStatement->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo && $property) {
    if (csrf_check($_POST['csrf_token'] ?? '')) {
        $statement = $pdo->prepare('INSERT INTO inquiries (property_id, name, phone, email, message) VALUES (:property_id, :name, :phone, :email, :message)');
        $statement->execute([
            'property_id' => $property['id'],
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ]);
        $sent = true;
    }
}

if (!$property) {
    http_response_code(404);
}

$whatsappText = $property ? rawurlencode('Halo FIND, saya ingin tanya properti ' . $property['title']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $property ? e($property['title']) : 'Property Not Found' ?> | FIND</title>
    <meta name="description" content="<?= $property ? e($property['short_description']) : 'Luxury property details by FIND.' ?>">
    <meta property="og:title" content="<?= $property ? e($property['title']) : 'Property Not Found' ?>">
    <meta property="og:image" content="<?= $property ? e($property['thumbnail']) : '' ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php $navBase = '../'; $isOverlay = false; include __DIR__ . '/../includes/navbar.php'; ?>

    <main class="property-detail-page">
        <?php if ($property): ?>
            <section class="property-gallery">
                <div class="swiper luxury-gallery">
                    <div class="swiper-wrapper">
                        <?php foreach ($images as $image): ?>
                            <div class="swiper-slide">
                                <img src="<?= e($image['image']) ?>" alt="<?= e($property['title']) ?>" loading="lazy">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
                <div class="gallery-caption">
                    <p class="section-label"><?= e($property['status']) ?> / <?= e($property['property_type']) ?></p>
                    <h1><?= e($property['title']) ?></h1>
                    <p><?= e($property['location']) ?></p>
                    <div class="detail-quickbar">
                        <span><?= e(rupiah($property['price'])) ?></span>
                        <span><?= (int) $property['bedrooms'] ?> Beds</span>
                        <span><?= (int) $property['bathrooms'] ?> Baths</span>
                        <span><?= e($property['area']) ?></span>
                    </div>
                </div>
            </section>

            <section class="property-detail-layout">
                <div class="property-detail-main">
                    <div class="detail-price-row">
                        <strong><?= e(rupiah($property['price'])) ?></strong>
                        <a class="primary-action" href="https://wa.me/6281270001122?text=<?= $whatsappText ?>" target="_blank" rel="noopener">WhatsApp Agent</a>
                    </div>

                    <div class="detail-grid">
                        <article><span><?= (int) $property['bedrooms'] ?></span>Bedrooms</article>
                        <article><span><?= (int) $property['bathrooms'] ?></span>Bathrooms</article>
                        <article><span><?= (int) $property['garage'] ?></span>Garage</article>
                        <article><span><?= e($property['area']) ?></span>Area</article>
                    </div>

                    <section class="detail-copy">
                        <p class="section-label">Overview</p>
                        <h2>Luxury property, curated for modern living.</h2>
                        <p><?= e($property['description']) ?></p>
                    </section>

                    <section class="amenities-grid">
                        <article><span>01</span>Private Viewing</article>
                        <article><span>02</span>Legal Assistance</article>
                        <article><span>03</span>Mortgage Advisory</article>
                        <article><span>04</span>Investment Review</article>
                    </section>

                    <section class="map-panel">
                        <p class="section-label">Map</p>
                        <h2><?= e($property['location']) ?></h2>
                        <iframe title="Property map" loading="lazy" src="https://www.google.com/maps?q=<?= rawurlencode($property['location']) ?>&output=embed"></iframe>
                    </section>

                    <?php if ($related): ?>
                        <section>
                            <div class="section-heading">
                                <div>
                                    <p class="section-label">Related</p>
                                    <h2>Similar Properties</h2>
                                </div>
                            </div>
                            <div class="listing-grid">
                                <?php foreach ($related as $item): ?>
                                    <article class="property-card">
                                        <a href="detail.php?slug=<?= e($item['slug']) ?>"><img src="<?= e($item['thumbnail']) ?>" alt="<?= e($item['title']) ?>" loading="lazy"></a>
                                        <div class="property-body">
                                            <div class="property-meta"><span><?= e($item['status']) ?></span><span><?= e($item['property_type']) ?></span></div>
                                            <h3><a href="detail.php?slug=<?= e($item['slug']) ?>"><?= e($item['title']) ?></a></h3>
                                            <p class="property-location"><?= e($item['location']) ?></p>
                                            <strong><?= e(rupiah($item['price'])) ?></strong>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>
                </div>

                <aside class="inquiry-card">
                    <p class="section-label">Inquiry</p>
                    <h3>Schedule a private viewing</h3>
                    <div class="advisor-mini">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=220&q=80" alt="FIND property advisor" loading="lazy">
                        <div>
                            <strong>Alya Prameswari</strong>
                            <span>Senior Property Advisor</span>
                        </div>
                    </div>
                    <?php if ($sent): ?><p class="success-message">Inquiry sent. Our advisor will contact you shortly.</p><?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <label>Name<input name="name" required></label>
                        <label>Phone<input name="phone" required></label>
                        <label>Email<input type="email" name="email" required></label>
                        <label>Message<textarea name="message" rows="4" required>I want to schedule a private viewing for <?= e($property['title']) ?>.</textarea></label>
                        <button type="submit">Send Inquiry</button>
                    </form>
                </aside>
            </section>
        <?php else: ?>
            <section class="page-shell">
                <div class="page-title">
                    <p class="section-label">404</p>
                    <h1>Property not found.</h1>
                    <a class="primary-action" href="../properties.php">Back to Properties</a>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php $navBase = '../'; include __DIR__ . '/../includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        new Swiper('.luxury-gallery', {
            loop: true,
            speed: 900,
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
        });
    </script>
</body>
</html>
