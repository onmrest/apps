<?php
$pageTitle  = 'آراء العملاء';
$activePage = 'reviews';
require_once __DIR__ . '/includes/functions.php';

$successMsg = '';
$errorMsg   = '';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errorMsg = 'خطأ في التحقق من الأمان.';
    } else {
        $name   = trim($_POST['name'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $text   = trim($_POST['text'] ?? '');

        if ($name && $text && strlen($text) >= 20) {
            $initials = mb_substr($name, 0, 2);
            $stmt = getDB()->prepare("INSERT INTO reviews (name, country, rating, text, avatar_initials, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$name, $country, $rating, $text, $initials]);
            $successMsg = 'شكراً! تم إرسال تقييمك وسيظهر بعد مراجعة الفريق.';
        } else {
            $errorMsg = 'الرجاء ملء جميع الحقول المطلوبة (النص يجب أن يكون 20 حرفاً على الأقل).';
        }
    }
}

$reviews    = getReviews(false);
$avgRating  = 0;
if ($reviews) {
    $avgRating = round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1);
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section style="padding:140px 0 80px;background:linear-gradient(135deg,var(--secondary),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 50%,rgba(201,168,76,.07) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;" data-animate>
        <span class="section__label">تقييمات حقيقية</span>
        <h1 class="section__title" style="margin-top:12px;">آراء <span class="text-gradient">عملائنا</span></h1>
        <p class="section__desc">تجارب حقيقية من عملاء سعداء حول العالم العربي</p>
        <?php if ($reviews): ?>
        <div style="display:inline-flex;align-items:center;gap:16px;margin-top:32px;padding:20px 40px;background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:var(--radius-lg);">
            <div style="font-size:2.5rem;font-weight:900;color:var(--primary);"><?= number_format($avgRating, 1) ?></div>
            <div style="text-align:right;">
                <div style="display:flex;gap:4px;color:var(--primary);margin-bottom:4px;"><?= starsHtml((int)round($avgRating)) ?></div>
                <div style="font-size:.85rem;color:var(--text-muted);">بناءً على <?= count($reviews) ?> تقييم</div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Alerts -->
<?php if ($successMsg): ?>
<div style="background:rgba(39,174,96,.15);border:1px solid rgba(39,174,96,.3);color:#2ecc71;padding:16px 24px;text-align:center;font-weight:600;">✅ <?= h($successMsg) ?></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
<div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.25);color:#e74c3c;padding:16px 24px;text-align:center;font-weight:600;">❌ <?= h($errorMsg) ?></div>
<?php endif; ?>

<!-- Reviews Grid -->
<section class="section">
    <div class="container">
        <?php if (empty($reviews)): ?>
        <div style="text-align:center;padding:60px 0;">
            <div style="font-size:3rem;margin-bottom:16px;">💬</div>
            <h3 style="color:var(--white);">لا توجد تقييمات بعد</h3>
            <p style="color:var(--text-muted);">كن أول من يشارك تجربته!</p>
        </div>
        <?php else: ?>
        <div class="testimonials__grid">
            <?php foreach ($reviews as $i => $rev): ?>
            <div class="testimonial-card" data-animate data-delay="<?= ($i % 3) * 100 ?>">
                <div class="testimonial-card__stars"><?= starsHtml($rev['rating']) ?></div>
                <p class="testimonial-card__text">"<?= h($rev['text']) ?>"</p>
                <div class="testimonial-card__author">
                    <div class="author__avatar"><?= h($rev['avatar_initials'] ?: mb_substr($rev['name'], 0, 2)) ?></div>
                    <div class="author__info">
                        <strong><?= h($rev['name']) ?></strong>
                        <span><?= h($rev['country']) ?></span>
                    </div>
                    <div style="margin-right:auto;font-size:.75rem;color:var(--text-muted);">
                        <?= date('Y/m', strtotime($rev['created_at'])) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Add Review Form -->
<section class="section section--dark">
    <div class="container">
        <div style="max-width:640px;margin:0 auto;">
            <div class="section__header" data-animate>
                <span class="section__label">شارك تجربتك</span>
                <h2 class="section__title">أضف <span class="text-gradient">تقييمك</span></h2>
                <p class="section__desc">ساعد الآخرين بمشاركة تجربتك معنا</p>
            </div>
            <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:40px;" data-animate>
                <form method="POST" action="reviews.php">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <div class="form__row">
                        <div class="form__group">
                            <label>اسمك الكريم <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="name" placeholder="أحمد محمد" required>
                        </div>
                        <div class="form__group">
                            <label>بلدك</label>
                            <input type="text" name="country" placeholder="المملكة العربية السعودية">
                        </div>
                    </div>
                    <!-- Star Rating -->
                    <div class="form__group">
                        <label>تقييمك <span style="color:#e74c3c;">*</span></label>
                        <div style="display:flex;gap:8px;padding:12px 0;" id="starRating">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                            <label style="cursor:pointer;font-size:1.8rem;color:rgba(255,255,255,.2);transition:.2s;" data-star="<?= $i ?>">★
                                <input type="radio" name="rating" value="<?= $i ?>" style="display:none;" <?= $i === 5 ? 'checked' : '' ?>>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="form__group">
                        <label>تجربتك معنا <span style="color:#e74c3c;">*</span></label>
                        <textarea name="text" rows="5" placeholder="شاركنا تجربتك مع خدماتنا... (20 حرف على الأقل)" required minlength="20"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                        إرسال التقييم
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// Star rating interaction
const stars = document.querySelectorAll('#starRating label');
stars.forEach((star, idx) => {
    star.addEventListener('mouseover', () => {
        const val = parseInt(star.dataset.star);
        stars.forEach(s => {
            s.style.color = parseInt(s.dataset.star) <= val ? 'var(--primary)' : 'rgba(255,255,255,.2)';
        });
    });
    star.addEventListener('mouseout', () => {
        const checked = document.querySelector('#starRating input:checked');
        const val = checked ? parseInt(checked.value) : 5;
        stars.forEach(s => {
            s.style.color = parseInt(s.dataset.star) <= val ? 'var(--primary)' : 'rgba(255,255,255,.2)';
        });
    });
    star.addEventListener('click', () => {
        const val = parseInt(star.dataset.star);
        stars.forEach(s => {
            s.style.color = parseInt(s.dataset.star) <= val ? 'var(--primary)' : 'rgba(255,255,255,.2)';
        });
    });
});
// Init
document.querySelectorAll('#starRating label').forEach(s => {
    s.style.color = parseInt(s.dataset.star) <= 5 ? 'var(--primary)' : 'rgba(255,255,255,.2)';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
