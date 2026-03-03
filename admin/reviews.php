<?php
require_once __DIR__ . '/_auth.php';

// Handle actions
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    getDB()->prepare("UPDATE reviews SET status='approved' WHERE id=?")->execute([(int)$_GET['approve']]);
    header('Location: reviews.php?updated=1'); exit;
}
if (isset($_GET['reject']) && is_numeric($_GET['reject'])) {
    getDB()->prepare("UPDATE reviews SET status='rejected' WHERE id=?")->execute([(int)$_GET['reject']]);
    header('Location: reviews.php?updated=1'); exit;
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    getDB()->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: reviews.php?deleted=1'); exit;
}
if (isset($_GET['toggle_featured']) && is_numeric($_GET['toggle_featured'])) {
    getDB()->prepare("UPDATE reviews SET featured = 1 - featured WHERE id=?")->execute([(int)$_GET['toggle_featured']]);
    header('Location: reviews.php?updated=1'); exit;
}

$filter = $_GET['filter'] ?? 'all';
$where  = $filter === 'pending' ? "WHERE status='pending'" : ($filter === 'approved' ? "WHERE status='approved'" : '');
$reviews = getDB()->query("SELECT * FROM reviews $where ORDER BY created_at DESC")->fetchAll();

adminHeader('إدارة التقييمات', 'reviews');
?>

<?php if (isset($_GET['updated'])): ?><div class="admin-alert admin-alert--success">✅ تم التحديث</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="admin-alert admin-alert--success">✅ تم الحذف</div><?php endif; ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div style="display:flex;gap:8px;">
        <a href="reviews.php" class="btn btn--sm <?= $filter==='all'?'btn--primary':'btn--outline' ?>">الكل</a>
        <a href="reviews.php?filter=pending"  class="btn btn--sm <?= $filter==='pending'?'btn--primary':'btn--outline' ?>">معلق</a>
        <a href="reviews.php?filter=approved" class="btn btn--sm <?= $filter==='approved'?'btn--primary':'btn--outline' ?>">معتمد</a>
    </div>
    <span style="color:var(--text-muted);font-size:.9rem;"><?= count($reviews) ?> تقييم</span>
</div>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>العميل</th><th>البلد</th><th>التقييم</th><th>التعليق</th><th>الحالة</th><th>مميز</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php if (empty($reviews)): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد تقييمات</td></tr>
            <?php else: ?>
            <?php foreach ($reviews as $rev): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;background:rgba(201,168,76,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary);flex-shrink:0;"><?= h($rev['avatar_initials']?:mb_substr($rev['name'],0,1)) ?></div>
                        <span style="font-weight:600;"><?= h($rev['name']) ?></span>
                    </div>
                </td>
                <td><?= h($rev['country']) ?></td>
                <td>
                    <div style="display:flex;gap:2px;">
                        <?php for ($i=1;$i<=5;$i++) echo '<span style="color:'.($i<=$rev['rating']?'var(--primary)':'rgba(255,255,255,.15)').'">★</span>'; ?>
                    </div>
                </td>
                <td style="max-width:200px;"><span class="admin-text-muted"><?= h(mb_substr($rev['text'],0,80)) ?>...</span></td>
                <td>
                    <span class="admin-status admin-status--<?= h($rev['status']) ?>"><?= $rev['status']==='pending'?'معلق':($rev['status']==='approved'?'معتمد':'مرفوض') ?></span>
                </td>
                <td>
                    <a href="reviews.php?toggle_featured=<?= $rev['id'] ?>" title="تغيير التمييز">
                        <span style="font-size:1.2rem;color:<?= $rev['featured']?'var(--primary)':'rgba(255,255,255,.2)' ?>;">★</span>
                    </a>
                </td>
                <td class="admin-text-muted"><?= date('d/m/Y', strtotime($rev['created_at'])) ?></td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <?php if ($rev['status']!=='approved'): ?>
                        <a href="reviews.php?approve=<?= $rev['id'] ?>" class="admin-btn-icon" style="color:#27ae60;" title="قبول">✓</a>
                        <?php endif; ?>
                        <?php if ($rev['status']!=='rejected'): ?>
                        <a href="reviews.php?reject=<?= $rev['id'] ?>" class="admin-btn-icon" style="color:#e67e22;" title="رفض">✗</a>
                        <?php endif; ?>
                        <a href="reviews.php?delete=<?= $rev['id'] ?>" class="admin-btn-icon admin-btn-icon--danger" title="حذف"
                           onclick="return confirm('حذف هذا التقييم؟')">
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
