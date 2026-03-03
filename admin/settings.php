<?php
require_once __DIR__ . '/_auth.php';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowed = [
        'site_name','site_tagline','phone','email','whatsapp','address',
        'facebook','instagram','twitter','youtube',
        'hero_title','hero_subtitle','about_text1','about_text2',
        'stats_cars','stats_clients','stats_countries','stats_experience',
        'how_step1_title','how_step1_desc','how_step2_title','how_step2_desc',
        'how_step3_title','how_step3_desc','how_step4_title','how_step4_desc',
    ];

    $stmt = getDB()->prepare("INSERT OR REPLACE INTO settings (key, value, updated_at) VALUES (?, ?, CURRENT_TIMESTAMP)");
    foreach ($allowed as $key) {
        if (isset($_POST[$key])) {
            $stmt->execute([$key, trim($_POST[$key])]);
        }
    }

    // Handle admin password change
    if (!empty($_POST['new_password'])) {
        $current = $_POST['current_password'] ?? '';
        $stmt2 = getDB()->prepare("SELECT password FROM admin_users WHERE id=?");
        $stmt2->execute([$_SESSION['admin_id']]);
        $row = $stmt2->fetch();
        if ($row && password_verify($current, $row['password'])) {
            if (strlen($_POST['new_password']) >= 6) {
                $hash = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
                getDB()->prepare("UPDATE admin_users SET password=? WHERE id=?")->execute([$hash, $_SESSION['admin_id']]);
            } else {
                $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
            }
        } else {
            $errors[] = 'كلمة المرور الحالية غير صحيحة';
        }
    }

    if (empty($errors)) $success = true;
}

// Reload settings
$settings = [];
foreach (getDB()->query("SELECT key, value FROM settings")->fetchAll() as $row) {
    $settings[$row['key']] = $row['value'];
}
$s = fn($k, $d='') => $settings[$k] ?? $d;

adminHeader('الإعدادات', 'settings');
?>

<?php if ($success): ?><div class="admin-alert admin-alert--success">✅ تم حفظ الإعدادات بنجاح</div><?php endif; ?>
<?php if ($errors): ?><div class="admin-alert admin-alert--error"><?php foreach ($errors as $e) echo '<div>❌ '.h($e).'</div>'; ?></div><?php endif; ?>

<form method="POST">
<!-- Tabs -->
<div style="display:flex;gap:4px;margin-bottom:28px;border-bottom:1px solid var(--border);overflow-x:auto;">
    <?php $tabs = ['general'=>'عام','contact'=>'التواصل','social'=>'التواصل الاجتماعي','content'=>'المحتوى','process'=>'خطوات العمل','security'=>'الأمان']; ?>
    <?php foreach ($tabs as $tabId => $tabLabel): ?>
    <button type="button" class="admin-tab" onclick="showTab('<?= $tabId ?>')" id="tab-<?= $tabId ?>"><?= $tabLabel ?></button>
    <?php endforeach; ?>
</div>

<!-- General -->
<div class="admin-tab-content" id="content-general">
    <div class="admin-card" style="margin-bottom:20px;">
        <div class="admin-card__header"><h3>إعدادات الموقع</h3></div>
        <div style="padding:24px;">
            <div class="admin-form-grid">
                <div class="form__group"><label>اسم الموقع</label><input type="text" name="site_name" class="admin-input" value="<?= h($s('site_name')) ?>"></div>
                <div class="form__group"><label>الشعار الفرعي</label><input type="text" name="site_tagline" class="admin-input" value="<?= h($s('site_tagline')) ?>"></div>
            </div>
            <div class="form__group"><label>عنوان الهيرو</label><input type="text" name="hero_title" class="admin-input" value="<?= h($s('hero_title')) ?>"></div>
            <div class="form__group"><label>وصف الهيرو</label><textarea name="hero_subtitle" class="admin-textarea" rows="3"><?= h($s('hero_subtitle')) ?></textarea></div>
        </div>
    </div>
    <!-- Stats -->
    <div class="admin-card">
        <div class="admin-card__header"><h3>إحصائيات الموقع</h3></div>
        <div style="padding:24px;">
            <div class="admin-form-grid">
                <div class="form__group"><label>عدد السيارات المُصدَّرة</label><input type="number" name="stats_cars" class="admin-input" value="<?= h($s('stats_cars')) ?>"></div>
                <div class="form__group"><label>عدد العملاء</label><input type="number" name="stats_clients" class="admin-input" value="<?= h($s('stats_clients')) ?>"></div>
                <div class="form__group"><label>عدد الدول</label><input type="number" name="stats_countries" class="admin-input" value="<?= h($s('stats_countries')) ?>"></div>
                <div class="form__group"><label>سنوات الخبرة</label><input type="number" name="stats_experience" class="admin-input" value="<?= h($s('stats_experience')) ?>"></div>
            </div>
        </div>
    </div>
