<?php
require_once __DIR__ . '/_auth.php';
adminHeader('لوحة التحكم', 'dashboard');

$db = getDB();
$totalCars     = (int)$db->query("SELECT COUNT(*) FROM cars WHERE status='active'")->fetchColumn();
$totalMessages = (int)$db->query("SELECT COUNT(*) FROM messages WHERE status='new'")->fetchColumn();
$totalReviews  = (int)$db->query("SELECT COUNT(*) FROM reviews WHERE status='pending'")->fetchColumn();
$totalBids     = (int)$db->query("SELECT COUNT(*) FROM bids WHERE status='pending'")->fetchColumn();
$totalClients  = (int)$db->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$totalNewsletter = (int)$db->query("SELECT COUNT(*) FROM newsletter WHERE status='active'")->fetchColumn();

$recentMessages = $db->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentBids     = $db->query("SELECT b.*, c.name as car_name FROM bids b LEFT JOIN cars c ON b.car_id=c.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
?>

<!-- Stats Cards -->
<div class="admin-stats-grid">
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(201,168,76,.12);color:var(--primary);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3m-3 7h8a2 2 0 002-2v-6a2 2 0 00-2-2h-1l-2-3H9l-2 3H5a2 2 0 00-2 2v6a2 2 0 002 2h2"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalCars ?></span>
            <span class="admin-stat-card__label">سيارة نشطة</span>
        </div>
        <a href="cars.php" class="admin-stat-card__link">عرض الكل</a>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(231,76,60,.12);color:#e74c3c;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalMessages ?></span>
            <span class="admin-stat-card__label">رسائل جديدة</span>
        </div>
        <a href="messages.php" class="admin-stat-card__link">عرض الكل</a>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(52,152,219,.12);color:#3498db;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalReviews ?></span>
            <span class="admin-stat-card__label">تقييمات معلقة</span>
        </div>
        <a href="reviews.php" class="admin-stat-card__link">مراجعة</a>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(39,174,96,.12);color:#27ae60;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalBids ?></span>
            <span class="admin-stat-card__label">عروض مزاد جديدة</span>
        </div>
        <a href="bids.php" class="admin-stat-card__link">عرض الكل</a>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(155,89,182,.12);color:#9b59b6;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalClients ?></span>
            <span class="admin-stat-card__label">إجمالي المراسلات</span>
        </div>
        <a href="messages.php" class="admin-stat-card__link">عرض الكل</a>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(230,126,34,.12);color:#e67e22;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2H2v20l4-4h16V2z"/><line x1="7" y1="8" x2="15" y2="8"/><line x1="7" y1="12" x2="11" y2="12"/></svg>
        </div>
        <div class="admin-stat-card__body">
            <span class="admin-stat-card__num"><?= $totalNewsletter ?></span>
            <span class="admin-stat-card__label">مشترك نشرة</span>
        </div>
        <a href="newsletter.php" class="admin-stat-card__link">عرض الكل</a>
    </div>
</div>

<!-- Quick Actions -->
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:32px;">
    <a href="cars-add.php" class="btn btn--primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        إضافة سيارة جديدة
    </a>
    <a href="messages.php?filter=new" class="btn btn--outline">
        📩 الرسائل الجديدة (<?= $totalMessages ?>)
    </a>
    <a href="bids.php?filter=pending" class="btn btn--outline">
        🔨 عروض المزاد (<?= $totalBids ?>)
    </a>
</div>

<!-- Recent Tables -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <!-- Recent Messages -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h3>آخر الرسائل</h3>
            <a href="messages.php" class="admin-card__header-link">عرض الكل</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>الاسم</th><th>الموضوع</th><th>التاريخ</th><th></th></tr></thead>
                <tbody>
                <?php if (empty($recentMessages)): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--text-muted);">لا توجد رسائل</td></tr>
                <?php else: ?>
                <?php foreach ($recentMessages as $msg): ?>
                <tr>
                    <td style="font-weight:600;"><?= h($msg['name']) ?></td>
                    <td><span class="admin-text-muted"><?= h(mb_substr($msg['subject'], 0, 25)) ?></span></td>
                    <td><span class="admin-text-muted"><?= date('d/m', strtotime($msg['created_at'])) ?></span></td>
                    <td>
                        <?php if ($msg['status']==='new'): ?>
                        <span class="admin-status admin-status--new">جديد</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Bids -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h3>آخر عروض المزاد</h3>
            <a href="bids.php" class="admin-card__header-link">عرض الكل</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>المزايد</th><th>السيارة</th><th>العرض</th><th>الحالة</th></tr></thead>
                <tbody>
                <?php if (empty($recentBids)): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--text-muted);">لا توجد عروض</td></tr>
                <?php else: ?>
                <?php foreach ($recentBids as $bid): ?>
                <tr>
                    <td style="font-weight:600;"><?= h($bid['bidder_name']) ?></td>
                    <td><span class="admin-text-muted"><?= h(mb_substr($bid['car_name'] ?? '', 0, 20)) ?></span></td>
                    <td style="color:var(--primary);font-weight:700;"><?= h(formatPrice($bid['bid_amount'])) ?></td>
                    <td>
                        <span class="admin-status admin-status--<?= h($bid['status']) ?>"><?= $bid['status']==='pending'?'معلق':($bid['status']==='accepted'?'قبول':'رفض') ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php adminFooter(); ?>
