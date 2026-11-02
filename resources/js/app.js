const menuButton = document.querySelector('[data-menu-button]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi');
    mobileMenu.hidden = isOpen;
});

const closeMobileMenu = () => {
    if (!menuButton || !mobileMenu || mobileMenu.hidden) return;

    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Buka menu navigasi');
    mobileMenu.hidden = true;
};

window.addEventListener('resize', () => {
    if (window.innerWidth > 1000) closeMobileMenu();
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMobileMenu();
        menuButton?.focus();
    }
});

const updateScrollUi = () => {
    document.querySelector('[data-header]')?.classList.toggle('scrolled', window.scrollY > 12);
    const progress = document.querySelector('[data-reading-progress]');
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.width = `${scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0}%`;
};
window.addEventListener('scroll', updateScrollUi, { passive: true });
updateScrollUi();

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach((element) => revealObserver.observe(element));

document.querySelectorAll('.accordion-item button').forEach((button) => {
    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        button.closest('.accordion-item').querySelector('.accordion-panel').hidden = expanded;
    });
});

document.querySelectorAll('[data-myth]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-myth]').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        document.querySelector('[data-myth-answer]').hidden = false;
    });
});

document.querySelectorAll('[data-symptom]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-symptom]').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        document.querySelector('[data-symptom-result]').textContent = button.dataset.detail;
    });
});

document.querySelectorAll('[data-checklist] input').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
        document.querySelector('[data-check-count]').textContent = document.querySelectorAll('[data-checklist] input:checked').length;
    });
});