</div>

<!-- Contact -->
<div class="admin-tab-content" id="content-contact" style="display:none;">
    <div class="admin-card">
        <div class="admin-card__header"><h3>بيانات التواصل</h3></div>
        <div style="padding:24px;">
            <div class="admin-form-grid">
                <div class="form__group"><label>رقم الهاتف</label><input type="text" name="phone" class="admin-input" value="<?= h($s('phone')) ?>" placeholder="+82-10-..."></div>
                <div class="form__group"><label>واتساب (أرقام فقط)</label><input type="text" name="whatsapp" class="admin-input" value="<?= h($s('whatsapp')) ?>" placeholder="821012345678"></div>
                <div class="form__group"><label>البريد الإلكتروني</label><input type="email" name="email" class="admin-input" value="<?= h($s('email')) ?>"></div>
                <div class="form__group"><label>العنوان</label><input type="text" name="address" class="admin-input" value="<?= h($s('address')) ?>"></div>
            </div>
        </div>
    </div>
</div>

<!-- Social -->
<div class="admin-tab-content" id="content-social" style="display:none;">
    <div class="admin-card">
        <div class="admin-card__header"><h3>روابط التواصل الاجتماعي</h3></div>
        <div style="padding:24px;">
            <div class="admin-form-grid">
                <div class="form__group"><label>فيسبوك</label><input type="url" name="facebook" class="admin-input" value="<?= h($s('facebook')) ?>" placeholder="https://facebook.com/..."></div>
                <div class="form__group"><label>انستغرام</label><input type="url" name="instagram" class="admin-input" value="<?= h($s('instagram')) ?>" placeholder="https://instagram.com/..."></div>
                <div class="form__group"><label>تويتر / X</label><input type="url" name="twitter" class="admin-input" value="<?= h($s('twitter')) ?>" placeholder="https://x.com/..."></div>
                <div class="form__group"><label>يوتيوب</label><input type="url" name="youtube" class="admin-input" value="<?= h($s('youtube')) ?>" placeholder="https://youtube.com/..."></div>
            </div>
        </div>
    </div>
</div>

<!-- Content -->
<div class="admin-tab-content" id="content-content" style="display:none;">
    <div class="admin-card">
        <div class="admin-card__header"><h3>صفحة من نحن</h3></div>
        <div style="padding:24px;">
            <div class="form__group"><label>الفقرة الأولى</label><textarea name="about_text1" class="admin-textarea" rows="4"><?= h($s('about_text1')) ?></textarea></div>
            <div class="form__group"><label>الفقرة الثانية</label><textarea name="about_text2" class="admin-textarea" rows="4"><?= h($s('about_text2')) ?></textarea></div>
        </div>
    </div>
</div>

<!-- Process Steps -->
<div class="admin-tab-content" id="content-process" style="display:none;">
    <div class="admin-card">
        <div class="admin-card__header"><h3>خطوات طريقة العمل</h3></div>
        <div style="padding:24px;display:flex;flex-direction:column;gap:20px;">
            <?php for ($i=1; $i<=4; $i++): ?>
            <div style="padding:20px;background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:var(--radius);">
                <div style="font-weight:700;color:var(--primary);margin-bottom:12px;">الخطوة <?= $i ?></div>
                <div class="admin-form-grid">
                    <div class="form__group"><label>العنوان</label><input type="text" name="how_step<?= $i ?>_title" class="admin-input" value="<?= h($s("how_step{$i}_title")) ?>"></div>
                    <div class="form__group"><label>الوصف</label><input type="text" name="how_step<?= $i ?>_desc" class="admin-input" value="<?= h($s("how_step{$i}_desc")) ?>"></div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<!-- Security -->
<div class="admin-tab-content" id="content-security" style="display:none;">
    <div class="admin-card">
        <div class="admin-card__header"><h3>تغيير كلمة المرور</h3></div>
        <div style="padding:24px;max-width:400px;">
            <div class="form__group"><label>كلمة المرور الحالية</label><input type="password" name="current_password" class="admin-input" autocomplete="current-password"></div>
            <div class="form__group"><label>كلمة المرور الجديدة</label><input type="password" name="new_password" class="admin-input" autocomplete="new-password" placeholder="6 أحرف على الأقل"></div>
        </div>
    </div>
</div>

<div style="position:sticky;bottom:0;background:var(--dark-lighter);border-top:1px solid var(--border);padding:16px 0;margin-top:24px;">
    <button type="submit" class="btn btn--primary btn--lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        حفظ جميع الإعدادات
    </button>
</div>
</form>

<script>
function showTab(id) {
    document.querySelectorAll('.admin-tab-content').forEach(c => c.style.display = 'none');
    document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('content-' + id).style.display = '';
    document.getElementById('tab-' + id).classList.add('active');
}
// Show first tab by default
showTab('general');
</script>

<?php adminFooter(); ?>
