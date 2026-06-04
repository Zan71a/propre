<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/helpers.php';

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf_token'] ?? '')) {
        $error = 'Sesi form tidak valid. Coba kirim ulang.';
    } elseif ($pdo) {
        $statement = $pdo->prepare('INSERT INTO inquiries (property_id, name, email, phone, message) VALUES (NULL, :name, :email, :phone, :message)');
        $statement->execute([
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ]);
        $sent = true;
    } else {
        $error = 'Database belum tersambung.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | FIND</title>
    <meta name="description" content="Contact FIND luxury real estate advisors for buying, selling, renting, and property investment.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php $navBase = ''; $isOverlay = false; include __DIR__ . '/includes/navbar.php'; ?>

    <main class="contact-page">
        <section class="contact-hero">
            <div>
                <p class="section-label">Private Inquiry</p>
                <h1>Let's find what moves you.</h1>
                <p>Tell us what you need. A FIND advisor will follow up with a practical next step, not a generic sales pitch.</p>
            </div>
            <aside>
                <span>24h</span>
                <strong>Response Target</strong>
                <p>For buyer, seller, rental, and investment inquiries.</p>
            </aside>
        </section>

        <section class="contact-layout premium-contact-layout">
            <div class="contact-intel">
                <p class="section-label">Reach FIND</p>
                <h2>Start with the right conversation.</h2>
                <p>Share your target area, budget range, timeline, and what you want to avoid. The clearer the brief, the sharper the shortlist.</p>
                <div class="contact-info-grid">
                    <article><span>Email</span><a href="mailto:hello@findra.test">hello@findra.test</a></article>
                    <article><span>Phone</span><a href="tel:+622155508821">+62 21 5550 8821</a></article>
                    <article><span>Office</span><p>Jl. Senopati No. 12, Jakarta Selatan</p></article>
                </div>
            </div>

            <form class="contact-form premium-contact-form" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <?php if ($sent): ?><p class="success-message">Pesan terkirim. Tim kami akan menghubungi kamu.</p><?php endif; ?>
                <?php if ($error): ?><p class="error-message"><?= e($error) ?></p><?php endif; ?>
                <label>Nama<input name="name" required placeholder="Nama lengkap"></label>
                <label>Email<input type="email" name="email" required placeholder="email@domain.com"></label>
                <label>Telepon<input name="phone" placeholder="+62"></label>
                <label>Pesan<textarea name="message" rows="5" required placeholder="Saya mencari rumah di Jakarta Selatan dengan budget..."></textarea></label>
                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
