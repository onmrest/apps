/* ========================================
   كارز اوكشن - Admin JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', () => {
    // Auto-hide alerts after 4s
    document.querySelectorAll('.admin-alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // Sidebar overlay on mobile
    document.addEventListener('click', (e) => {
        const sidebar = document.getElementById('adminSidebar');
        const toggle  = document.getElementById('sidebarToggle');
        if (sidebar && sidebar.classList.contains('open') &&
            !sidebar.contains(e.target) && e.target !== toggle) {
            sidebar.classList.remove('open');
        }
    });

    // Confirm delete actions
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // Newsletter AJAX submission
    const newsletterForms = document.querySelectorAll('#newsletterForm');
    newsletterForms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const input = form.querySelector('input[type="email"]');
            if (!input.value) return;

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                });
                const data = await resp.json();

                if (data.success) {
                    input.value = '';
                    input.placeholder = '✅ ' + data.message;
                    setTimeout(() => { input.placeholder = 'بريدك الإلكتروني'; }, 3000);
                }
            } catch {
                // fallback: let form submit normally
                form.submit();
            }
        });
    });

    // Contact form AJAX (main site)
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button[type="submit"]');
            const original = btn.innerHTML;

            btn.innerHTML = '<span>جاري الإرسال...</span>';
            btn.disabled = true;

            try {
                const resp = await fetch(contactForm.action, {
                    method: 'POST',
                    body: new FormData(contactForm),
                    redirect: 'follow',
                });

                // Success - form submitted
                btn.innerHTML = '<span>✅ تم الإرسال بنجاح!</span>';
                btn.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
                contactForm.reset();

                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.style.background = '';
                    btn.disabled = false;
                }, 3000);
            } catch {
                btn.innerHTML = original;
                btn.disabled = false;
                contactForm.submit(); // fallback
            }
        });
    }
});
