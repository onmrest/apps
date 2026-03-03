<?php
$pageTitle  = 'اتصل بنا';
$activePage = 'contact';
require_once __DIR__ . '/includes/functions.php';

$successMsg = isset($_GET['success']) ? 'تم إرسال رسالتك بنجاح! سيتواصل معك فريقنا خلال 24 ساعة.' : '';
$errorMsg   = isset($_GET['error'])   ? 'حدث خطأ أثناء إرسال الرسالة، الرجاء المحاولة مجدداً.' : '';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section style="padding:140px 0 80px;background:linear-gradient(135deg,var(--secondary),var(--dark));position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 40% 50%,rgba(201,168,76,.07) 0%,transparent 60%);"></div>
    <div class="container" style="position:relative;text-align:center;" data-animate>
        <span class="section__label">نحن هنا</span>
        <h1 class="section__title" style="margin-top:12px;">تواصل <span class="text-gradient">معنا</span></h1>
        <p class="section__desc">فريقنا متاح على مدار الساعة للإجابة على استفساراتك</p>
    </div>
</section>

<!-- Alerts -->
<?php if ($successMsg): ?>
<div style="background:rgba(39,174,96,.12);border:1px solid rgba(39,174,96,.3);color:#2ecc71;padding:16px 24px;text-align:center;font-weight:600;">✅ <?= h($successMsg) ?></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
<div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.25);color:#e74c3c;padding:16px 24px;text-align:center;font-weight:600;">❌ <?= h($errorMsg) ?></div>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="contact__grid">
            <!-- Info Cards -->
            <div class="contact__info" data-animate="fade-left">
                <div class="contact-info-card">
                    <div class="contact-info-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>
                    </div>
                    <div>
                        <h4>الهاتف</h4>
                        <p><?= h(getSetting('phone')) ?></p>
                        <p style="margin-top:4px;"><a href="tel:<?= h(getSetting('phone')) ?>" class="btn btn--primary btn--sm" style="margin-top:8px;display:inline-flex;">اتصل الآن</a></p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </div>
                    <div>
                        <h4>واتساب</h4>
                        <p><?= h(getSetting('phone')) ?></p>
                        <a href="https://wa.me/<?= h(getSetting('whatsapp')) ?>?text=مرحباً، أريد الاستفسار عن سيارة" target="_blank" class="btn btn--primary btn--sm" style="margin-top:8px;display:inline-flex;background:linear-gradient(135deg,#25d366,#128c7e);">فتح واتساب</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <h4>البريد الإلكتروني</h4>
                        <p><?= h(getSetting('email')) ?></p>
                        <a href="mailto:<?= h(getSetting('email')) ?>" class="btn btn--outline btn--sm" style="margin-top:8px;display:inline-flex;">إرسال بريد</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-card__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <h4>الموقع</h4>
                        <p><?= h(getSetting('address')) ?></p>
                    </div>
                </div>

                <!-- Working Hours -->
                <div style="background:var(--dark-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;">
                    <h4 style="color:var(--white);margin-bottom:16px;font-size:1rem;">⏰ ساعات العمل</h4>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <?php foreach ([['السبت - الخميس', '9:00 صباحاً - 11:00 مساءً'],['الجمعة','2:00 مساءً - 10:00 مساءً'],['الواتساب','متاح 24/7']] as [$day,$time]): ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:.9rem;">
                            <span style="color:var(--text-muted);"><?= $day ?></span>
                            <span style="color:var(--primary);font-weight:600;"><?= $time ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact__form" data-animate="fade-right">
                <h3 style="font-size:1.3rem;font-weight:700;color:var(--white);margin-bottom:28px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2" style="vertical-align:middle;margin-left:8px;"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                    أرسل لنا رسالة
                </h3>
                <form id="contactForm" action="api/contact.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                    <div class="form__row">
                        <div class="form__group">
                            <label>الاسم الكامل <span style="color:#e74c3c;">*</span></label>
                            <input type="text" name="name" placeholder="أحمد محمد" required>
                        </div>
                        <div class="form__group">
                            <label>رقم الهاتف <span style="color:#e74c3c;">*</span></label>
                            <input type="tel" name="phone" placeholder="+966 5x xxx xxxx" required>
                        </div>
                    </div>
                    <div class="form__group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" placeholder="example@email.com">
                    </div>
                    <div class="form__group">
                        <label>موضوع الرسالة</label>
                        <select name="subject">
                            <option value="استفسار عام">استفسار عام</option>
                            <option value="استفسار عن سيارة">استفسار عن سيارة</option>
                            <option value="طلب عرض سعر">طلب عرض سعر</option>
                            <option value="الشحن والتوصيل">الشحن والتوصيل</option>
                            <option value="شكوى">شكوى</option>
                            <option value="أخرى">أخرى</option>
                        </select>
                    </div>
                    <div class="form__group">
                        <label>رسالتك <span style="color:#e74c3c;">*</span></label>
                        <textarea name="message" rows="5" placeholder="اكتب تفاصيل استفسارك هنا..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--full btn--lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
