<?php
$pageTitle  = '';
$activePage = 'home';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$heroTitle    = getSetting('hero_title');
$heroSubtitle = getSetting('hero_subtitle');
$aboutText1   = getSetting('about_text1');
$aboutText2   = getSetting('about_text2');
$statsCars    = getSetting('stats_cars', '500');
$statsClients = getSetting('stats_clients', '1200');
$statsCountries = getSetting('stats_countries', '25');
$statsExp     = getSetting('stats_experience', '10');

$featuredCars = getCars(['featured' => true], 6);
$testimonials = getReviews(true, 6);
?>

<!-- Hero -->
<section class="hero" id="hero">
    <div class="hero__overlay"></div>
    <div class="hero__particles" id="particles"></div>
    <div class="container">
        <div class="hero__content" data-animate>
            <span class="hero__badge">✨ <?= h(getSetting('site_name')) ?> — <?= h(getSetting('site_tagline')) ?></span>
            <h1 class="hero__title">
                <?= h($heroTitle) ?>
                <span class="text-gradient"> بكل ثقة</span>
            </h1>
            <p class="hero__subtitle"><?= h($heroSubtitle) ?></p>
            <div class="hero__actions">
                <a href="cars.php" class="btn btn--primary btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    تصفح السيارات
                </a>
                <a href="contact.php" class="btn btn--outline btn--lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
                    تواصل معنا
                </a>
            </div>
            <div class="hero__stats-bar">
                <div class="hero__stat">
                    <strong><?= h($statsCars) ?>+</strong>
                    <span>سيارة مُصدَّرة</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <strong><?= h($statsClients) ?>+</strong>
                    <span>عميل راضٍ</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <strong><?= h($statsCountries) ?>+</strong>
                    <span>دولة نخدمها</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <strong><?= h($statsExp) ?>+</strong>
                    <span>سنة خبرة</span>
                </div>
            </div>
        </div>
    </div>
    <div class="hero__scroll"><a href="#about"><span></span></a></div>
</section>

<!-- About -->
<section class="section" id="about">
    <div class="container">
        <div class="about__grid">
            <div class="about__image" data-animate="fade-left">
                <div class="about__image-wrapper">
                    <div class="about__image-placeholder">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="1" opacity=".3"><path d="M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h11a2 2 0 012 2v3"/><rect x="9" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="16" r="1"/></svg>
                        <span>كارز اوكشن</span>
                    </div>
                </div>
                <div class="about__experience-badge">
                    <span class="experience__number"><?= h($statsExp) ?>+</span>
                    <span class="experience__text">سنة خبرة</span>
                </div>
            </div>
            <div class="about__content" data-animate="fade-right">
                <span class="section__label">من نحن</span>
                <h2 class="section__title">شركة رائدة في <span class="text-gradient">تصدير السيارات</span></h2>
                <p class="about__text"><?= h($aboutText1) ?></p>
                <p class="about__text"><?= h($aboutText2) ?></p>
                <div class="about__features">
                    <div class="about__feature">
                        <div class="feature__icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
                        <span>فحص دقيق للسيارات</span>
                    </div>
                    <div class="about__feature">
                        <div class="feature__icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                        <span>توثيق كامل وشفاف</span>
                    </div>
                    <div class="about__feature">
                        <div class="feature__icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                        <span>تسليم في الوقت المحدد</span>
                    </div>
                    <div class="about__feature">
                        <div class="feature__icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                        <span>ضمان الجودة والأمان</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="section section--dark" id="services">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">ما نقدمه</span>
            <h2 class="section__title">خدماتنا <span class="text-gradient">المتميزة</span></h2>
            <p class="section__desc">نقدم حلولاً متكاملة لاستيراد وتصدير السيارات بأعلى معايير الجودة</p>
        </div>
        <div class="services__grid">
            <?php $services = [
                ['🚗', 'تصدير من كوريا', 'سيارات كورية مستعملة وجديدة بأفضل الأسعار، هيونداي وكيا وجينيسيس وغيرها'],
                ['🇺🇸', 'تصدير من أمريكا', 'سيارات أمريكية متنوعة من مزادات IAAI وCopart وغيرها بأسعار تنافسية'],
                ['🔍', 'فحص وتقييم', 'فحص شامل ودقيق لكل سيارة قبل الشراء مع تقرير مفصل عن حالتها'],
                ['📦', 'شحن دولي', 'خدمات شحن موثوقة لجميع دول العالم مع تأمين شامل على البضائع'],
                ['📋', 'تخليص جمركي', 'نتولى جميع إجراءات التخليص الجمركي والأوراق الرسمية نيابةً عنك'],
                ['🤝', 'دعم ما بعد البيع', 'فريق متخصص لدعمك بعد الاستلام والإجابة على جميع استفساراتك'],
            ]; ?>
            <?php foreach ($services as $i => [$icon, $title, $desc]): ?>
            <div class="service-card" data-animate data-delay="<?= $i * 100 ?>">
                <div class="service-card__icon" style="font-size:1.8rem;"><?= $icon ?></div>
                <h3 class="service-card__title"><?= $title ?></h3>
                <p class="service-card__text"><?= $desc ?></p>
                <span class="service-card__number">0<?= $i + 1 ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Cars -->
