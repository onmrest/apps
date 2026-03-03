<?php
$pageTitle  = 'السوق الكوري';
$activePage = 'kr';
require_once __DIR__ . '/includes/functions.php';

$filterCat  = $_GET['category'] ?? 'all';
$filterFuel = $_GET['fuel']     ?? '';
$search     = trim($_GET['q']   ?? '');
$perPage    = 9;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

$filters = ['market' => 'kr'];
if ($filterCat !== 'all') $filters['category']  = $filterCat;
if ($filterFuel)          $filters['fuel_type']  = $filterFuel;
if ($search)              $filters['search']     = $search;

$cars      = getCars($filters, $perPage, $offset);
$totalCars = countCars($filters);
$paginationBase = 'kr.php?' . http_build_query(['category' => $filterCat, 'fuel' => $filterFuel, 'q' => $search]);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section style="padding:140px 0 60px;background:linear-gradient(135deg,rgba(76,201,168,.08),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,rgba(76,201,168,.06) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;">
            <div data-animate="fade-left">
                <span class="section__label" style="color:#4cc9a8;background:rgba(76,201,168,.1);border-color:rgba(76,201,168,.2);">🇰🇷 السوق الكوري</span>
                <h1 class="section__title" style="margin-top:12px;">سيارات <span style="color:#4cc9a8;">كوريا</span> <br>الجنوبية</h1>
                <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.8;margin-bottom:28px;">
                    أفضل السيارات الكورية المستعملة والجديدة من هيونداي وكيا وجينيسيس وسانياونج.
                    سيارات موثوقة بمواصفات عالية وأسعار تنافسية.
                </p>
                <div style="display:flex;gap:20px;flex-wrap:wrap;">
                    <div style="padding:16px 24px;background:rgba(76,201,168,.08);border:1px solid rgba(76,201,168,.2);border-radius:var(--radius);text-align:center;">
                        <div style="font-size:1.3rem;font-weight:800;color:#4cc9a8;"><?= countCars(['market'=>'kr']) ?>+</div>
                        <div style="font-size:.8rem;color:var(--text-muted);">سيارة كورية</div>
                    </div>
                    <div style="padding:16px 24px;background:rgba(76,201,168,.08);border:1px solid rgba(76,201,168,.2);border-radius:var(--radius);text-align:center;">
                        <div style="font-size:1.3rem;font-weight:800;color:#4cc9a8;">هيونداي | كيا</div>
                        <div style="font-size:.8rem;color:var(--text-muted);">أشهر الماركات</div>
                    </div>
                </div>
            </div>
            <div data-animate="fade-right" style="text-align:center;font-size:8rem;line-height:1;">🇰🇷</div>
        </div>
    </div>
</section>

<!-- Brands -->
<section style="padding:40px 0;background:var(--dark-lighter);border-bottom:1px solid var(--border);">
    <div class="container">
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <?php foreach (['هيونداي','كيا','جينيسيس','سانياونج'] as $brand): ?>
            <a href="kr.php?q=<?= urlencode($brand) ?>" style="padding:8px 20px;background:rgba(76,201,168,.08);border:1px solid rgba(76,201,168,.2);border-radius:50px;color:#4cc9a8;font-size:.9rem;font-weight:600;transition:var(--transition);" onmouseover="this.style.background='rgba(76,201,168,.15)'" onmouseout="this.style.background='rgba(76,201,168,.08)'"><?= $brand ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Filters -->
<section style="padding:24px 0;background:var(--dark-lighter);border-bottom:1px solid var(--border);">
    <div class="container">
        <form method="GET" action="kr.php" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:center;">
            <div style="position:relative;">
                <svg style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="q" value="<?= h($search) ?>" placeholder="ابحث..." style="padding:10px 44px 10px 16px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);width:200px;outline:none;direction:rtl;">
            </div>
            <select name="category" onchange="this.form.submit()" style="padding:10px 20px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);cursor:pointer;outline:none;">
                <option value="all" <?= $filterCat==='all'?'selected':'' ?>>الكل</option>
                <option value="buy" <?= $filterCat==='buy'?'selected':'' ?>>للبيع</option>
                <option value="bid" <?= $filterCat==='bid'?'selected':'' ?>>للمزاد</option>
            </select>
            <button type="submit" class="btn btn--sm" style="background:#4cc9a8;color:#0f0f1a;border:none;border-radius:50px;font-weight:700;">بحث</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cars)): ?>
        <div style="text-align:center;padding:60px 0;">
            <div style="font-size:3rem;margin-bottom:16px;">🇰🇷</div>
            <h3 style="color:var(--white);">لا توجد سيارات</h3>
            <a href="kr.php" class="btn btn--primary" style="margin-top:20px;">عرض الكل</a>
        </div>
        <?php else: ?>
        <div class="inventory__grid">
            <?php foreach ($cars as $car): ?>
            <div class="car-card" data-animate>
                <div class="car-card__image">
                    <?= carImageHtml($car) ?>
                    <?php if ($car['badge']): ?>
                    <span class="car-card__badge<?= $car['badge_type']==='hot'?' car-card__badge--hot':'' ?>"><?= h($car['badge']) ?></span>
                    <?php endif; ?>
                    <span style="position:absolute;top:12px;left:12px;padding:3px 10px;font-size:.75rem;font-weight:700;border-radius:20px;background:rgba(76,201,168,.15);color:#4cc9a8;border:1px solid rgba(76,201,168,.3);">🇰🇷 كوري</span>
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
                        <div>
                            <?php if ($car['category']==='bid'): ?>
                            <div style="font-size:.72rem;color:var(--text-muted);">سعر البداية</div>
                            <div class="car-card__price"><?= h(formatPrice($car['starting_price'])) ?></div>
                            <?php else: ?>
                            <div class="car-card__price"><?= h(formatPrice($car['price'])) ?></div>
                            <?php endif; ?>
                        </div>
                        <a href="<?= $car['category']==='bid'?'bid.php':'buy.php' ?>?id=<?= $car['id'] ?>" class="btn btn--sm" style="background:#4cc9a8;color:#0f0f1a;border:none;font-weight:700;">
                            <?= $car['category']==='bid'?'مزايدة':'تفاصيل' ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?= buildPagination($totalCars, $perPage, $currentPage, $paginationBase) ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
