<?php
require_once __DIR__ . '/_auth.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'          => trim($_POST['name'] ?? ''),
        'make'          => trim($_POST['make'] ?? ''),
        'model'         => trim($_POST['model'] ?? ''),
        'year'          => (int)($_POST['year'] ?? date('Y')),
        'price'         => $_POST['category'] === 'bid' ? null : (float)($_POST['price'] ?? 0),
        'starting_price'=> $_POST['category'] === 'bid' ? (float)($_POST['starting_price'] ?? 0) : null,
        'category'      => in_array($_POST['category'],['buy','bid','all']) ? $_POST['category'] : 'buy',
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
    if (!$data['year'] || $data['year'] < 1990 || $data['year'] > (int)date('Y')+2) $errors[] = 'السنة غير صحيحة';

    // Image upload
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $file = $_FILES['image'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array($ext, $allowed)) {
            $errors[] = 'نوع الصورة غير مدعوم (jpg, jpeg, png, webp فقط)';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'حجم الصورة كبير جداً (5MB كحد أقصى)';
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads/cars/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $imageName = uniqid('car_') . '.' . $ext;
            if (!move_uploaded_file($file['tmp_name'], $uploadDir . $imageName)) {
                $errors[] = 'فشل في رفع الصورة';
                $imageName = '';
            }
        }
    }

    if (empty($errors)) {
        $stmt = getDB()->prepare("
            INSERT INTO cars (name, make, model, year, price, starting_price, category, market,
                mileage, fuel_type, transmission, color, description, image, badge, badge_type,
                status, featured, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['name'], $data['make'], $data['model'], $data['year'],
            $data['price'], $data['starting_price'], $data['category'], $data['market'],
            $data['mileage'], $data['fuel_type'], $data['transmission'], $data['color'],
            $data['description'], $imageName, $data['badge'], $data['badge_type'],
            $data['status'], $data['featured'], $data['sort_order'],
        ]);
        header('Location: cars.php?saved=1');
        exit;
    }
}

adminHeader('إضافة سيارة جديدة', 'cars');
?>

<div style="margin-bottom:20px;"><a href="cars.php" style="color:var(--primary);">← العودة للقائمة</a></div>

