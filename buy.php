<?php
$pageTitle  = 'شراء مباشر';
$activePage = 'buy';
require_once __DIR__ . '/includes/functions.php';

// Single car view
$carId = (int)($_GET['id'] ?? 0);
$singleCar = null;
if ($carId > 0) {
    $stmt = getDB()->prepare("SELECT * FROM cars WHERE id = ? AND category IN ('buy','all') AND status = 'active'");
    $stmt->execute([$carId]);
    $singleCar = $stmt->fetch() ?: null;
}

// Listing view filters
$filterMarket = $_GET['market'] ?? 'both';
$search       = trim($_GET['q'] ?? '');
$perPage      = 9;
$currentPage  = max(1, (int)($_GET['page'] ?? 1));
$offset       = ($currentPage - 1) * $perPage;

$filters = ['category' => 'buy'];
if ($filterMarket !== 'both') $filters['market'] = $filterMarket;
if ($search)                   $filters['search'] = $search;

$cars      = getCars($filters, $perPage, $offset);
$totalCars = countCars($filters);
$paginationBase = 'buy.php?' . http_build_query(['market' => $filterMarket, 'q' => $search]);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section style="padding:140px 0 60px;background:linear-gradient(135deg,var(--secondary),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 70% 50%,rgba(201,168,76,.07) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;">
        <span class="section__label">شراء مباشر</span>
        <h1 class="section__title" style="margin-top:12px;">سيارات للبيع <span class="text-gradient">بسعر ثابت</span></h1>
        <p class="section__desc">اختر سيارتك وادفع سعراً محدداً دون انتظار المزاد</p>
        <div style="display:flex;gap:24px;justify-content:center;margin-top:32px;flex-wrap:wrap;">
            <div style="text-align:center;"><div style="font-size:1.5rem;font-weight:800;color:var(--primary);"><?= countCars(['category'=>'buy']) ?>+</div><div style="font-size:.85rem;color:var(--text-muted);">سيارة للبيع</div></div>
            <div style="width:1px;background:var(--border);"></div>
            <div style="text-align:center;"><div style="font-size:1.5rem;font-weight:800;color:var(--primary);">🇰🇷 🇺🇸</div><div style="font-size:.85rem;color:var(--text-muted);">كوري وأمريكي</div></div>
            <div style="width:1px;background:var(--border);"></div>
            <div style="text-align:center;"><div style="font-size:1.5rem;font-weight:800;color:var(--primary);">✅</div><div style="font-size:.85rem;color:var(--text-muted);">سعر نهائي</div></div>
        </div>
    </div>
</section>

<?php if ($singleCar): ?>
<!-- Single Car Detail -->
<section class="section">
    <div class="container">
        <div style="margin-bottom:24px;"><a href="buy.php" style="color:var(--primary);font-size:.9rem;">← العودة للقائمة</a></div>
        <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:48px;align-items:start;">
            <!-- Image -->
            <div style="border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);aspect-ratio:16/10;background:var(--dark-card);">
                <?= carImageHtml($singleCar, '') ?>
            </div>
            <!-- Details -->
            <div>
                <div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
                    <?php if ($singleCar['badge']): ?>
                    <span class="car-card__badge"><?= h($singleCar['badge']) ?></span>
                    <?php endif; ?>
                    <span style="padding:4px 12px;font-size:.8rem;border-radius:20px;background:<?= $singleCar['market']==='kr'?'rgba(76,201,168,.15)':'rgba(76,133,201,.15)' ?>;color:<?= $singleCar['market']==='kr'?'#4cc9a8':'#4c85c9' ?>;">
                        <?= $singleCar['market']==='kr'?'🇰🇷 كوري':'🇺🇸 أمريكي' ?>
                    </span>
                </div>
                <h1 style="font-size:1.8rem;font-weight:800;color:var(--white);margin-bottom:8px;"><?= h($singleCar['name']) ?></h1>
                <div style="font-size:2rem;font-weight:900;color:var(--primary);margin-bottom:24px;"><?= h(formatPrice($singleCar['price'])) ?></div>

                <!-- Specs Grid -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:24px;">
                    <?php $specs = [
                        ['السنة', $singleCar['year']],
                        ['المسافة', formatMileage($singleCar['mileage'])],
                        ['الوقود', $singleCar['fuel_type']],
                        ['ناقل الحركة', $singleCar['transmission']],
                        ['اللون', $singleCar['color']],
                        ['الحالة', $singleCar['status'] === 'active' ? 'متاح' : 'محجوز'],
                    ]; ?>
                    <?php foreach ($specs as [$label, $val]): ?>
                    <div style="padding:12px 16px;background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius);">
                        <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:4px;"><?= h($label) ?></div>
                        <div style="font-weight:700;color:var(--white);"><?= h((string)$val) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($singleCar['description']): ?>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:24px;"><?= h($singleCar['description']) ?></p>
                <?php endif; ?>

                <!-- Contact Form -->
                <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;">
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--white);margin-bottom:20px;">أرسل استفساراً عن هذه السيارة</h3>
                    <form action="api/contact.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <input type="hidden" name="car_id" value="<?= $singleCar['id'] ?>">
                        <input type="hidden" name="subject" value="استفسار عن <?= h($singleCar['name']) ?>">
                        <div class="form__row">
                            <div class="form__group"><label>الاسم</label><input type="text" name="name" placeholder="اسمك الكامل" required></div>
                            <div class="form__group"><label>الهاتف</label><input type="tel" name="phone" placeholder="+xxx" required></div>
                        </div>
                        <div class="form__group"><label>رسالتك</label><textarea name="message" rows="3" placeholder="أريد الاستفسار عن هذه السيارة..."></textarea></div>
                        <button type="submit" class="btn btn--primary btn--full">إرسال الاستفسار</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Cars Listing -->
