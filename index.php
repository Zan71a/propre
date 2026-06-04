<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';

$filters = [
    'location' => trim($_GET['location'] ?? ''),
    'purpose' => trim($_GET['purpose'] ?? ''),
    'type' => trim($_GET['type'] ?? ''),
    'budget' => trim($_GET['budget'] ?? ''),
];

$properties = [
    [
        'title' => 'Rumah Modern Dekat MRT Cipete',
        'location' => 'Jakarta Selatan',
        'purpose' => 'Beli',
        'type' => 'Rumah',
        'price' => 2750000000,
        'bedrooms' => 4,
        'bathrooms' => 3,
        'area_sqm' => 185,
        'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
        'short_description' => 'Rumah keluarga dengan layout terang, carport dua mobil, dan akses cepat ke koridor MRT.',
    ],
    [
        'title' => 'Apartemen City View Kuningan',
        'location' => 'Jakarta Selatan',
        'purpose' => 'Sewa',
        'type' => 'Apartemen',
        'price' => 145000000,
        'bedrooms' => 2,
        'bathrooms' => 2,
        'area_sqm' => 88,
        'image_url' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=80',
        'short_description' => 'Unit fully furnished dengan balkon, fasilitas lengkap, dan jarak pendek ke kawasan bisnis.',
    ],
    [
        'title' => 'Ruko Strategis BSD Boulevard',
        'location' => 'BSD',
        'purpose' => 'Beli',
        'type' => 'Ruko',
        'price' => 3900000000,
        'bedrooms' => 0,
        'bathrooms' => 2,
        'area_sqm' => 210,
        'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=900&q=80',
        'short_description' => 'Ruko dua lantai di jalur aktif, cocok untuk kantor, showroom, atau bisnis kuliner.',
    ],
];

$testimonials = [
    ['client_name' => 'Rania Putri', 'quote' => 'Timnya sangat sabar, dari awal kami bingung area sampai akhirnya dapat rumah yang pas dengan sekolah anak.'],
    ['client_name' => 'Daniel Wijaya', 'quote' => 'Listing apartemen saya terjual cepat karena pricing dan foto promosinya benar-benar disiapkan.'],
    ['client_name' => 'Mei Kartika', 'quote' => 'Saya suka karena tidak dipaksa. Semua opsi dijelaskan plus-minusnya, jadi keputusan terasa aman.'],
];

$articles = [
    ['published_at' => '2026-05-10', 'title' => 'Area komuter Jakarta yang makin dicari keluarga muda', 'summary' => 'Akses transportasi, sekolah, dan ruang hijau mulai jadi kombinasi utama dalam pencarian rumah keluarga.'],
    ['published_at' => '2026-04-22', 'title' => 'Checklist dokumen sebelum membeli rumah pertama', 'summary' => 'Dari sertifikat sampai pajak, ini dokumen yang perlu aman sebelum kamu tanda tangan.'],
    ['published_at' => '2026-03-18', 'title' => 'Kapan waktu terbaik menjual properti investasi?', 'summary' => 'Membaca momentum pasar, kesiapan unit, dan strategi harga agar hasil penjualan lebih optimal.'],
];

if ($pdo) {
    $where = [];
    $params = [];

    if ($filters['location'] !== '') {
        $where[] = 'location LIKE :location';
        $params['location'] = '%' . $filters['location'] . '%';
    }

    if ($filters['purpose'] !== '') {
        $where[] = 'purpose = :purpose';
        $params['purpose'] = $filters['purpose'];
    }

    if ($filters['type'] !== '') {
        $where[] = 'type = :type';
        $params['type'] = $filters['type'];
    }

    if ($filters['budget'] !== '') {
        [$minBudget, $maxBudget] = array_pad(explode('-', $filters['budget']), 2, null);
        if ($minBudget !== null && is_numeric($minBudget)) {
            $where[] = 'price >= :min_budget';
            $params['min_budget'] = (int) $minBudget;
        }
        if ($maxBudget !== null && is_numeric($maxBudget)) {
            $where[] = 'price <= :max_budget';
            $params['max_budget'] = (int) $maxBudget;
        }
    }

    $sql = 'SELECT properties.*, properties.type AS property_type FROM properties';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY is_featured DESC, created_at DESC LIMIT 9';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $properties = $statement->fetchAll();

    $testimonials = $pdo->query('SELECT testimonials.*, testimonials.quote AS testimonial_quote FROM testimonials ORDER BY created_at DESC LIMIT 3')->fetchAll();
    $articles = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC LIMIT 3')->fetchAll();
}

