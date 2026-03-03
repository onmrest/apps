<?php
require_once __DIR__ . '/_auth.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: cars.php'); exit; }

$stmt = getDB()->prepare("SELECT * FROM cars WHERE id=?");
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) { header('Location: cars.php'); exit; }

$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat = $_POST['category'] ?? 'buy';
    $data = [
        'name'          => trim($_POST['name'] ?? ''),
        'make'          => trim($_POST['make'] ?? ''),
        'model'         => trim($_POST['model'] ?? ''),
        'year'          => (int)($_POST['year'] ?? date('Y')),
        'price'         => $cat === 'bid' ? null : (float)($_POST['price'] ?? 0),
        'starting_price'=> $cat === 'bid' ? (float)($_POST['starting_price'] ?? 0) : null,
        'category'      => in_array($cat,['buy','bid','all']) ? $cat : 'buy',
        'market'        => in_array($_POST['market'],['kr','us','both']) ? $_POST['market'] : 'kr',
        'mileage'       => (int)($_POST['mileage'] ?? 0),
        'fuel_type'     => trim($_POST['fuel_type'] ?? 'بنزين'),
        'transmission'  => trim($_POST['transmission'] ?? 'أوتوماتيك'),
        'color'         => trim($_POST['color'] ?? ''),
        'description'   => trim($_POST['description'] ?? ''),
        'badge'         => trim($_POST['badge'] ?? ''),
        'badge_type'    => in_array($_POST['badge_type'],['normal','hot']) ? $_POST['badge_type'] : 'normal',
        'status'        => in_array($_POST['status'],['active','inactive']) ? $_POST['status'] : 'active',
        'featured'      => isset($_POST['featured']) ? 1 : 0,
        'sort_order'    => (int)($_POST['sort_order'] ?? 0),
    ];

    if (!$data['name'])  $errors[] = 'اسم السيارة مطلوب';
    if (!$data['make'])  $errors[] = 'الماركة مطلوبة';
    if (!$data['model']) $errors[] = 'الموديل مطلوب';

    // Handle image
    $imageName = $car['image'];
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($ext,$allowed)) {
            $errors[] = 'نوع الصورة غير مدعوم';
        } elseif ($file['size'] > 5*1024*1024) {
            $errors[] = 'الصورة كبيرة جداً';
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads/cars/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $newName = uniqid('car_') . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
                // Delete old image
                if ($car['image'] && file_exists($uploadDir . $car['image'])) {
                    unlink($uploadDir . $car['image']);
                }
                $imageName = $newName;
            } else {
                $errors[] = 'فشل رفع الصورة';
            }
        }
    }
    // Delete image
    if (isset($_POST['delete_image']) && $car['image']) {
        $imgPath = dirname(__DIR__) . '/uploads/cars/' . $car['image'];
        if (file_exists($imgPath)) unlink($imgPath);
        $imageName = '';
    }

    if (empty($errors)) {
        $stmt = getDB()->prepare("
            UPDATE cars SET name=?, make=?, model=?, year=?, price=?, starting_price=?,
                category=?, market=?, mileage=?, fuel_type=?, transmission=?, color=?,
                description=?, image=?, badge=?, badge_type=?, status=?, featured=?,
                sort_order=?, updated_at=CURRENT_TIMESTAMP
            WHERE id=?
        ");
        $stmt->execute([
            $data['name'], $data['make'], $data['model'], $data['year'],
            $data['price'], $data['starting_price'], $data['category'], $data['market'],
            $data['mileage'], $data['fuel_type'], $data['transmission'], $data['color'],
            $data['description'], $imageName, $data['badge'], $data['badge_type'],
            $data['status'], $data['featured'], $data['sort_order'], $id,
        ]);
        $car = array_merge($car, $data, ['image' => $imageName]);
        $success = true;
    }
}

adminHeader('تعديل السيارة: ' . h($car['name']), 'cars');
?>

<div style="margin-bottom:20px;display:flex;align-items:center;gap:16px;">
    <a href="cars.php" style="color:var(--primary);">← العودة للقائمة</a>
    <a href="../<?= $car['category']==='bid'?'bid':'buy' ?>.php?id=<?= $id ?>" target="_blank" style="color:var(--text-muted);font-size:.85rem;">عرض في الموقع ↗</a>
</div>

