<?php
$pageTitle  = 'جميع السيارات';
$activePage = 'cars';
require_once __DIR__ . '/includes/functions.php';

// Filters
$filterCat    = $_GET['category'] ?? 'all';
$filterMarket = $_GET['market']   ?? 'both';
$filterFuel   = $_GET['fuel']     ?? '';
$search       = trim($_GET['q'] ?? '');
$perPage      = 12;
$currentPage  = max(1, (int)($_GET['page'] ?? 1));
$offset       = ($currentPage - 1) * $perPage;

$filters = [];
if ($filterCat    !== 'all')  $filters['category']  = $filterCat;
if ($filterMarket !== 'both') $filters['market']     = $filterMarket;
if ($filterFuel)              $filters['fuel_type']  = $filterFuel;
if ($search)                  $filters['search']     = $search;

$cars       = getCars($filters, $perPage, $offset);
$totalCars  = countCars($filters);
$totalPages = (int)ceil($totalCars / $perPage);

// Build pagination base URL
$queryParts = array_filter(['category' => $filterCat, 'market' => $filterMarket, 'fuel' => $filterFuel, 'q' => $search]);
$paginationBase = 'cars.php?' . http_build_query($queryParts);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section style="padding:140px 0 60px;background:linear-gradient(135deg,var(--secondary),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,rgba(201,168,76,.07) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;">
        <span class="section__label">مخزوننا</span>
        <h1 class="section__title" style="margin-top:12px;">جميع <span class="text-gradient">السيارات</span></h1>
        <p class="section__desc">تصفح مجموعتنا الواسعة من السيارات الكورية والأمريكية</p>
    </div>
</section>

<!-- Filters & Search -->
<section style="padding:40px 0;background:var(--dark-lighter);border-bottom:1px solid var(--border);">
    <div class="container">
        <form method="GET" action="cars.php" style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:center;">
            <!-- Search -->
            <div style="position:relative;flex:1;min-width:220px;max-width:340px;">
                <svg style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="q" value="<?= h($search) ?>" placeholder="ابحث عن سيارة..." style="width:100%;padding:11px 44px 11px 16px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);font-size:.9rem;outline:none;direction:rtl;">
            </div>
            <!-- Category -->
            <select name="category" onchange="this.form.submit()" style="padding:11px 20px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);font-size:.9rem;cursor:pointer;outline:none;">
                <option value="all" <?= $filterCat==='all'?'selected':'' ?>>كل الأنواع</option>
                <option value="buy" <?= $filterCat==='buy'?'selected':'' ?>>شراء مباشر</option>
                <option value="bid" <?= $filterCat==='bid'?'selected':'' ?>>مزاد</option>
            </select>
            <!-- Market -->
            <select name="market" onchange="this.form.submit()" style="padding:11px 20px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);font-size:.9rem;cursor:pointer;outline:none;">
                <option value="both" <?= $filterMarket==='both'?'selected':'' ?>>كل الأسواق</option>
                <option value="kr"   <?= $filterMarket==='kr'?'selected':'' ?>>🇰🇷 كوري</option>
                <option value="us"   <?= $filterMarket==='us'?'selected':'' ?>>🇺🇸 أمريكي</option>
            </select>
            <!-- Fuel -->
            <select name="fuel" onchange="this.form.submit()" style="padding:11px 20px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:50px;color:var(--white);font-family:var(--font);font-size:.9rem;cursor:pointer;outline:none;">
                <option value="" <?= $filterFuel===''?'selected':'' ?>>كل الوقود</option>
                <option value="بنزين"    <?= $filterFuel==='بنزين'?'selected':'' ?>>بنزين</option>
                <option value="ديزل"     <?= $filterFuel==='ديزل'?'selected':'' ?>>ديزل</option>
                <option value="هجين"     <?= $filterFuel==='هجين'?'selected':'' ?>>هجين</option>
                <option value="كهربائي"  <?= $filterFuel==='كهربائي'?'selected':'' ?>>كهربائي</option>
            </select>
            <button type="submit" class="btn btn--primary" style="padding:11px 28px;">بحث</button>
            <?php if ($search || $filterCat !== 'all' || $filterMarket !== 'both' || $filterFuel): ?>
            <a href="cars.php" class="btn btn--outline" style="padding:11px 20px;">إعادة تعيين</a>
            <?php endif; ?>
        </form>

        <!-- Results count -->
        <p style="text-align:center;margin-top:20px;color:var(--text-muted);font-size:.9rem;">
            عرض <?= min($totalCars, $perPage) ?> من أصل <strong style="color:var(--primary);"><?= $totalCars ?></strong> سيارة
        </p>
    </div>
</section>

<!-- Cars Grid -->
<section class="section">
    <div class="container">
        <?php if (empty($cars)): ?>
        <div style="text-align:center;padding:80px 0;">
            <div style="font-size:4rem;margin-bottom:20px;">🚗</div>
            <h3 style="color:var(--white);margin-bottom:12px;">لا توجد سيارات متطابقة</h3>
            <p style="color:var(--text-muted);margin-bottom:28px;">جرب تغيير معايير البحث</p>
            <a href="cars.php" class="btn btn--primary">عرض جميع السيارات</a>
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
                    <span style="position:absolute;top:12px;left:12px;padding:3px 10px;font-size:.75rem;font-weight:700;border-radius:20px;background:<?= $car['market']==='kr'?'rgba(76,201,168,.15)':'rgba(76,133,201,.15)' ?>;color:<?= $car['market']==='kr'?'#4cc9a8':'#4c85c9' ?>;border:1px solid <?= $car['market']==='kr'?'rgba(76,201,168,.3)':'rgba(76,133,201,.3)' ?>;">
                        <?= $car['market']==='kr'?'🇰🇷 كوري':'🇺🇸 أمريكي' ?>
                    </span>
                </div>
                <div class="car-card__body">
                    <div class="car-card__header">
                        <h3 class="car-card__name"><?= h($car['name']) ?></h3>
                        <span class="car-card__year"><?= h($car['year']) ?></span>
                    </div>
                    <div class="car-card__specs">
                        <div class="spec">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?= h(formatMileage($car['mileage'])) ?>
                        </div>
                        <div class="spec">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            <?= h($car['fuel_type']) ?>
                        </div>
                        <div class="spec">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4"/></svg>
                            <?= h($car['transmission']) ?>
                        </div>
                    </div>
                    <?php if ($car['description']): ?>
                    <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:16px;line-height:1.6;"><?= h(mb_substr($car['description'], 0, 80)) ?>...</p>
                    <?php endif; ?>
                    <div class="car-card__footer">
                        <div>
                            <?php if ($car['category']==='bid'): ?>
                            <div style="font-size:.72rem;color:var(--text-muted);">سعر البداية</div>
                            <div class="car-card__price"><?= h(formatPrice($car['starting_price'])) ?></div>
                            <?php else: ?>
                            <div class="car-card__price"><?= h(formatPrice($car['price'])) ?></div>
                            <?php endif; ?>
                        </div>
                        <a href="<?= $car['category']==='bid'?'bid.php':'buy.php' ?>?id=<?= $car['id'] ?>" class="btn btn--primary btn--sm">
                            <?= $car['category']==='bid'?'مزايدة':'تفاصيل' ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?= buildPagination($totalCars, $perPage, $currentPage, $paginationBase) ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