<section class="section" id="inventory">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">مخزوننا</span>
            <h2 class="section__title">السيارات <span class="text-gradient">المميزة</span></h2>
            <p class="section__desc">تشكيلة مختارة من أفضل السيارات الكورية والأمريكية المتاحة حالياً</p>
        </div>
        <div class="inventory__filters">
            <button class="filter-btn active" data-filter="all">جميع السيارات</button>
            <button class="filter-btn" data-filter="buy">للبيع المباشر</button>
            <button class="filter-btn" data-filter="bid">للمزاد</button>
            <button class="filter-btn" data-filter="kr">كوري</button>
            <button class="filter-btn" data-filter="us">أمريكي</button>
        </div>
        <div class="inventory__grid">
            <?php foreach ($featuredCars as $car): ?>
            <div class="car-card" data-category="<?= h($car['category']) ?>" data-market="<?= h($car['market']) ?>" data-animate>
                <div class="car-card__image">
                    <?= carImageHtml($car) ?>
                    <?php if ($car['badge']): ?>
                    <span class="car-card__badge<?= $car['badge_type'] === 'hot' ? ' car-card__badge--hot' : '' ?>"><?= h($car['badge']) ?></span>
                    <?php endif; ?>
                    <span style="position:absolute;top:12px;left:12px;padding:3px 10px;font-size:0.75rem;font-weight:700;border-radius:20px;background:<?= $car['market'] === 'kr' ? 'rgba(76,201,168,0.15)' : 'rgba(76,133,201,0.15)' ?>;color:<?= $car['market'] === 'kr' ? '#4cc9a8' : '#4c85c9' ?>;border:1px solid <?= $car['market'] === 'kr' ? 'rgba(76,201,168,0.3)' : 'rgba(76,133,201,0.3)' ?>;">
                        <?= $car['market'] === 'kr' ? '🇰🇷 كوري' : '🇺🇸 أمريكي' ?>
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
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <?= h($car['fuel_type']) ?>
                        </div>
                        <div class="spec">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v4M12 19v4M4.22 4.22l2.83 2.83M16.95 16.95l2.83 2.83M1 12h4M19 12h4M4.22 19.78l2.83-2.83M16.95 7.05l2.83-2.83"/></svg>
                            <?= h($car['transmission']) ?>
                        </div>
                    </div>
                    <div class="car-card__footer">
                        <div>
                            <?php if ($car['category'] === 'bid'): ?>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:2px;">سعر البداية</div>
                            <div class="car-card__price"><?= h(formatPrice($car['starting_price'])) ?></div>
                            <?php else: ?>
                            <div class="car-card__price"><?= h(formatPrice($car['price'])) ?></div>
                            <?php endif; ?>
                        </div>
                        <a href="<?= $car['category'] === 'bid' ? 'bid.php' : 'buy.php' ?>?id=<?= $car['id'] ?>" class="btn btn--primary btn--sm">
                            <?= $car['category'] === 'bid' ? 'المزايدة' : 'تفاصيل' ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="inventory__cta" data-animate>
            <a href="cars.php" class="btn btn--outline btn--lg">
                عرض جميع السيارات
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section stats" id="stats">
    <div class="stats__bg"></div>
    <div class="container">
        <div class="stats__grid">
            <?php $stats = [
                ['🚗', $statsCars, 'سيارة مُصدَّرة'],
                ['👥', $statsClients, 'عميل سعيد'],
                ['🌍', $statsCountries, 'دولة حول العالم'],
                ['📅', $statsExp, 'سنة من الخبرة'],
            ]; ?>
            <?php foreach ($stats as $i => [$icon, $num, $label]): ?>
            <div class="stat-card" data-animate data-delay="<?= $i * 100 ?>">
                <div class="stat-card__icon" style="font-size:1.8rem;"><?= $icon ?></div>
                <span class="stat-card__number" data-target="<?= h($num) ?>"><?= h($num) ?></span>
                <span class="stat-card__label"><?= h($label) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process -->
