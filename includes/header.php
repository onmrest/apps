<?php
/**
 * كارز اوكشن - Common Header / Navbar
 * Variables expected: $pageTitle, $activePage
 */
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';

$siteName = getSetting('site_name', 'كارز اوكشن');
$phone    = getSetting('phone');
$whatsapp = getSetting('whatsapp');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $siteName : $siteName;
$activePage = $activePage ?? 'home';

$navItems = [
    ['href' => 'index.php',        'label' => 'الرئيسية',    'key' => 'home'],
    ['href' => 'cars.php',         'label' => 'جميع السيارات', 'key' => 'cars'],
    ['href' => 'buy.php',          'label' => 'شراء مباشر',  'key' => 'buy'],
    ['href' => 'bid.php',          'label' => 'مزاد السيارات', 'key' => 'bid'],
    ['href' => 'kr.php',           'label' => 'السوق الكوري', 'key' => 'kr'],
    ['href' => 'us.php',           'label' => 'السوق الأمريكي', 'key' => 'us'],
    ['href' => 'how-we-work.php',  'label' => 'كيف نعمل',    'key' => 'how'],
    ['href' => 'reviews.php',      'label' => 'آراء العملاء', 'key' => 'reviews'],
    ['href' => 'contact.php',      'label' => 'اتصل بنا',    'key' => 'contact'],
];

// Determine base path for links
$depth = (basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'admin' ||
          basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'api') ? '../' : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h($siteName) ?> - <?= h(getSetting('site_tagline')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $depth ?>css/style.css">
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="<?= $depth ?>index.php" class="navbar__logo">
            <span class="logo__icon">🚗</span>
            <span class="logo__text"><?= h($siteName) ?></span>
        </a>
        <ul class="navbar__links" id="navLinks">
            <?php foreach ($navItems as $item): ?>
            <li>
                <a href="<?= $depth . $item['href'] ?>"
                   class="nav-link<?= $activePage === $item['key'] ? ' active' : '' ?>">
                    <?= h($item['label']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <div style="display:flex;align-items:center;gap:12px;">
            <?php if (!empty($whatsapp)): ?>
            <a href="https://wa.me/<?= h($whatsapp) ?>" target="_blank" class="btn btn--primary btn--sm" style="display:none;" id="navWhatsapp">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                واتساب
            </a>
            <?php endif; ?>
            <button class="navbar__toggle" id="navToggle" aria-label="القائمة">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>
