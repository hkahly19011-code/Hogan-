// عرض التاريخ الحالي حسب إعدادات لغة المتصفح.
const todayDate = document.getElementById('todayDate');
if (todayDate) {
    const currentDate = new Date();
    todayDate.textContent =
        '📅 ' +
        currentDate.toLocaleDateString('ar-EG', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
}

// تحريك العدادات اعتمادًا على القيم الحقيقية القادمة من PHP وقاعدة البيانات.
const counterElements = document.querySelectorAll('.count');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

counterElements.forEach((element) => {
    const target = Math.max(0, Number(element.dataset.to) || 0);
    if (reduceMotion || target === 0) {
        element.textContent = String(target);
        return;
    }

    let current = 0;
    const step = Math.max(1, Math.ceil(target / 60));
    const timer = window.setInterval(() => {
        current = Math.min(target, current + step);
        element.textContent = String(current);
        if (current >= target) window.clearInterval(timer);
    }, 25);
});

// زر الرجوع إلى أعلى الصفحة.
const topButton = document.getElementById('toTop');
if (topButton) {
    const updateTopButton = () => {
        topButton.hidden = window.scrollY <= 400;
    };

    window.addEventListener('scroll', updateTopButton, { passive: true });
    updateTopButton();
    topButton.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
}
