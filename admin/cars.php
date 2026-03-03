<?php
require_once __DIR__ . '/_auth.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Delete image if exists
    $car = getDB()->prepare("SELECT image FROM cars WHERE id=?")->execute([$id]) ? getDB()->prepare("SELECT image FROM cars WHERE id=?")->execute([$id]) : null;
    $stmt = getDB()->prepare("SELECT image FROM cars WHERE id=?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['image']) {
        $imgPath = dirname(__DIR__) . '/uploads/cars/' . $row['image'];
        if (file_exists($imgPath)) unlink($imgPath);
    }
    getDB()->prepare("DELETE FROM cars WHERE id=?")->execute([$id]);
    header('Location: cars.php?deleted=1');
    exit;
}

// Handle status toggle
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    getDB()->prepare("UPDATE cars SET status = CASE WHEN status='active' THEN 'inactive' ELSE 'active' END WHERE id=?")->execute([$id]);
    header('Location: cars.php?updated=1');
    exit;
}

$search  = trim($_GET['q'] ?? '');
$market  = $_GET['market'] ?? 'all';
$category = $_GET['category'] ?? 'all';
$where   = ['1=1'];
$params  = [];

if ($search) { $where[] = "(name LIKE ? OR make LIKE ? OR model LIKE ?)"; $s='%'.$search.'%'; $params=array_merge($params,[$s,$s,$s]); }
if ($market !== 'all')   { $where[] = "market=?";   $params[] = $market; }
if ($category !== 'all') { $where[] = "category=?"; $params[] = $category; }

$sql   = "SELECT * FROM cars WHERE " . implode(' AND ',$where) . " ORDER BY sort_order, created_at DESC";
$stmt  = getDB()->prepare($sql);
$stmt->execute($params);
$cars  = $stmt->fetchAll();

adminHeader('إدارة السيارات', 'cars');
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="q" value="<?= h($search) ?>" placeholder="ابحث..." class="admin-input" style="width:200px;">
        <select name="market" onchange="this.form.submit()" class="admin-select">
            <option value="all" <?= $market==='all'?'selected':'' ?>>كل الأسواق</option>
            <option value="kr"  <?= $market==='kr'?'selected':'' ?>>🇰🇷 كوري</option>
            <option value="us"  <?= $market==='us'?'selected':'' ?>>🇺🇸 أمريكي</option>
        </select>
        <select name="category" onchange="this.form.submit()" class="admin-select">
            <option value="all" <?= $category==='all'?'selected':'' ?>>كل الأنواع</option>
            <option value="buy" <?= $category==='buy'?'selected':'' ?>>للبيع</option>
            <option value="bid" <?= $category==='bid'?'selected':'' ?>>للمزاد</option>
        </select>
        <button type="submit" class="btn btn--primary btn--sm">بحث</button>
        <?php if ($search||$market!=='all'||$category!=='all'): ?>
        <a href="cars.php" class="btn btn--outline btn--sm">إعادة تعيين</a>
        <?php endif; ?>
    </form>
    <a href="cars-add.php" class="btn btn--primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        إضافة سيارة
    </a>
</div>

<?php if (isset($_GET['deleted'])): ?><div class="admin-alert admin-alert--success">✅ تم حذف السيارة</div><?php endif; ?>
<?php if (isset($_GET['updated'])): ?><div class="admin-alert admin-alert--success">✅ تم التحديث</div><?php endif; ?>
<?php if (isset($_GET['saved'])):   ?><div class="admin-alert admin-alert--success">✅ تم الحفظ بنجاح</div><?php endif; ?>

<div class="admin-card">
    <div class="admin-card__header">
        <h3>السيارات (<?= count($cars) ?>)</h3>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">صورة</th>
                    <th>الاسم</th>
                    <th>السنة</th>
                    <th>النوع</th>
                    <th>السوق</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                    <th>مميز</th>
                    <th style="width:160px;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($cars)): ?>
            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted);">لا توجد سيارات</td></tr>
            <?php else: ?>
            <?php foreach ($cars as $car): ?>
            <tr>
                <td>
                    <?php if ($car['image'] && file_exists(dirname(__DIR__).'/uploads/cars/'.$car['image'])): ?>
                    <img src="../uploads/cars/<?= h($car['image']) ?>" style="width:50px;height:36px;object-fit:cover;border-radius:6px;">
                    <?php else: ?>
                    <div style="width:50px;height:36px;background:var(--dark-lighter);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">🚗</div>
                    <?php endif; ?>
                </td>
                <td>
                    <div style="font-weight:600;color:var(--white);"><?= h($car['name']) ?></div>
                    <div style="font-size:.8rem;color:var(--text-muted);"><?= h($car['make']) ?> | <?= h($car['model']) ?></div>
                </td>
                <td><?= h($car['year']) ?></td>
                <td><span class="admin-badge-pill admin-badge-pill--<?= $car['category']==='bid'?'bid':'buy' ?>"><?= $car['category']==='bid'?'مزاد':'شراء' ?></span></td>
                <td><span style="font-size:1.1rem;"><?= $car['market']==='kr'?'🇰🇷':'🇺🇸' ?></span></td>
                <td style="color:var(--primary);font-weight:700;">
                    <?php if ($car['category']==='bid'): ?>
                    <?= $car['starting_price'] ? h(formatPrice($car['starting_price'])) : '—' ?>
                    <?php else: ?>
                    <?= $car['price'] ? h(formatPrice($car['price'])) : '—' ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="cars.php?toggle=<?= $car['id'] ?>" title="تغيير الحالة">
                        <span class="admin-status admin-status--<?= $car['status']==='active'?'approved':'pending' ?>"><?= $car['status']==='active'?'نشط':'مخفي' ?></span>
                    </a>
                </td>
                <td>
                    <?php if ($car['featured']): ?>
                    <span style="color:var(--primary);">★</span>
                    <?php else: ?>
                    <span style="color:var(--text-muted);">☆</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="cars-edit.php?id=<?= $car['id'] ?>" class="admin-btn-icon" title="تعديل">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <a href="../<?= $car['category']==='bid'?'bid':'buy' ?>.php?id=<?= $car['id'] ?>" target="_blank" class="admin-btn-icon" title="عرض">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                        <a href="cars.php?delete=<?= $car['id'] ?>" class="admin-btn-icon admin-btn-icon--danger" title="حذف"
                           onclick="return confirm('هل أنت متأكد من حذف هذه السيارة؟')">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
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
