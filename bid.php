<?php
$pageTitle  = 'مزاد السيارات';
$activePage = 'bid';
require_once __DIR__ . '/includes/functions.php';

// Success message
$successMsg = '';
$errorMsg   = '';
if (isset($_GET['success'])) $successMsg = 'تم إرسال عرضك بنجاح! سيتواصل معك فريقنا قريباً.';
if (isset($_GET['error']))   $errorMsg   = 'حدث خطأ، الرجاء المحاولة مجدداً.';

// Single car view
$carId = (int)($_GET['id'] ?? 0);
$singleCar = null;
if ($carId > 0) {
    $stmt = getDB()->prepare("SELECT * FROM cars WHERE id = ? AND category IN ('bid','all') AND status = 'active'");
    $stmt->execute([$carId]);
    $singleCar = $stmt->fetch() ?: null;
}

// Count existing bids for a car
function getBidCount(int $carId): int {
    $stmt = getDB()->prepare("SELECT COUNT(*) FROM bids WHERE car_id = ? AND status != 'rejected'");
    $stmt->execute([$carId]);
    return (int)$stmt->fetchColumn();
}
function getHighestBid(int $carId): float {
    $stmt = getDB()->prepare("SELECT MAX(bid_amount) FROM bids WHERE car_id = ? AND status != 'rejected'");
    $stmt->execute([$carId]);
    return (float)($stmt->fetchColumn() ?: 0);
}

// Listing
$filterMarket = $_GET['market'] ?? 'both';
$perPage      = 9;
$currentPage  = max(1, (int)($_GET['page'] ?? 1));
$offset       = ($currentPage - 1) * $perPage;

$filters = ['category' => 'bid'];
if ($filterMarket !== 'both') $filters['market'] = $filterMarket;

$cars      = getCars($filters, $perPage, $offset);
$totalCars = countCars($filters);
$paginationBase = 'bid.php?market=' . $filterMarket;

require_once __DIR__ . '/includes/header.php';
?>

<!-- Flash Messages -->
<?php if ($successMsg): ?>
<div style="position:fixed;top:80px;right:50%;transform:translateX(50%);z-index:9999;background:linear-gradient(135deg,#27ae60,#2ecc71);color:#fff;padding:16px 32px;border-radius:50px;font-weight:600;box-shadow:0 8px 30px rgba(39,174,96,.3);">✅ <?= h($successMsg) ?></div>
<script>setTimeout(()=>document.querySelector('[style*="top:80px"]').remove(),4000)</script>
<?php endif; ?>
<?php if ($errorMsg): ?>
<div style="position:fixed;top:80px;right:50%;transform:translateX(50%);z-index:9999;background:linear-gradient(135deg,#e74c3c,#c0392b);color:#fff;padding:16px 32px;border-radius:50px;font-weight:600;">❌ <?= h($errorMsg) ?></div>
<script>setTimeout(()=>document.querySelector('[style*="top:80px"]').remove(),4000)</script>
<?php endif; ?>

<!-- Page Hero -->
<section style="padding:140px 0 60px;background:linear-gradient(135deg,rgba(201,168,76,.1),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 50%,rgba(201,168,76,.08) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;">
        <span class="section__label">🔨 مزاد مباشر</span>
        <h1 class="section__title" style="margin-top:12px;">مزاد <span class="text-gradient">السيارات</span></h1>
        <p class="section__desc">شارك في مزاداتنا الحصرية واحصل على سيارة أحلامك بأفضل سعر</p>
    </div>
</section>

