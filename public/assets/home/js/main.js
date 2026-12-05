document.addEventListener('DOMContentLoaded', () => {
    // Loader
    const loader = document.getElementById('loader');
    if (loader) {
        setTimeout(() => {
            loader.classList.add('hide');
            setTimeout(() => { loader.style.display = 'none'; }, 650);
        }, 700);
    }

    // Newsletter subscription form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const input = form.querySelector('input[type="email"]');

            if (!input.value.trim()) return;

            const originalHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="ph ph-spinner ph-spin"></i>';
            submitBtn.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: input.value.trim()
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    showToast('success', data.message || 'Subscribed successfully!');
                    input.value = '';
                } else {
                    showToast('error', data.message || 'Subscription failed. Please try again.');
                }
            } catch (err) {
                showToast('error', 'Something went wrong. Please try again.');
            } finally {
                submitBtn.innerHTML = originalHtml;
                submitBtn.disabled = false;
            }
        });
    }

    // Scroll progress bar
    let progress = document.querySelector('.scroll-progress');
    if (!progress) {
        progress = document.createElement('div');
        progress.className = 'scroll-progress';
        document.body.prepend(progress);
    }

    // Custom cursor
    const cursor = document.getElementById('custom-cursor');
    if (cursor && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        cursor.classList.add('visible');
        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
        });
        const hoverTargets = 'a, button, .btn, .filter-btn, .skill-tag, .project-media, .gallery-img, .hover-trigger';
        document.querySelectorAll(hoverTargets).forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
        });
    }

    // Navbar: scroll direction hide/show + scrolled state
    const navbar = document.getElementById('navbar');
    let lastY = window.scrollY;
    let ticking = false;

    const updateNav = () => {
        const y = window.scrollY;
        if (!navbar) return;

        if (y > 40) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');

        const menuOpen = navbar.classList.contains('menu-open');
        if (!menuOpen) {
            if (y > lastY && y > 120) {
                navbar.classList.add('nav-hidden');
            } else {
                navbar.classList.remove('nav-hidden');
            }
        }

        // progress
        const doc = document.documentElement;
        const max = doc.scrollHeight - window.innerHeight;
        const pct = max > 0 ? (y / max) * 100 : 0;
        if (progress) progress.style.width = pct + '%';

        lastY = y;
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(updateNav);
            ticking = true;
        }
    }, { passive: true });
    updateNav();

    // Mobile nav
    const toggle = document.getElementById('navToggle');
    const mobile = document.getElementById('navMobile');
    if (toggle && mobile && navbar) {
        toggle.addEventListener('click', () => {
            const open = mobile.classList.toggle('open');
            toggle.classList.toggle('open', open);
            navbar.classList.toggle('menu-open', open);
            if (open) navbar.classList.remove('nav-hidden');
            document.body.style.overflow = open ? 'hidden' : '';
        });
        mobile.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => {
                toggle.classList.remove('open');
                mobile.classList.remove('open');
                navbar.classList.remove('menu-open');
                document.body.style.overflow = '';
            });
        });
    }
});

// Toast notification system
function showToast(type, message) {
    const container = getOrCreateToastContainer();
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-content">
            <i class="ph ${type === 'success' ? 'ph-fill ph-check-circle' : 'ph-fill ph-warning-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="toast-close" aria-label="Dismiss"><i class="ph ph-x"></i></button>
    `;
    container.appendChild(toast);

    // Trigger animation
    requestAnimationFrame(() => toast.classList.add('show'));

    // Auto dismiss
    const dismissTimeout = setTimeout(() => dismissToast(toast), 5000);

    // Manual dismiss
    toast.querySelector('.toast-close').addEventListener('click', () => {
        clearTimeout(dismissTimeout);
        dismissToast(toast);
    });
}

function getOrCreateToastContainer() {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = 'position:fixed;bottom:2rem;right:2rem;z-index:10000;display:flex;flex-direction:column;gap:0.75rem;';
        document.body.appendChild(container);
    }
    return container;
}

function dismissToast(toast) {
    toast.classList.remove('show');
    toast.addEventListener('transitionend', () => toast.remove(), { once: true });
}