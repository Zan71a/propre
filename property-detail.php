<?php
$slug = $_GET['slug'] ?? '';
header('Location: property/detail.php?slug=' . urlencode($slug), true, 301);
exit;