<?php if ($success): ?>
<div class="admin-alert admin-alert--success">✅ تم الحفظ بنجاح</div>
<?php endif; ?>
<?php if ($errors): ?>
<div class="admin-alert admin-alert--error"><?php foreach ($errors as $e) echo '<div>❌ '.h($e).'</div>'; ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card__header"><h3>تعديل بيانات السيارة</h3></div>
    <form method="POST" enctype="multipart/form-data" style="padding:28px;">
        <div class="admin-form-grid">
            <div class="form__group"><label>الاسم *</label><input type="text" name="name" class="admin-input" value="<?= h($car['name']) ?>" required></div>
            <div class="form__group"><label>الماركة *</label><input type="text" name="make" class="admin-input" value="<?= h($car['make']) ?>" required></div>
            <div class="form__group"><label>الموديل *</label><input type="text" name="model" class="admin-input" value="<?= h($car['model']) ?>" required></div>
            <div class="form__group"><label>السنة *</label><input type="number" name="year" class="admin-input" value="<?= h($car['year']) ?>" min="1990" max="<?= date('Y')+2 ?>" required></div>
            <div class="form__group">
                <label>نوع العرض</label>
                <select name="category" class="admin-select" id="categorySelect" onchange="togglePriceFields()">
                    <option value="buy"  <?= $car['category']==='buy'?'selected':'' ?>>للبيع المباشر</option>
                    <option value="bid"  <?= $car['category']==='bid'?'selected':'' ?>>للمزاد</option>
                    <option value="all"  <?= $car['category']==='all'?'selected':'' ?>>الاثنان</option>
                </select>
            </div>
            <div class="form__group">
                <label>السوق</label>
                <select name="market" class="admin-select">
                    <option value="kr"   <?= $car['market']==='kr'?'selected':'' ?>>🇰🇷 كوري</option>
                    <option value="us"   <?= $car['market']==='us'?'selected':'' ?>>🇺🇸 أمريكي</option>
                    <option value="both" <?= $car['market']==='both'?'selected':'' ?>>الاثنان</option>
                </select>
            </div>
            <div class="form__group" id="priceField" <?= $car['category']==='bid'?'style="display:none;"':'' ?>>
                <label>السعر (USD)</label>
                <input type="number" name="price" class="admin-input" value="<?= h($car['price'] ?? '') ?>" min="0" step="100">
            </div>
            <div class="form__group" id="startingPriceField" <?= $car['category']==='buy'?'style="display:none;"':'' ?>>
                <label>سعر البداية (USD)</label>
                <input type="number" name="starting_price" class="admin-input" value="<?= h($car['starting_price'] ?? '') ?>" min="0" step="100">
            </div>
            <div class="form__group"><label>المسافة (ميل)</label><input type="number" name="mileage" class="admin-input" value="<?= h($car['mileage']) ?>" min="0"></div>
            <div class="form__group">
                <label>نوع الوقود</label>
                <select name="fuel_type" class="admin-select">
                    <?php foreach (['بنزين','ديزل','هجين','كهربائي'] as $f): ?>
                    <option value="<?= $f ?>" <?= $car['fuel_type']===$f?'selected':'' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form__group">
                <label>ناقل الحركة</label>
                <select name="transmission" class="admin-select">
                    <option value="أوتوماتيك" <?= $car['transmission']==='أوتوماتيك'?'selected':'' ?>>أوتوماتيك</option>
                    <option value="يدوي"       <?= $car['transmission']==='يدوي'?'selected':'' ?>>يدوي</option>
                </select>
            </div>
            <div class="form__group"><label>اللون</label><input type="text" name="color" class="admin-input" value="<?= h($car['color']) ?>"></div>
        </div>

        <div class="form__group" style="margin-top:16px;">
            <label>الوصف</label>
            <textarea name="description" class="admin-textarea" rows="4"><?= h($car['description']) ?></textarea>
        </div>

        <div class="admin-form-grid" style="margin-top:16px;">
            <div class="form__group"><label>نص الشارة</label><input type="text" name="badge" class="admin-input" value="<?= h($car['badge']) ?>"></div>
            <div class="form__group">
                <label>نوع الشارة</label>
                <select name="badge_type" class="admin-select">
                    <option value="normal" <?= $car['badge_type']==='normal'?'selected':'' ?>>عادي</option>
                    <option value="hot"    <?= $car['badge_type']==='hot'?'selected':'' ?>>حار</option>
                </select>
            </div>
            <div class="form__group">
                <label>الحالة</label>
                <select name="status" class="admin-select">
                    <option value="active"   <?= $car['status']==='active'?'selected':'' ?>>نشط</option>
                    <option value="inactive" <?= $car['status']==='inactive'?'selected':'' ?>>مخفي</option>
                </select>
            </div>
            <div class="form__group"><label>الترتيب</label><input type="number" name="sort_order" class="admin-input" value="<?= h($car['sort_order']) ?>" min="0"></div>
        </div>

        <!-- Image -->
        <div class="form__group" style="margin-top:16px;">
            <label>صورة السيارة</label>
            <?php if ($car['image'] && file_exists(dirname(__DIR__).'/uploads/cars/'.$car['image'])): ?>
            <div style="margin-bottom:12px;display:flex;align-items:center;gap:16px;">
                <img src="../uploads/cars/<?= h($car['image']) ?>" style="height:80px;border-radius:var(--radius);border:1px solid var(--border);">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:#e74c3c;font-size:.85rem;">
                    <input type="checkbox" name="delete_image" value="1">
                    حذف الصورة الحالية
                </label>
            </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="admin-input" id="imageInput" onchange="previewImage(event)">
            <div id="imagePreview" style="display:none;margin-top:12px;">
                <img id="previewImg" style="max-width:300px;border-radius:var(--radius);border:1px solid var(--border);">
            </div>
        </div>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-top:8px;">
            <input type="checkbox" name="featured" value="1" <?= $car['featured']?'checked':'' ?> style="width:18px;height:18px;accent-color:var(--primary);">
            <span>عرض في الصفحة الرئيسية (مميز)</span>
        </label>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn--primary btn--lg">حفظ التعديلات</button>
            <a href="cars.php" class="btn btn--outline btn--lg">إلغاء</a>
        </div>
    </form>
</div>

<script>
function togglePriceFields() {
    const cat = document.getElementById('categorySelect').value;
    document.getElementById('priceField').style.display = cat === 'bid' ? 'none' : '';
    document.getElementById('startingPriceField').style.display = cat === 'buy' ? 'none' : '';
}
function previewImage(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        document.getElementById('previewImg').src = ev.target.result;
        document.getElementById('imagePreview').style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>

<?php adminFooter(); ?>
