<?php
/**
 * Admin authentication check — include at top of every admin page
 */
session_start();
require_once dirname(__DIR__) . '/includes/functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['admin_name'] ?? 'المدير';

function adminHeader(string $pageTitle, string $activePage = ''): void {
    global $adminName;
    $siteName = getSetting('site_name', 'كارز اوكشن');
    $db = getDB();
    $newMessages = (int)$db->query("SELECT COUNT(*) FROM messages WHERE status='new'")->fetchColumn();
    $pendingReviews = (int)$db->query("SELECT COUNT(*) FROM reviews WHERE status='pending'")->fetchColumn();
    $pendingBids = (int)$db->query("SELECT COUNT(*) FROM bids WHERE status='pending'")->fetchColumn();
    ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> | لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-body">

<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__logo">
        <span style="font-size:1.5rem;">🚗</span>
        <span class="logo__text" style="font-size:1.1rem;"><?= h($siteName) ?></span>
    </div>

    <nav class="admin-nav">
        <a href="index.php"    class="admin-nav__item <?= $activePage==='dashboard'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            لوحة التحكم
        </a>
        <a href="cars.php"     class="admin-nav__item <?= $activePage==='cars'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3m-3 7h8a2 2 0 002-2v-6a2 2 0 00-2-2h-1l-2-3H9l-2 3H5a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
            إدارة السيارات
        </a>
        <a href="reviews.php"  class="admin-nav__item <?= $activePage==='reviews'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
            التقييمات
            <?php if ($pendingReviews > 0): ?><span class="admin-badge"><?= $pendingReviews ?></span><?php endif; ?>
        </a>
        <a href="messages.php" class="admin-nav__item <?= $activePage==='messages'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            الرسائل
            <?php if ($newMessages > 0): ?><span class="admin-badge"><?= $newMessages ?></span><?php endif; ?>
        </a>
        <a href="bids.php"     class="admin-nav__item <?= $activePage==='bids'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            عروض المزاد
            <?php if ($pendingBids > 0): ?><span class="admin-badge"><?= $pendingBids ?></span><?php endif; ?>
        </a>
        <a href="newsletter.php" class="admin-nav__item <?= $activePage==='newsletter'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2H2v20l4-4h16V2zm-5 9H7M15 7H7"/></svg>
            النشرة البريدية
        </a>
        <a href="settings.php" class="admin-nav__item <?= $activePage==='settings'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
            الإعدادات
        </a>
    </nav>

    <div class="admin-sidebar__footer">
        <a href="../index.php" target="_blank" style="color:var(--text-muted);font-size:.8rem;">← عرض الموقع</a>
        <a href="logout.php" class="admin-nav__item" style="color:#e74c3c;margin-top:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            تسجيل الخروج
        </a>
    </div>
</aside>

<div class="admin-main">
    <header class="admin-header">
        <button class="admin-toggle" id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div class="admin-header__title"><?= h($pageTitle) ?></div>
        <div class="admin-header__user">
            <span style="color:var(--text-muted);font-size:.9rem;">مرحباً، </span>
            <strong style="color:var(--white);"><?= h($adminName) ?></strong>
            <div style="width:36px;height:36px;background:var(--gradient);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;color:var(--dark);">
                <?= mb_substr($adminName, 0, 1) ?>
            </div>
        </div>
    </header>
    <div class="admin-content">
    <?php
}

function adminFooter(): void { ?>
    </div><!-- /admin-content -->
</div><!-- /admin-main -->
<script src="../js/admin.js"></script>
</body>
</html>
<?php }