<?php if ($errors): ?>
<div class="admin-alert admin-alert--error">
    <?php foreach ($errors as $e): ?><div>❌ <?= h($e) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card__header"><h3>بيانات السيارة</h3></div>
    <form method="POST" enctype="multipart/form-data" style="padding:28px;">
        <div class="admin-form-grid">
            <div class="form__group">
                <label>اسم السيارة <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="name" class="admin-input" value="<?= h($_POST['name']??'') ?>" placeholder="مثال: هيونداي سوناتا" required>
            </div>
            <div class="form__group">
                <label>الماركة <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="make" class="admin-input" value="<?= h($_POST['make']??'') ?>" placeholder="مثال: هيونداي" required>
            </div>
            <div class="form__group">
                <label>الموديل <span style="color:#e74c3c;">*</span></label>
                <input type="text" name="model" class="admin-input" value="<?= h($_POST['model']??'') ?>" placeholder="مثال: سوناتا" required>
            </div>
            <div class="form__group">
                <label>سنة الصنع <span style="color:#e74c3c;">*</span></label>
                <input type="number" name="year" class="admin-input" value="<?= h($_POST['year']??date('Y')) ?>" min="1990" max="<?= date('Y')+2 ?>" required>
            </div>
            <div class="form__group">
                <label>نوع العرض</label>
                <select name="category" class="admin-select" id="categorySelect" onchange="togglePriceFields()">
                    <option value="buy" <?= ($_POST['category']??'buy')==='buy'?'selected':'' ?>>للبيع المباشر</option>
                    <option value="bid" <?= ($_POST['category']??'')==='bid'?'selected':'' ?>>للمزاد</option>
                    <option value="all" <?= ($_POST['category']??'')==='all'?'selected':'' ?>>الاثنان</option>
                </select>
            </div>
            <div class="form__group">
                <label>السوق</label>
                <select name="market" class="admin-select">
                    <option value="kr"   <?= ($_POST['market']??'kr')==='kr'?'selected':'' ?>>🇰🇷 كوري</option>
                    <option value="us"   <?= ($_POST['market']??'')==='us'?'selected':'' ?>>🇺🇸 أمريكي</option>
                    <option value="both" <?= ($_POST['market']??'')==='both'?'selected':'' ?>>الاثنان</option>
                </select>
            </div>
            <div class="form__group" id="priceField">
                <label>السعر (USD)</label>
                <input type="number" name="price" class="admin-input" value="<?= h($_POST['price']??'') ?>" placeholder="مثال: 25000" min="0" step="100">
            </div>
            <div class="form__group" id="startingPriceField" style="display:none;">
                <label>سعر البداية (USD)</label>
                <input type="number" name="starting_price" class="admin-input" value="<?= h($_POST['starting_price']??'') ?>" placeholder="مثال: 15000" min="0" step="100">
            </div>
            <div class="form__group">
                <label>المسافة (ميل)</label>
                <input type="number" name="mileage" class="admin-input" value="<?= h($_POST['mileage']??'0') ?>" min="0">
            </div>
            <div class="form__group">
                <label>نوع الوقود</label>
                <select name="fuel_type" class="admin-select">
                    <?php foreach (['بنزين','ديزل','هجين','كهربائي'] as $f): ?>
                    <option value="<?= $f ?>" <?= ($_POST['fuel_type']??'بنزين')===$f?'selected':'' ?>><?= $f ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form__group">
                <label>ناقل الحركة</label>
                <select name="transmission" class="admin-select">
                    <option value="أوتوماتيك" <?= ($_POST['transmission']??'أوتوماتيك')==='أوتوماتيك'?'selected':'' ?>>أوتوماتيك</option>
                    <option value="يدوي"       <?= ($_POST['transmission']??'')==='يدوي'?'selected':'' ?>>يدوي</option>
                </select>
            </div>
            <div class="form__group">
                <label>اللون</label>
                <input type="text" name="color" class="admin-input" value="<?= h($_POST['color']??'') ?>" placeholder="مثال: أبيض">
            </div>
        </div>

        <div class="form__group" style="margin-top:16px;">
            <label>الوصف</label>
            <textarea name="description" class="admin-textarea" rows="4" placeholder="وصف تفصيلي للسيارة..."><?= h($_POST['description']??'') ?></textarea>
        </div>

        <div class="admin-form-grid" style="margin-top:16px;">
            <div class="form__group">
                <label>نص الشارة (اختياري)</label>
                <input type="text" name="badge" class="admin-input" value="<?= h($_POST['badge']??'') ?>" placeholder="مثال: الأكثر مبيعاً">
            </div>
            <div class="form__group">
                <label>نوع الشارة</label>
                <select name="badge_type" class="admin-select">
                    <option value="normal" <?= ($_POST['badge_type']??'normal')==='normal'?'selected':'' ?>>عادي (ذهبي)</option>
                    <option value="hot"    <?= ($_POST['badge_type']??'')==='hot'?'selected':'' ?>>حار (أحمر)</option>
                </select>
            </div>
            <div class="form__group">
                <label>الحالة</label>
                <select name="status" class="admin-select">
                    <option value="active"   <?= ($_POST['status']??'active')==='active'?'selected':'' ?>>نشط</option>
                    <option value="inactive" <?= ($_POST['status']??'')==='inactive'?'selected':'' ?>>مخفي</option>
                </select>
            </div>
            <div class="form__group">
                <label>الترتيب</label>
                <input type="number" name="sort_order" class="admin-input" value="<?= h($_POST['sort_order']??'0') ?>" min="0">
            </div>
        </div>

        <!-- Image Upload -->
        <div class="form__group" style="margin-top:16px;">
            <label>صورة السيارة (اختياري - JPG, PNG, WebP - حجم أقصى 5MB)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="admin-input" id="imageInput" onchange="previewImage(event)">
            <div id="imagePreview" style="margin-top:12px;display:none;">
                <img id="previewImg" style="max-width:300px;border-radius:var(--radius);border:1px solid var(--border);">
            </div>
        </div>

        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-top:8px;">
            <input type="checkbox" name="featured" value="1" <?= !empty($_POST['featured'])?'checked':'' ?> style="width:18px;height:18px;accent-color:var(--primary);">
            <span>عرض في الصفحة الرئيسية (مميز)</span>
        </label>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn--primary btn--lg">حفظ السيارة</button>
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
togglePriceFields();
</script>

<?php adminFooter(); ?>