$resultLabel = count($properties) . ' properti ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FINDRA | Properti yang Menggerakkan Hidupmu</title>
    <meta name="description" content="Luxury real estate digital experience for premium homes, expert agents, and property discovery.">
    <meta property="og:title" content="FIND Luxury Real Estate">
    <meta property="og:description" content="Discover premium properties with world-class experiences.">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="#top" aria-label="FIND Home"><span>FIND</span></a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="#search">Search</a>
            <a href="properties.php">Properties</a>
            <a href="agents.php">Agents</a>
            <a class="has-caret" href="properties.php">Paperwork</a>
            <a class="has-caret" href="about.php">Resources</a>
            <a class="has-caret" href="#contact">About</a>
        </nav>
        <a class="portal-link" href="#contact">Sign In</a>
    </header>

    <main id="top">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-media" aria-hidden="true"></div>
            <div class="hero-tron" aria-hidden="true">
                <span style="--image: url('https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=700&q=78'); --delay: 0s;"></span>
                <span style="--image: url('https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=700&q=78'); --delay: -2s;"></span>
                <span style="--image: url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=700&q=78'); --delay: -4s;"></span>
                <span style="--image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=700&q=78'); --delay: -6s;"></span>
                <span style="--image: url('https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=700&q=78'); --delay: -8s;"></span>
                <span style="--image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=700&q=78'); --delay: -10s;"></span>
            </div>
            <div class="hero-copy">
                <p class="eyebrow">Luxury Real Estate Advisory</p>
                <h1 id="hero-title">Your Window to Luxury Living</h1>
                <p>Search curated homes, private residences, and investment properties with advisors who understand what comes next.</p>
                <div class="hero-actions">
                    <a class="primary-action" href="#search">Explore Properties</a>
                    <a class="outline-action" href="contact.php">Contact Agent</a>
                </div>
                <form class="hero-search" action="properties.php" method="get">
                    <input name="location" placeholder="City, neighborhood, address">
                    <select name="type">
                        <option value="">Any Type</option>
                        <option>Villa</option>
                        <option>Penthouse</option>
                        <option>Rumah</option>
                        <option>Apartemen</option>
                        <option>Ruko</option>
                    </select>
                    <button type="submit">Search</button>
                </form>
            </div>
        </section>

        <?php if (!$pdo): ?>
            <aside class="db-alert">
                Database belum tersambung. Import <strong>database.sql</strong> ke MySQL, lalu cek konfigurasi di <strong>config/database.php</strong>.
            </aside>
        <?php endif; ?>

        <section class="market-panel" aria-label="Market overview">
            <div class="market-copy">
                <p class="section-label">Curated Selection</p>
                <h2>Homes chosen for lifestyle, value, and long-term confidence.</h2>
                <p>Every listing is reviewed through location strength, architecture, legal readiness, and the day-to-day experience of living there.</p>
                <a class="text-action" href="properties.php">View all properties</a>
            </div>
            <div class="market-visual">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1100&q=84" alt="Luxury living room with premium interior">
                <div class="stats-strip">
                    <article><strong data-counter="420">420</strong><span>Luxury transactions</span></article>
                    <article><strong data-counter="18">18</strong><span>Prime neighborhoods</span></article>
                    <article><strong data-counter="96">96</strong><span>Client satisfaction</span></article>
                </div>
            </div>
        </section>

        <section class="image-gallery-section" aria-labelledby="image-gallery-title">
            <div class="image-gallery-intro">
                <h2 id="image-gallery-title">Our Latest Creations</h2>
                <p>A visual collection of our most recent works, each space shaped with intention, emotion, and style.</p>
            </div>
            <div class="image-gallery-strip" aria-label="Interior inspiration gallery">
                <figure>
                    <img src="https://images.unsplash.com/photo-1719368472026-dc26f70a9b76?q=80&h=800&w=800&auto=format&fit=crop" alt="Bright bedroom interior with framed art">
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1649265825072-f7dd6942baed?q=80&h=800&w=800&auto=format&fit=crop" alt="Warm bedroom detail with neutral bedding">
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1555212697-194d092e3b8f?q=80&h=800&w=800&auto=format&fit=crop" alt="Minimal home office with large window">
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1729086046027-09979ade13fd?q=80&h=800&w=800&auto=format&fit=crop" alt="Modern lounge with sculptural lighting">
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1601568494843-772eb04aca5d?q=80&h=800&w=800&auto=format&fit=crop" alt="Living room with leather sofa and wall art">
                </figure>
                <figure>
                    <img src="https://images.unsplash.com/photo-1585687501004-615dfdfde7f1?q=80&h=800&w=800&auto=format&fit=crop" alt="Soft lounge chair in a calm interior">
                </figure>
            </div>
        </section>

        <section class="search-panel" id="search" aria-label="Pencarian properti">
            <div class="search-kicker">
                <p class="section-label">Refine Search</p>
                <h2>Tell us what you are looking for.</h2>
            </div>
            <form class="property-search" action="index.php#listings" method="get">
                <label>
                    Location
                    <input type="text" name="location" value="<?= e($filters['location']) ?>" placeholder="Jakarta Selatan, BSD, Bandung">
                </label>
                <label>
                    Intent
                    <select name="purpose">
                        <option value="">Any</option>
                        <?php foreach (['Beli', 'Sewa', 'Jual'] as $purpose): ?>
                            <option value="<?= e($purpose) ?>" <?= $filters['purpose'] === $purpose ? 'selected' : '' ?>><?= e($purpose) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Type
                    <select name="type">
                        <option value="">Any</option>
                        <?php foreach (['Rumah', 'Apartemen', 'Ruko', 'Tanah'] as $type): ?>
                            <option value="<?= e($type) ?>" <?= $filters['type'] === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Budget
                    <select name="budget">
                        <option value="">Any</option>
                        <option value="0-1000000000" <?= $filters['budget'] === '0-1000000000' ? 'selected' : '' ?>>Under Rp1 M</option>
                        <option value="1000000000-3000000000" <?= $filters['budget'] === '1000000000-3000000000' ? 'selected' : '' ?>>Rp1 M - Rp3 M</option>
                        <option value="3000000000-7000000000" <?= $filters['budget'] === '3000000000-7000000000' ? 'selected' : '' ?>>Rp3 M - Rp7 M</option>
                        <option value="7000000000-" <?= $filters['budget'] === '7000000000-' ? 'selected' : '' ?>>Rp7 M+</option>
                    </select>
                </label>
                <button type="submit">Search</button>
            </form>
        </section>

        <section class="listings" id="listings">
            <div class="section-heading">
                <div>
                    <p class="section-label">Featured Properties</p>
                    <h2>Explore signature homes.</h2>
                </div>
                <p class="result-count"><?= e($resultLabel) ?></p>
            </div>
            <div class="listing-grid home-showcase">
                <?php if ($properties): ?>
                    <?php foreach ($properties as $property): ?>
                        <article class="property-card">
                            <img src="<?= e($property['image_url']) ?>" alt="<?= e($property['title']) ?>">
                            <div class="property-body">
                                <div class="property-meta">
                                    <span><?= e($property['purpose']) ?></span>
                                    <span><?= e($property['property_type'] ?? $property['type'] ?? '') ?></span>
                                </div>
                                <h3><?= e($property['title']) ?></h3>
                                <p class="property-location"><?= e($property['location']) ?></p>
                                <p><?= e($property['short_description']) ?></p>
                                <div class="property-facts">
                                    <span><?= (int) $property['bedrooms'] ?> KT</span>
                                    <span><?= (int) $property['bathrooms'] ?> KM</span>
                                    <span><?= (int) $property['area_sqm'] ?> m2</span>
                                </div>
                                <strong><?= e(rupiah((int) $property['price'])) ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Belum ada properti yang cocok. Coba longgarkan filter pencarian.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="advisory-stage" aria-labelledby="advisory-title">
            <div class="advisory-copy">
                <p class="section-label">Private Advisory</p>
                <h2 id="advisory-title">A calmer way to buy, sell, and move.</h2>
                <p>Kami bantu kamu membaca area, legal, harga, potensi investasi, sampai negosiasi. Jadi keputusan properti terasa jelas, bukan terburu-buru.</p>
                <div class="advisory-actions">
                    <a class="primary-action" href="contact.php">Book Consultation</a>
                    <a class="outline-action" href="about.php">How We Work</a>
                </div>
            </div>
            <div class="advisory-board">
                <article>
                    <span>01</span>
                    <h3>Discovery</h3>
                    <p>Kami petakan kebutuhan hidup, budget, target waktu, dan risiko yang perlu dijaga.</p>
                </article>
                <article>
                    <span>02</span>
                    <h3>Shortlist</h3>
                    <p>Listing dikurasi, dibandingkan, lalu hanya opsi paling kuat yang kamu lihat.</p>
                </article>
                <article>
                    <span>03</span>
                    <h3>Due Diligence</h3>
                    <p>Dokumen, harga pasar, kondisi unit, dan readiness transaksi dicek lebih dulu.</p>
                </article>
                <article>
                    <span>04</span>
                    <h3>Closing</h3>
                    <p>Negosiasi, jadwal viewing, notaris, dan proses serah terima dibuat rapi.</p>
                </article>
            </div>
        </section>

        <section class="agent-showcase" aria-label="Agent spotlight">
            <div class="agent-portrait">
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=84" alt="FIND senior real estate advisor">
                <div>
                    <strong>Arman Wicaksono</strong>
                    <span>Principal Advisor, South Jakarta</span>
                </div>
            </div>
            <div class="agent-copy">
                <p class="section-label">Advisor Led</p>
                <h2>Not just browsing. Guided decisions.</h2>
                <p>Setiap klien pegang satu advisor utama. Kamu tidak perlu ulang cerita, tidak perlu menebak next step, dan tidak perlu merasa dikejar closing.</p>
                <div class="agent-metrics">
                    <article><strong>12+</strong><span>years market experience</span></article>
                    <article><strong>38</strong><span>active premium listings</span></article>
                    <article><strong>4.9</strong><span>client advisory rating</span></article>
                </div>
            </div>
        </section>

        <section class="proof-section" aria-labelledby="testimonial-title">
            <div class="proof-intro">
                <p class="section-label">Client Notes</p>
                <h2 id="testimonial-title">Real decisions, handled with care.</h2>
            </div>
            <div class="proof-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                    <blockquote>
                        <p>"<?= e($testimonial['testimonial_quote'] ?? $testimonial['quote'] ?? '') ?>"</p>
                        <cite><?= e($testimonial['client_name']) ?></cite>
                    </blockquote>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="closing-cta">
            <div>
                <p class="section-label">Start Private Search</p>
                <h2>Tell us the life you want next. We'll curate the right property around it.</h2>
            </div>
            <a class="primary-action" href="#contact">Let's Get Started</a>
        </section>
    </main>

    <?php $navBase = ''; include __DIR__ . '/includes/footer.php'; ?>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "RealEstateAgent",
            "name": "FIND Luxury Real Estate",
            "url": "http://localhost/web1/",
            "address": "Jl. Senopati No. 12, Jakarta Selatan",
            "telephone": "+62 21 5550 8821"
        }
    </script>
</body>
</html>


