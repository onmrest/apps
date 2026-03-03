<?php
$pageTitle  = 'كيف نعمل';
$activePage = 'how';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section style="padding:140px 0 80px;background:linear-gradient(135deg,var(--secondary),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 50%,rgba(201,168,76,.07) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;" data-animate>
        <span class="section__label">طريقة العمل</span>
        <h1 class="section__title" style="margin-top:12px;">كيف نعمل <span class="text-gradient">معك؟</span></h1>
        <p class="section__desc" style="max-width:700px;">نظام متكامل وشفاف لضمان حصولك على أفضل سيارة بأعلى جودة وأنسب سعر دون أي تعقيد</p>
    </div>
</section>

<!-- Main Process Steps -->
<section class="section">
    <div class="container">
        <div style="display:flex;flex-direction:column;gap:60px;">
            <?php $steps = [
                ['01', getSetting('how_step1_title','اختر السيارة'), getSetting('how_step1_desc','تصفح مخزوننا الواسع من السيارات الكورية والأمريكية'),
                    'تصفح مخزوننا الواسع من السيارات الكورية والأمريكية. يمكنك الفلترة حسب الماركة، السنة، السعر، نوع الوقود، والسوق. كما يمكنك التواصل معنا لطلب سيارة بمواصفات محددة إذا لم تجدها في موقعنا.',
                    '🔍', ['تصفح مئات السيارات', 'فلترة متقدمة', 'طلب مواصفات خاصة', 'مقارنة الأسعار']],
                ['02', getSetting('how_step2_title','تواصل معنا'), getSetting('how_step2_desc','تواصل مع فريقنا المتخصص'),
                    'بعد اختيار السيارة المناسبة، تواصل مع فريقنا المتخصص عبر الواتساب أو الهاتف أو نموذج الاتصال. سيجيب فريقنا على جميع استفساراتك ويقدم لك عرض سعر شامل يتضمن سعر السيارة وتكاليف الشحن والجمارك.',
                    '📞', ['واتساب 24/7', 'مكالمة مجانية', 'رد سريع خلال ساعة', 'عرض سعر شامل']],
                ['03', getSetting('how_step3_title','إتمام الصفقة'), getSetting('how_step3_desc','نتولى جميع إجراءات الشراء'),
                    'بعد الموافقة على العرض، نتولى نحن جميع الإجراءات: فحص السيارة ميدانياً، استكمال إجراءات الشراء، استخراج الوثائق الرسمية، التأمين، وترتيبات الشحن الدولي حتى ميناء وجهتك.',
                    '📋', ['فحص ميداني شامل', 'وثائق رسمية معتمدة', 'تأمين على الشحنة', 'تتبع مستمر للشحن']],
                ['04', getSetting('how_step4_title','استلم سيارتك'), getSetting('how_step4_desc','استلم سيارتك في الوقت المحدد'),
                    'تصل سيارتك إلى الميناء في الوقت المحدد مع جميع الأوراق الرسمية جاهزة للتخليص الجمركي. فريقنا يتابع معك حتى اللحظة الأخيرة لضمان استلامك السيارة بأفضل حال.',
                    '✅', ['إشعار عند الوصول', 'مستندات جاهزة', 'دعم التخليص الجمركي', 'ضمان رضا العميل']],
            ]; ?>

            <?php foreach ($steps as $i => [$num, $title, $shortDesc, $fullDesc, $icon, $features]): ?>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;" data-animate>
                <?php if ($i % 2 === 0): ?>
                <!-- Text on right, visual on left -->
                <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:48px;text-align:center;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:0;right:0;left:0;height:3px;background:var(--gradient);"></div>
                    <div style="font-size:5rem;margin-bottom:16px;"><?= $icon ?></div>
                    <div style="font-size:3.5rem;font-weight:900;color:rgba(255,255,255,.04);position:absolute;bottom:16px;left:24px;line-height:1;"><?= $num ?></div>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <?php foreach ($features as $feat): ?>
                        <div style="display:flex;align-items:center;gap:10px;background:rgba(201,168,76,.06);border:1px solid rgba(201,168,76,.1);border-radius:8px;padding:10px 16px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span style="font-size:.9rem;color:var(--text);"><?= $feat ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div>
                    <div style="display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;background:var(--gradient);border-radius:50%;font-size:1.2rem;font-weight:800;color:var(--dark);margin-bottom:20px;"><?= $num ?></div>
                    <h2 style="font-size:1.8rem;font-weight:800;color:var(--white);margin-bottom:16px;"><?= h($title) ?></h2>
                    <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.9;"><?= h($fullDesc) ?></p>
                </div>
                <?php else: ?>
                <!-- Text on left, visual on right -->
                <div>
                    <div style="display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;background:var(--gradient);border-radius:50%;font-size:1.2rem;font-weight:800;color:var(--dark);margin-bottom:20px;"><?= $num ?></div>
                    <h2 style="font-size:1.8rem;font-weight:800;color:var(--white);margin-bottom:16px;"><?= h($title) ?></h2>
                    <p style="color:var(--text-muted);font-size:1.05rem;line-height:1.9;"><?= h($fullDesc) ?></p>
                </div>
                <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:48px;text-align:center;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:0;right:0;left:0;height:3px;background:var(--gradient);"></div>
                    <div style="font-size:5rem;margin-bottom:16px;"><?= $icon ?></div>
                    <div style="font-size:3.5rem;font-weight:900;color:rgba(255,255,255,.04);position:absolute;bottom:16px;left:24px;line-height:1;"><?= $num ?></div>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <?php foreach ($features as $feat): ?>
                        <div style="display:flex;align-items:center;gap:10px;background:rgba(201,168,76,.06);border:1px solid rgba(201,168,76,.1);border-radius:8px;padding:10px 16px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span style="font-size:.9rem;color:var(--text);"><?= $feat ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section--dark">
    <div class="container">
        <div class="section__header" data-animate>
            <span class="section__label">الأسئلة الشائعة</span>
            <h2 class="section__title">أسئلة <span class="text-gradient">متكررة</span></h2>
        </div>
        <?php $faqs = [
            ['كم يستغرق الشحن من كوريا؟', 'عادةً ما يستغرق الشحن من كوريا الجنوبية من 3 إلى 5 أسابيع حسب وجهتك. نوفر لك رقم التتبع لمتابعة شحنتك أولاً بأول.'],
            ['هل تضمنون حالة السيارة؟', 'نعم، نوفر تقرير فحص شامل لكل سيارة قبل الشراء، وتأتي السيارة مع شهادة فحص مدققة تضمن مطابقتها للوصف.'],
            ['ما هي طرق الدفع المتاحة؟', 'نقبل التحويل البنكي الدولي، والدفع عند الاستلام في بعض الحالات. نوفر عقد رسمي يحمي حقوقك كاملاً.'],
            ['هل تساعدون في التخليص الجمركي؟', 'نقدم الدعم الكامل في إعداد مستندات التخليص الجمركي، وبالتنسيق مع وكلاء جمارك موثوقين في بلدك.'],
            ['ماذا لو كانت السيارة تالفة عند الوصول؟', 'جميع شحناتنا مؤمن عليها بشكل كامل. في حالة أي ضرر خلال الشحن، نضمن لك التعويض الكامل وفق بنود التأمين.'],
        ]; ?>
        <div style="max-width:800px;margin:0 auto;display:flex;flex-direction:column;gap:16px;">
            <?php foreach ($faqs as $i => [$q, $a]): ?>
            <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;" data-animate data-delay="<?= $i*80 ?>">
                <button onclick="this.parentElement.classList.toggle('faq-open')"
                        style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:20px 24px;background:none;border:none;color:var(--white);font-family:var(--font);font-size:1rem;font-weight:600;cursor:pointer;text-align:right;">
                    <?= h($q) ?>
                    <svg class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" style="flex-shrink:0;margin-right:16px;transition:.3s;"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-body" style="max-height:0;overflow:hidden;transition:max-height .4s ease;">
                    <p style="padding:0 24px 20px;color:var(--text-muted);line-height:1.8;border-top:1px solid var(--border);padding-top:16px;"><?= h($a) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <div class="cta__card" data-animate>
            <h2 class="cta__title">مستعد للبدء؟ تواصل معنا الآن</h2>
            <p class="cta__text">فريقنا متاح على مدار الساعة للإجابة على استفساراتك ومساعدتك في اختيار سيارتك</p>
            <div class="cta__actions">
                <a href="cars.php" class="btn btn--white btn--lg">تصفح السيارات</a>
                <a href="contact.php" class="btn btn--outline-white btn--lg">اتصل بنا</a>
            </div>
        </div>
    </div>
</section>

<style>
.faq-open .faq-body { max-height: 200px !important; }
.faq-open .faq-arrow { transform: rotate(180deg); }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
