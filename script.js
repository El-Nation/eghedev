document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll Reveal Observer
    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('active'));
    }

    // 2. Sticky Header Scroll State
    const header = document.getElementById('siteHeader');
    const syncHeaderState = () => {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 24);
    };
    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });

    // 3. Mobile Hamburger Menu Control
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');

    const closeMobileMenu = () => {
        if (!hamburger || !mobileMenu) return;
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
        mobileMenu.classList.remove('active');
        mobileMenu.setAttribute('aria-hidden', 'true');
    };

    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('active');
            hamburger.classList.toggle('is-open', isOpen);
            hamburger.setAttribute('aria-expanded', String(isOpen));
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMobileMenu();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) closeMobileMenu();
        });
    }

    // 4. Smooth Anchor Scrolling
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href^="#"]');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href || href === '#') return;

        const target = document.querySelector(href);
        if (!target) return;

        e.preventDefault();
        closeMobileMenu();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // 5. Contact Form AJAX Submission
    const form = document.getElementById('contact-form');
    const feedback = document.getElementById('formFeedback');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            const originalHTML = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<span>Sending Request...</span>';
            if (feedback) {
                feedback.textContent = '';
                feedback.className = 'form-feedback';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (data.status === 'success') {
                    btn.innerHTML = '<span>Request Sent</span>';
                    if (feedback) {
                        feedback.textContent = data.message || 'Thank you — I will respond shortly.';
                        feedback.classList.add('is-success');
                    }
                    form.reset();
                } else {
                    btn.innerHTML = '<span>Please Try Again</span>';
                    if (feedback) {
                        feedback.textContent = data.message || 'Submission failed. Please check your details.';
                        feedback.classList.add('is-error');
                    }
                }
            } catch {
                btn.innerHTML = '<span>Connection Error</span>';
                if (feedback) {
                    feedback.textContent = 'Unable to send right now. Please email eghedestiny10@gmail.com directly.';
                    feedback.classList.add('is-error');
                }
            } finally {
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.disabled = false;
                }, 3200);
            }
        });
    }
});
