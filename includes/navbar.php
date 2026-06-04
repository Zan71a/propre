<?php
$navBase = $navBase ?? '';
$isOverlay = $isOverlay ?? false;
?>
<header class="site-header <?= $isOverlay ? '' : 'page-header' ?>">
    <a class="brand" href="<?= e($navBase) ?>index.php" aria-label="FIND Home"><span>FIND</span></a>
    <nav class="nav-links" aria-label="Main navigation">
        <a href="<?= e($navBase) ?>properties.php">Search</a>
        <a href="<?= e($navBase) ?>properties.php">Properties</a>
        <a href="<?= e($navBase) ?>agents.php">Agents</a>
        <a class="has-caret" href="<?= e($navBase) ?>about.php">Resources</a>
        <a class="has-caret" href="<?= e($navBase) ?>about.php">About</a>
        <a href="<?= e($navBase) ?>contact.php">Contact</a>
    </nav>
    <a class="portal-link" href="<?= e($navBase) ?>admin/login.php">Sign In</a>
</header>
