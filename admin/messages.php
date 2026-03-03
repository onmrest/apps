<?php
require_once __DIR__ . '/_auth.php';

// Mark as read
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    getDB()->prepare("UPDATE messages SET status='read' WHERE id=?")->execute([(int)$_GET['read']]);
    header('Location: messages.php?updated=1'); exit;
}
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    getDB()->prepare("DELETE FROM messages WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: messages.php?deleted=1'); exit;
}

// Bulk mark all as read
if (isset($_GET['readall'])) {
    getDB()->exec("UPDATE messages SET status='read' WHERE status='new'");
    header('Location: messages.php?updated=1'); exit;
}

$filter  = $_GET['filter'] ?? 'all';
$where   = $filter === 'new' ? "WHERE status='new'" : '';
$messages = getDB()->query("SELECT m.*, c.name as car_name FROM messages m LEFT JOIN cars c ON m.car_id=c.id $where ORDER BY m.created_at DESC")->fetchAll();

adminHeader('الرسائل الواردة', 'messages');
?>

<?php if (isset($_GET['updated'])): ?><div class="admin-alert admin-alert--success">✅ تم التحديث</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="admin-alert admin-alert--success">✅ تم الحذف</div><?php endif; ?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div style="display:flex;gap:8px;">
        <a href="messages.php" class="btn btn--sm <?= $filter==='all'?'btn--primary':'btn--outline' ?>">الكل</a>
        <a href="messages.php?filter=new" class="btn btn--sm <?= $filter==='new'?'btn--primary':'btn--outline' ?>">الجديدة</a>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="messages.php?readall=1" class="btn btn--outline btn--sm" onclick="return confirm('تأكيد تعليم الكل كمقروء؟')">تعليم الكل كمقروء</a>
    </div>
</div>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>المرسل</th><th>الهاتف</th><th>البريد</th><th>الموضوع</th><th>السيارة</th><th>الحالة</th><th>التاريخ</th><th>إجراءات</th></tr></thead>
            <tbody>
            <?php if (empty($messages)): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد رسائل</td></tr>
            <?php else: ?>
            <?php foreach ($messages as $msg): ?>
            <tr style="<?= $msg['status']==='new'?'background:rgba(201,168,76,.03);':'' ?>">
                <td>
                    <div style="font-weight:<?= $msg['status']==='new'?'700':'500' ?>;color:var(--white);">
                        <?php if ($msg['status']==='new'): ?><span style="display:inline-block;width:8px;height:8px;background:var(--primary);border-radius:50%;margin-left:6px;"></span><?php endif; ?>
                        <?= h($msg['name']) ?>
                    </div>
                </td>
                <td><a href="tel:<?= h($msg['phone']) ?>" style="color:var(--primary);"><?= h($msg['phone']) ?></a></td>
                <td class="admin-text-muted"><?= h($msg['email'] ?: '—') ?></td>
                <td><?= h(mb_substr($msg['subject'],0,30)) ?></td>
                <td class="admin-text-muted"><?= $msg['car_name'] ? h(mb_substr($msg['car_name'],0,20)) : '—' ?></td>
                <td><span class="admin-status admin-status--<?= h($msg['status']) ?>"><?= $msg['status']==='new'?'جديد':($msg['status']==='read'?'مقروء':'رد') ?></span></td>
                <td class="admin-text-muted"><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <!-- View message modal trigger -->
                        <button onclick="viewMessage(<?= $msg['id'] ?>, <?= json_encode($msg['name']) ?>, <?= json_encode($msg['message']) ?>)"
                                class="admin-btn-icon" title="عرض الرسالة">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                        <?php if ($msg['status']==='new'): ?>
                        <a href="messages.php?read=<?= $msg['id'] ?>" class="admin-btn-icon" style="color:#27ae60;" title="تعليم كمقروء">✓</a>
                        <?php endif; ?>
                        <?php if ($msg['phone']): ?>
                        <a href="https://wa.me/<?= h(preg_replace('/[^0-9+]/','',$msg['phone'])) ?>?text=مرحباً <?= urlencode($msg['name']) ?>،" target="_blank" class="admin-btn-icon" style="color:#25d366;" title="واتساب">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </a>
                        <?php endif; ?>
                        <a href="messages.php?delete=<?= $msg['id'] ?>" class="admin-btn-icon admin-btn-icon--danger" title="حذف"
                           onclick="return confirm('حذف هذه الرسالة؟')">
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

<!-- Message Modal -->
<div id="msgModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9000;display:none;align-items:center;justify-content:center;" onclick="if(event.target===this)closeModal()">
    <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:520px;width:90%;position:relative;">
        <button onclick="closeModal()" style="position:absolute;top:16px;left:16px;background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:1.2rem;">✕</button>
        <h3 id="msgModalName" style="font-size:1.1rem;font-weight:700;color:var(--white);margin-bottom:16px;"></h3>
        <p id="msgModalText" style="color:var(--text-muted);line-height:1.8;white-space:pre-wrap;"></p>
    </div>
</div>

<script>
function viewMessage(id, name, text) {
    document.getElementById('msgModalName').textContent = 'رسالة من: ' + name;
    document.getElementById('msgModalText').textContent = text;
    const modal = document.getElementById('msgModal');
    modal.style.display = 'flex';
    // Mark as read via AJAX
    fetch('messages.php?read=' + id);
}
function closeModal() {
    document.getElementById('msgModal').style.display = 'none';
}
</script>

<?php adminFooter(); ?>