<section class="section section--dark" id="process">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">طريقة العمل</span>
            <h2 class="section__title">كيف نعمل <span class="text-gradient">معك؟</span></h2>
            <p class="section__desc">أربع خطوات بسيطة للحصول على سيارة أحلامك</p>
        </div>
        <div class="process__grid">
            <?php $steps = [
                [getSetting('how_step1_title','اختر السيارة'), getSetting('how_step1_desc','تصفح مخزوننا الواسع')],
                [getSetting('how_step2_title','تواصل معنا'), getSetting('how_step2_desc','تواصل مع فريقنا')],
                [getSetting('how_step3_title','إتمام الصفقة'), getSetting('how_step3_desc','نتولى الإجراءات')],
                [getSetting('how_step4_title','استلم سيارتك'), getSetting('how_step4_desc','استلم سيارتك')],
            ]; ?>
            <?php foreach ($steps as $i => [$title, $desc]): ?>
            <div class="process-step" data-animate data-delay="<?= $i * 150 ?>">
                <?php if ($i > 0): ?><div class="process-step__line"></div><?php endif; ?>
                <div class="process-step__number">0<?= $i + 1 ?></div>
                <div class="process-step__content">
                    <h3><?= h($title) ?></h3>
                    <p><?= h($desc) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:48px;" data-animate>
            <a href="how-we-work.php" class="btn btn--primary">اقرأ المزيد عن طريقة عملنا</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<?php if ($testimonials): ?>
<section class="section" id="testimonials">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">آراء العملاء</span>
            <h2 class="section__title">ماذا يقول <span class="text-gradient">عملاؤنا؟</span></h2>
            <p class="section__desc">تجارب حقيقية من عملاء سعداء حول العالم</p>
        </div>
        <div class="testimonials__grid">
            <?php foreach ($testimonials as $i => $rev): ?>
            <div class="testimonial-card" data-animate data-delay="<?= $i * 100 ?>">
                <div class="testimonial-card__stars"><?= starsHtml($rev['rating']) ?></div>
                <p class="testimonial-card__text">"<?= h($rev['text']) ?>"</p>
                <div class="testimonial-card__author">
                    <div class="author__avatar"><?= h($rev['avatar_initials'] ?: mb_substr($rev['name'], 0, 2)) ?></div>
                    <div class="author__info">
                        <strong><?= h($rev['name']) ?></strong>
                        <span><?= h($rev['country']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:48px;" data-animate>
            <a href="reviews.php" class="btn btn--outline">قراءة جميع التقييمات</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <div class="cta__card" data-animate>
            <h2 class="cta__title">هل أنت مستعد للحصول على سيارة أحلامك؟</h2>
            <p class="cta__text">تواصل مع فريقنا المتخصص الآن وسنساعدك في اختيار أفضل السيارات بأنسب الأسعار</p>
            <div class="cta__actions">
                <a href="cars.php" class="btn btn--white btn--lg">تصفح السيارات الآن</a>
                <a href="contact.php" class="btn btn--outline-white btn--lg">تواصل معنا</a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section section--dark" id="contact">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">تواصل معنا</span>
            <h2 class="section__title">نحن هنا <span class="text-gradient">لمساعدتك</span></h2>
        </div>
        <div class="contact__grid">
            <div class="contact__info" data-animate="fade-left">
                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg></div>
                    <div><h4>الهاتف</h4><p><?= h(getSetting('phone')) ?></p></div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                    <div><h4>البريد الإلكتروني</h4><p><?= h(getSetting('email')) ?></p></div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-info-card__icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
                    <div><h4>العنوان</h4><p><?= h(getSetting('address')) ?></p></div>
                </div>
            </div>
            <div class="contact__form" data-animate="fade-right">
                <form id="contactForm" action="api/contact.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <div class="form__row">
                        <div class="form__group"><label>الاسم الكامل</label><input type="text" name="name" placeholder="أحمد محمد" required></div>
                        <div class="form__group"><label>رقم الهاتف</label><input type="tel" name="phone" placeholder="+966 5x xxx xxxx" required></div>
                    </div>
                    <div class="form__group"><label>البريد الإلكتروني (اختياري)</label><input type="email" name="email" placeholder="example@email.com"></div>
                    <div class="form__group">
                        <label>موضوع الرسالة</label>
                        <select name="subject">
                            <option value="استفسار عام">استفسار عام</option>
                            <option value="استفسار عن سيارة">استفسار عن سيارة</option>
                            <option value="طلب عرض سعر">طلب عرض سعر</option>
                            <option value="شكوى">شكوى</option>
                        </select>
                    </div>
                    <div class="form__group"><label>رسالتك</label><textarea name="message" rows="4" placeholder="اكتب رسالتك هنا..." required></textarea></div>
                    <button type="submit" class="btn btn--primary btn--full">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
