<?php
require_once __DIR__ . '/_auth.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    getDB()->prepare("DELETE FROM newsletter WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: newsletter.php?deleted=1'); exit;
}

$subscribers = getDB()->query("SELECT * FROM newsletter ORDER BY created_at DESC")->fetchAll();
$total  = count($subscribers);
$active = count(array_filter($subscribers, fn($s) => $s['status'] === 'active'));

adminHeader('النشرة البريدية', 'newsletter');
?>

<?php if (isset($_GET['deleted'])): ?><div class="admin-alert admin-alert--success">✅ تم الحذف</div><?php endif; ?>

<div class="admin-stats-grid" style="grid-template-columns:repeat(2,1fr);max-width:480px;margin-bottom:24px;">
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(201,168,76,.12);color:var(--primary);">📧</div>
        <div class="admin-stat-card__body"><span class="admin-stat-card__num"><?= $total ?></span><span class="admin-stat-card__label">إجمالي المشتركين</span></div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-card__icon" style="background:rgba(39,174,96,.12);color:#27ae60;">✅</div>
        <div class="admin-stat-card__body"><span class="admin-stat-card__num"><?= $active ?></span><span class="admin-stat-card__label">مشتركون نشطون</span></div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card__header"><h3>قائمة المشتركين</h3></div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>#</th><th>البريد الإلكتروني</th><th>الحالة</th><th>تاريخ الاشتراك</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php if (empty($subscribers)): ?>
            <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">لا يوجد مشتركون</td></tr>
            <?php else: ?>
            <?php foreach ($subscribers as $i => $sub): ?>
            <tr>
                <td class="admin-text-muted"><?= $i+1 ?></td>
                <td><a href="mailto:<?= h($sub['email']) ?>" style="color:var(--primary);"><?= h($sub['email']) ?></a></td>
                <td><span class="admin-status admin-status--<?= $sub['status']==='active'?'approved':'rejected' ?>"><?= $sub['status']==='active'?'نشط':'غير نشط' ?></span></td>
                <td class="admin-text-muted"><?= date('d/m/Y', strtotime($sub['created_at'])) ?></td>
                <td>
                    <a href="newsletter.php?delete=<?= $sub['id'] ?>" class="admin-btn-icon admin-btn-icon--danger" title="حذف"
                       onclick="return confirm('حذف هذا المشترك؟')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php adminFooter(); ?>
