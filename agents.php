<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';

$agents = $pdo ? $pdo->query('SELECT * FROM agents ORDER BY created_at DESC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agents | FIND</title>
    <meta name="description" content="Meet FIND real estate advisors for buying, selling, renting, and property investment guidance.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php $navBase = ''; $isOverlay = false; include __DIR__ . '/includes/navbar.php'; ?>

    <main class="agents-page">
        <section class="agents-hero">
            <div>
                <p class="section-label">Advisor Network</p>
                <h1>Real humans. Real guidance.</h1>
                <p>FIND advisors combine market instinct, transaction discipline, and calm communication so every client understands the next best move.</p>
            </div>
            <aside class="agents-hero-card">
                <span><?= count($agents) ?></span>
                <strong>Active Advisors</strong>
                <p>Specialists across residential, investment, commercial, and relocation needs.</p>
            </aside>
        </section>

        <section class="advisor-method">
            <div>
                <p class="section-label">How Advisors Work</p>
                <h2>Not sales pressure. A guided decision room.</h2>
            </div>
            <div class="advisor-method-grid">
                <article><span>01</span><h3>Listen First</h3><p>We map your lifestyle, timing, financing, and concerns before showing options.</p></article>
                <article><span>02</span><h3>Curate Hard</h3><p>Every shortlist is filtered by location, price logic, legal readiness, and daily usability.</p></article>
                <article><span>03</span><h3>Negotiate Cleanly</h3><p>We keep documents, offer strategy, follow-up, and handover moving in one clear path.</p></article>
            </div>
        </section>

        <section class="agents-directory">
            <div class="section-heading">
                <div>
                    <p class="section-label">Meet The Team</p>
                    <h2>Advisors for every kind of move.</h2>
                </div>
                <a class="text-action" href="contact.php">Talk to an advisor</a>
            </div>

            <div class="agent-grid premium-agent-grid">
                <?php if ($agents): ?>
                    <?php foreach ($agents as $agent): ?>
                        <article class="agent-card premium-agent-card">
                            <img src="<?= e($agent['photo_url']) ?>" alt="<?= e($agent['name']) ?>" loading="lazy">
                            <div>
                                <span><?= e($agent['role']) ?></span>
                                <h3><?= e($agent['name']) ?></h3>
                                <p><?= e($agent['bio']) ?></p>
                                <div class="agent-contact-row">
                                    <a href="mailto:<?= e($agent['email']) ?>"><?= e($agent['email']) ?></a>
                                    <a href="tel:<?= e($agent['phone']) ?>"><?= e($agent['phone']) ?></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Belum ada data agent. Tambahkan agent dari admin panel.</p>
                <?php endif; ?>
            </div>
        </section>

        <section class="agent-join-cta">
            <div>
                <p class="section-label">For Agents</p>
                <h2>Build a better advisory career with FIND.</h2>
                <p>Tools, content, listing strategy, and client systems for agents who want to work at a premium standard.</p>
            </div>
            <a class="primary-action" href="contact.php">Join The Network</a>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