<section style="padding:30px 0;background:var(--dark-lighter);border-bottom:1px solid var(--border);">
    <div class="container">
        <form method="GET" action="buy.php" style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:center;">
            <div style="position:relative;">
                <svg style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="q" value="<?= h($search) ?>" placeholder="ابحث..." style="padding:10px 44px 10px 16px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);width:220px;outline:none;direction:rtl;">
            </div>
            <select name="market" onchange="this.form.submit()" style="padding:10px 20px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);cursor:pointer;outline:none;">
                <option value="both" <?= $filterMarket==='both'?'selected':'' ?>>🌍 الكل</option>
                <option value="kr"   <?= $filterMarket==='kr'?'selected':'' ?>>🇰🇷 كوري</option>
                <option value="us"   <?= $filterMarket==='us'?'selected':'' ?>>🇺🇸 أمريكي</option>
            </select>
            <button type="submit" class="btn btn--primary btn--sm">بحث</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cars)): ?>
        <div style="text-align:center;padding:60px 0;">
            <div style="font-size:3rem;margin-bottom:16px;">🚗</div>
            <h3 style="color:var(--white);">لا توجد نتائج</h3>
            <a href="buy.php" class="btn btn--primary" style="margin-top:20px;">عرض الكل</a>
        </div>
        <?php else: ?>
        <div class="inventory__grid">
            <?php foreach ($cars as $car): ?>
            <div class="car-card" data-animate>
                <div class="car-card__image">
                    <?= carImageHtml($car) ?>
                    <?php if ($car['badge']): ?>
                    <span class="car-card__badge"><?= h($car['badge']) ?></span>
                    <?php endif; ?>
                    <span style="position:absolute;top:12px;left:12px;padding:3px 10px;font-size:.75rem;font-weight:700;border-radius:20px;background:<?= $car['market']==='kr'?'rgba(76,201,168,.15)':'rgba(76,133,201,.15)' ?>;color:<?= $car['market']==='kr'?'#4cc9a8':'#4c85c9' ?>;border:1px solid <?= $car['market']==='kr'?'rgba(76,201,168,.3)':'rgba(76,133,201,.3)' ?>;">
                        <?= $car['market']==='kr'?'🇰🇷':'🇺🇸' ?> <?= $car['market']==='kr'?'كوري':'أمريكي' ?>
                    </span>
                </div>
                <div class="car-card__body">
                    <div class="car-card__header">
                        <h3 class="car-card__name"><?= h($car['name']) ?></h3>
                        <span class="car-card__year"><?= h($car['year']) ?></span>
                    </div>
                    <div class="car-card__specs">
                        <div class="spec"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg><?= h(formatMileage($car['mileage'])) ?></div>
                        <div class="spec"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg><?= h($car['fuel_type']) ?></div>
                        <div class="spec"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4"/></svg><?= h($car['transmission']) ?></div>
                    </div>
                    <div class="car-card__footer">
                        <div class="car-card__price"><?= h(formatPrice($car['price'])) ?></div>
                        <a href="buy.php?id=<?= $car['id'] ?>" class="btn btn--primary btn--sm">تفاصيل</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?= buildPagination($totalCars, $perPage, $currentPage, $paginationBase) ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
