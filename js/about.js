// فتح وإغلاق الأسئلة الشائعة.
document.querySelectorAll('.faq-q').forEach((button) => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        if (!answer) return;

        const isOpen = button.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            button.setAttribute('aria-expanded', 'false');
            button.parentElement.classList.remove('open');
            window.setTimeout(() => {
                answer.hidden = true;
            }, 250);
        } else {
            answer.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            button.parentElement.classList.add('open');
        }
    });
});

// تمييز صف دليل اختيار الشنطة عند النقر أو باستخدام لوحة المفاتيح.
const guideRows = document.querySelectorAll('#guideTable tbody tr');
guideRows.forEach((row) => {
    const selectRow = () => {
        document.querySelectorAll('#guideTable tbody tr.picked').forEach((selected) => {
            selected.classList.remove('picked');
        });
        row.classList.add('picked');
    };

    row.addEventListener('click', selectRow);
    row.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            selectRow();
        }
    });
});