<?php if ($singleCar): ?>
<!-- Single Auction Car -->
<section class="section">
    <div class="container">
        <div style="margin-bottom:24px;"><a href="bid.php" style="color:var(--primary);font-size:.9rem;">← العودة للمزادات</a></div>
        <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:48px;align-items:start;">
            <div>
                <div style="border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);aspect-ratio:16/10;background:var(--dark-card);margin-bottom:20px;">
                    <?= carImageHtml($singleCar) ?>
                </div>
                <!-- Specs -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <?php foreach ([['السنة',$singleCar['year']],['المسافة',formatMileage($singleCar['mileage'])],['الوقود',$singleCar['fuel_type']],['ناقل الحركة',$singleCar['transmission']],['اللون',$singleCar['color']],['السوق',$singleCar['market']==='kr'?'🇰🇷 كوري':'🇺🇸 أمريكي']] as [$l,$v]): ?>
                    <div style="padding:12px 16px;background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius);">
                        <div style="font-size:.75rem;color:var(--text-muted);"><?= h($l) ?></div>
                        <div style="font-weight:700;color:var(--white);"><?= h((string)$v) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h1 style="font-size:1.8rem;font-weight:800;color:var(--white);margin-bottom:12px;"><?= h($singleCar['name']) ?></h1>

                <!-- Auction Stats -->
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:28px;">
                    <div style="padding:16px;background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);text-align:center;">
                        <div style="font-size:1.2rem;font-weight:800;color:var(--primary);"><?= h(formatPrice($singleCar['starting_price'])) ?></div>
                        <div style="font-size:.75rem;color:var(--text-muted);">سعر البداية</div>
                    </div>
                    <div style="padding:16px;background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);text-align:center;">
                        <?php $highest = getHighestBid($singleCar['id']); ?>
                        <div style="font-size:1.2rem;font-weight:800;color:var(--primary);"><?= $highest > 0 ? h(formatPrice($highest)) : '—' ?></div>
                        <div style="font-size:.75rem;color:var(--text-muted);">أعلى عرض</div>
                    </div>
                    <div style="padding:16px;background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);text-align:center;">
                        <div style="font-size:1.2rem;font-weight:800;color:var(--primary);"><?= getBidCount($singleCar['id']) ?></div>
                        <div style="font-size:.75rem;color:var(--text-muted);">عروض مقدمة</div>
                    </div>
                </div>

                <?php if ($singleCar['description']): ?>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:24px;"><?= h($singleCar['description']) ?></p>
                <?php endif; ?>

                <!-- Bid Form -->
                <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;">
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--white);margin-bottom:20px;">🔨 قدّم عرضك الآن</h3>
                    <form action="api/bid.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <input type="hidden" name="car_id" value="<?= $singleCar['id'] ?>">
                        <div class="form__row">
                            <div class="form__group"><label>اسمك الكامل</label><input type="text" name="bidder_name" placeholder="أحمد محمد" required></div>
                            <div class="form__group"><label>رقم الهاتف</label><input type="tel" name="bidder_phone" placeholder="+xxx" required></div>
                        </div>
                        <div class="form__group"><label>البريد الإلكتروني (اختياري)</label><input type="email" name="bidder_email" placeholder="email@example.com"></div>
                        <div class="form__group">
                            <label>مبلغ عرضك (USD)</label>
                            <input type="number" name="bid_amount" min="<?= $highest > 0 ? $highest + 100 : $singleCar['starting_price'] ?>" step="100"
                                   placeholder="<?= $highest > 0 ? $highest + 500 : $singleCar['starting_price'] ?>"
                                   required style="font-size:1.1rem;">
                            <small style="color:var(--text-muted);font-size:.8rem;">الحد الأدنى: <?= h(formatPrice($highest > 0 ? $highest + 100 : $singleCar['starting_price'])) ?></small>
                        </div>
                        <div class="form__group"><label>ملاحظات (اختياري)</label><textarea name="notes" rows="2" placeholder="أي تفاصيل إضافية..."></textarea></div>
                        <button type="submit" class="btn btn--primary btn--full" style="font-size:1.05rem;">
                            🔨 تقديم العرض
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Auctions Listing -->
<section style="padding:24px 0;background:var(--dark-lighter);border-bottom:1px solid var(--border);">
    <div class="container" style="text-align:center;">
        <div style="display:inline-flex;gap:8px;">
            <a href="bid.php?market=both" class="filter-btn <?= $filterMarket==='both'?'active':'' ?>">الكل</a>
            <a href="bid.php?market=kr"   class="filter-btn <?= $filterMarket==='kr'?'active':'' ?>">🇰🇷 كوري</a>
            <a href="bid.php?market=us"   class="filter-btn <?= $filterMarket==='us'?'active':'' ?>">🇺🇸 أمريكي</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cars)): ?>
        <div style="text-align:center;padding:60px 0;">
            <div style="font-size:3rem;margin-bottom:16px;">🔨</div>
            <h3 style="color:var(--white);">لا توجد مزادات متاحة حالياً</h3>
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
                    <!-- Bid count badge -->
                    <?php $bc = getBidCount($car['id']); ?>
                    <?php if ($bc > 0): ?>
                    <span style="position:absolute;bottom:12px;left:12px;padding:3px 10px;font-size:.75rem;font-weight:700;border-radius:20px;background:rgba(231,76,60,.15);color:#e74c3c;border:1px solid rgba(231,76,60,.3);">🔥 <?= $bc ?> عروض</span>
                    <?php endif; ?>
                </div>
                <div class="car-card__body">
                    <div class="car-card__header">
                        <h3 class="car-card__name"><?= h($car['name']) ?></h3>
                        <span class="car-card__year"><?= h($car['year']) ?></span>
                    </div>
                    <div class="car-card__specs">
                        <div class="spec"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg><?= h(formatMileage($car['mileage'])) ?></div>
                        <div class="spec"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg><?= h($car['fuel_type']) ?></div>
                        <div class="spec"><?= $car['market']==='kr'?'🇰🇷':'🇺🇸' ?> <?= $car['market']==='kr'?'كوري':'أمريكي' ?></div>
                    </div>
                    <div class="car-card__footer">
                        <div>
                            <div style="font-size:.72rem;color:var(--text-muted);">سعر البداية</div>
                            <div class="car-card__price"><?= h(formatPrice($car['starting_price'])) ?></div>
                        </div>
                        <a href="bid.php?id=<?= $car['id'] ?>" class="btn btn--primary btn--sm">🔨 مزايدة</a>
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
