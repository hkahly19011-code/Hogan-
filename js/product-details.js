// تحديث كمية المنتج والإجمالي المعروض قبل إرسال الطلب إلى PHP.
const quantityDisplay = document.getElementById('qty');
const quantityInput = document.getElementById('quantityInput');
const productPriceElement = document.getElementById('price');

if (quantityDisplay && quantityInput && productPriceElement) {
    const unitPrice = Number(productPriceElement.dataset.price) || 0;
    const totalDisplay = document.getElementById('total');
    const plusButton = document.getElementById('plus');
    const minusButton = document.getElementById('minus');
    const orderForm = document.getElementById('orderForm');
    const mainImage = document.getElementById('mainImg');
    let quantity = 1;

    const numberFormat = new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 });

    function updateQuantity() {
        quantityDisplay.textContent = String(quantity);
        quantityInput.value = String(quantity);
        if (totalDisplay) totalDisplay.textContent = numberFormat.format(unitPrice * quantity);
        if (minusButton) minusButton.disabled = quantity <= 1;
        if (plusButton) plusButton.disabled = quantity >= 99;
    }

    if (plusButton) {
        plusButton.addEventListener('click', () => {
            if (quantity < 99) quantity += 1;
            updateQuantity();
        });
    }

    if (minusButton) {
        minusButton.addEventListener('click', () => {
            if (quantity > 1) quantity -= 1;
            updateQuantity();
        });
    }

    if (mainImage) {
        mainImage.addEventListener('click', () => mainImage.classList.toggle('zoomed'));
        mainImage.setAttribute('tabindex', '0');
        mainImage.setAttribute('role', 'button');
        mainImage.setAttribute('aria-label', 'تكبير أو تصغير صورة المنتج');
        mainImage.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                mainImage.classList.toggle('zoomed');
            }
        });
    }

    if (orderForm) {
        orderForm.addEventListener('submit', () => {
            const submitButton = orderForm.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'جارٍ تسجيل الطلب...';
            }
        });
    }

    updateQuantity();
}
