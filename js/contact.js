// تحقق مبدئي في المتصفح؛ PHP يعيد التحقق قبل حفظ الرسالة.
const contactForm = document.getElementById('contactForm');

if (contactForm) {
    const fields = [
        { id: 'name', errorId: 'nameErr' },
        { id: 'phone', errorId: 'phoneErr' },
        { id: 'message', errorId: 'msgErr' },
    ];

    function showError(fieldId, errorId, message) {
        const field = document.getElementById(fieldId);
        const error = document.getElementById(errorId);
        if (!field || !error) return false;
        field.classList.toggle('invalid', message !== '');
        error.textContent = message;
        return message === '';
    }

    function validateContactForm() {
        const name = document.getElementById('name').value.trim();
        const phone = document
            .getElementById('phone')
            .value.trim()
            .replace(/[\s().-]+/g, '');
        const message = document.getElementById('message').value.trim();
        const validName = name.length >= 3 && name.length <= 100;
        const validPhone = /^\+?[0-9]{8,15}$/.test(phone);
        const validMessage = message.length >= 5 && message.length <= 2000;

        const a = showError(
            'name',
            'nameErr',
            validName ? '' : 'الاسم يجب أن يكون من 3 إلى 100 حرف.',
        );
        const b = showError('phone', 'phoneErr', validPhone ? '' : 'رقم الموبايل غير صحيح.');
        const c = showError(
            'message',
            'msgErr',
            validMessage ? '' : 'اكتب رسالة من 5 إلى 2000 حرف.',
        );
        return a && b && c;
    }

    contactForm.addEventListener('submit', (event) => {
        if (!validateContactForm()) event.preventDefault();
    });

    fields.forEach(({ id }) => {
        const field = document.getElementById(id);
        if (field)
            field.addEventListener('input', () => {
                contactForm.querySelector('.alert')?.remove();
            });
    });
}
