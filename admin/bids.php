<?php
require_once __DIR__ . '/_auth.php';

if (isset($_GET['accept']) && is_numeric($_GET['accept'])) {
    getDB()->prepare("UPDATE bids SET status='accepted' WHERE id=?")->execute([(int)$_GET['accept']]);
    header('Location: bids.php?updated=1'); exit;
}
if (isset($_GET['reject']) && is_numeric($_GET['reject'])) {
    getDB()->prepare("UPDATE bids SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    header('Location: bids.php?updated=1'); exit;
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    getDB()->prepare("DELETE FROM bids WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: bids.php?deleted=1'); exit;
}

$filter  = $_GET['filter'] ?? 'all';
$where   = $filter === 'pending' ? "WHERE b.status='pending'" : ($filter === 'accepted' ? "WHERE b.status='accepted'" : '');
$bids    = getDB()->query("SELECT b.*, c.name as car_name, c.starting_price FROM bids b LEFT JOIN cars c ON b.car_id=c.id $where ORDER BY b.created_at DESC")->fetchAll();

adminHeader('عروض المزاد', 'bids');
?>

<?php if (isset($_GET['updated'])): ?><div class="admin-alert admin-alert--success">✅ تم التحديث</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="admin-alert admin-alert--success">✅ تم الحذف</div><?php endif; ?>

<div style="display:flex;gap:8px;margin-bottom:20px;">
    <a href="bids.php" class="btn btn--sm <?= $filter==='all'?'btn--primary':'btn--outline' ?>">الكل</a>
    <a href="bids.php?filter=pending"  class="btn btn--sm <?= $filter==='pending'?'btn--primary':'btn--outline' ?>">معلق</a>
    <a href="bids.php?filter=accepted" class="btn btn--sm <?= $filter==='accepted'?'btn--primary':'btn--outline' ?>">مقبول</a>
</div>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>المزايد</th><th>الهاتف</th><th>السيارة</th><th>العرض</th><th>سعر البداية</th><th>الملاحظات</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php if (empty($bids)): ?>
            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد عروض</td></tr>
            <?php else: ?>
            <?php foreach ($bids as $bid): ?>
            <tr>
                <td style="font-weight:600;"><?= h($bid['bidder_name']) ?></td>
                <td><a href="tel:<?= h($bid['bidder_phone']) ?>" style="color:var(--primary);"><?= h($bid['bidder_phone']) ?></a></td>
                <td class="admin-text-muted"><?= h($bid['car_name'] ?? '—') ?></td>
                <td style="color:var(--primary);font-weight:700;"><?= h(formatPrice($bid['bid_amount'])) ?></td>
                <td class="admin-text-muted"><?= $bid['starting_price'] ? h(formatPrice($bid['starting_price'])) : '—' ?></td>
                <td class="admin-text-muted"><?= h(mb_substr($bid['notes'],0,40) ?: '—') ?></td>
                <td><span class="admin-status admin-status--<?= h($bid['status']) ?>"><?= $bid['status']==='pending'?'معلق':($bid['status']==='accepted'?'مقبول':'مرفوض') ?></span></td>
                <td class="admin-text-muted"><?= date('d/m/Y', strtotime($bid['created_at'])) ?></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <?php if ($bid['status']==='pending'): ?>
                        <a href="bids.php?accept=<?= $bid['id'] ?>" class="admin-btn-icon" style="color:#27ae60;" title="قبول">✓</a>
                        <a href="bids.php?reject=<?= $bid['id'] ?>" class="admin-btn-icon" style="color:#e67e22;" title="رفض">✗</a>
                        <?php endif; ?>
                        <?php if ($bid['bidder_phone']): ?>
                        <a href="https://wa.me/<?= h(preg_replace('/[^0-9+]/','',$bid['bidder_phone'])) ?>?text=بخصوص عرضك للسيارة" target="_blank" class="admin-btn-icon" style="color:#25d366;" title="واتساب">💬</a>
                        <?php endif; ?>
                        <a href="bids.php?delete=<?= $bid['id'] ?>" class="admin-btn-icon admin-btn-icon--danger" title="حذف" onclick="return confirm('حذف هذا العرض؟')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php adminFooter(); ?>
