// القائمة الرئيسية المشتركة بين صفحات الموقع.
const menuButton = document.getElementById('menuToggle');
const navbar = document.getElementById('navbar');

if (menuButton && navbar) {
    menuButton.addEventListener('click', () => {
        const isOpen = navbar.classList.toggle('open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'إغلاق القائمة' : 'فتح القائمة');
    });

    navbar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            navbar.classList.remove('open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'فتح القائمة');
        });
    });

    document.addEventListener('click', (event) => {
        if (!navbar.contains(event.target) && !menuButton.contains(event.target)) {
            navbar.classList.remove('open');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'فتح القائمة');
        }
    });
}

// التنقل بين أقسام الصفحة الرئيسية بسلاسة.
document.querySelectorAll('.anchor-bar a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const targetId = link.getAttribute('href');
        const target = document.querySelector(targetId);

        if (target) {
            event.preventDefault();

            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
            });

            history.replaceState(null, '', targetId);
        }
    });
});
