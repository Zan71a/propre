<?php require __DIR__ . '/includes/helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | FIND</title>
    <meta name="description" content="FIND is a premium real estate advisory for modern buyers, sellers, renters, and property investors.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php $navBase = ''; $isOverlay = false; include __DIR__ . '/includes/navbar.php'; ?>

    <main class="about-page">
        <section class="about-hero">
            <div>
                <p class="section-label">About FIND</p>
                <h1>Real estate, rewired for modern movers.</h1>
                <p>We blend advisory, market context, legal discipline, and human support so every move feels clear from first search to final handover.</p>
            </div>
        </section>

        <section class="about-manifesto">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=84" alt="Premium residential interior">
            </div>
            <div class="about-copy">
                <p class="section-label">Our Point of View</p>
                <h2>Property decisions should feel calm, not chaotic.</h2>
                <p>FINDRA exists for people who want more than listing links. We look at the life behind the property: commute, family plans, asset value, legal readiness, neighborhood rhythm, and the small details that change daily living.</p>
                <div class="about-values">
                    <article><span>01</span><h3>Clarity</h3><p>We explain tradeoffs clearly before you commit.</p></article>
                    <article><span>02</span><h3>Discipline</h3><p>We check documents, price logic, and timing.</p></article>
                    <article><span>03</span><h3>Taste</h3><p>We curate properties that fit real lifestyle goals.</p></article>
                </div>
            </div>
        </section>

        <section class="about-numbers">
            <article><strong>420+</strong><span>client moves guided</span></article>
            <article><strong>18</strong><span>prime neighborhoods covered</span></article>
            <article><strong>96%</strong><span>client satisfaction</span></article>
            <article><strong>24h</strong><span>advisor response target</span></article>
        </section>

        <section class="about-process">
            <div>
                <p class="section-label">What We Handle</p>
                <h2>From first shortlist to closing table.</h2>
            </div>
            <div class="about-process-list">
                <article><h3>Buyer Advisory</h3><p>Area comparison, viewing schedule, negotiation, KPR support, and document checks.</p></article>
                <article><h3>Seller Strategy</h3><p>Pricing, photo direction, listing positioning, buyer follow-up, and offer management.</p></article>
                <article><h3>Rental Placement</h3><p>Unit search, contract review, move-in readiness, and condition documentation.</p></article>
                <article><h3>Investment Review</h3><p>Yield logic, resale potential, tenant profile, renovation upside, and risk notes.</p></article>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
