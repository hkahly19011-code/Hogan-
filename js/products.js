// البحث والفلترة والترتيب تتم على المنتجات التي جلبها PHP من قاعدة البيانات.
const productGrid = document.getElementById('grid');
const filterContainer = document.getElementById('filters');
const searchInput = document.getElementById('search');
const sortSelect = document.getElementById('sort');
const emptyMessage = document.getElementById('empty');

if (productGrid && filterContainer && searchInput && sortSelect && emptyMessage) {
    const productCards = Array.from(productGrid.querySelectorAll('.card'));
    let selectedCategory = filterContainer.dataset.initial || 'all';

    const normalize = (value) =>
        String(value || '')
            .trim()
            .toLocaleLowerCase('ar-EG');

    function renderProducts() {
        const query = normalize(searchInput.value);
        let visibleCount = 0;

        productCards.forEach((card) => {
            const categoryMatches =
                selectedCategory === 'all' || card.dataset.cat === selectedCategory;
            const nameMatches = normalize(card.dataset.name).includes(query);
            const isVisible = categoryMatches && nameMatches;
            card.hidden = !isVisible;
            if (isVisible) visibleCount += 1;
        });

        emptyMessage.hidden = visibleCount !== 0;
        filterContainer.querySelectorAll('button[data-cat]').forEach((button) => {
            const active = button.dataset.cat === selectedCategory;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }

    function sortProducts() {
        const sorted = [...productCards];
        if (sortSelect.value === 'low') {
            sorted.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
        } else if (sortSelect.value === 'high') {
            sorted.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
        } else {
            sorted.sort((a, b) => Number(a.dataset.index) - Number(b.dataset.index));
        }

        sorted.forEach((card) => productGrid.appendChild(card));
        renderProducts();
    }

    filterContainer.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-cat]');
        if (!button || !filterContainer.contains(button)) return;
        selectedCategory = button.dataset.cat;
        renderProducts();
    });

    searchInput.addEventListener('input', renderProducts);
    sortSelect.addEventListener('change', sortProducts);
    renderProducts();
}
