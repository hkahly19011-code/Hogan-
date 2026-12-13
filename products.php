<?php
$page = 'products';
$title = 'المنتجات';
require_once __DIR__ . '/includes/db.php';

$products = $pdo->query('SELECT id, name, category, price, image FROM products ORDER BY id ASC')->fetchAll();
$requestedCategory = (string) ($_GET['cat'] ?? 'all');
$cat = ($requestedCategory === 'all' || isset($CATEGORIES[$requestedCategory])) ? $requestedCategory : 'all';

include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>منتجاتنا</h1>
    <div class="toolbar">
        <label class="visually-hidden" for="search">ابحث عن منتج</label>
        <input type="search" id="search" placeholder="ابحث عن منتج..." autocomplete="off">
        <label class="visually-hidden" for="sort">ترتيب المنتجات</label>
        <select id="sort">
            <option value="default">الترتيب الافتراضي</option>
            <option value="low">السعر: الأقل أولًا</option>
            <option value="high">السعر: الأعلى أولًا</option>
        </select>
    </div>

    <div class="filters" id="filters" data-initial="<?= e($cat) ?>" aria-label="تصفية حسب القسم">
        <button type="button" data-cat="all" class="active">الكل</button>
        <?php foreach ($CATEGORIES as $key => $label): ?>
            <button type="button" data-cat="<?= e($key) ?>"><?= e($label) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="grid" id="grid">
        <?php foreach ($products as $index => $product): ?>
            <article class="card fade-in"
                data-index="<?= (int) $index ?>"
                data-cat="<?= e($product['category']) ?>"
                data-name="<?= e($product['name']) ?>"
                data-price="<?= e($product['price']) ?>">
                <img src="images/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                <div class="info">
                    <h3><?= e($product['name']) ?></h3>
                    <p class="price"><?= number_format((float) $product['price'], 2) ?> ج.م</p>
                    <a class="btn" href="product-details.php?id=<?= (int) $product['id'] ?>">التفاصيل</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p id="empty" class="empty" role="status"<?= $products ? ' hidden' : '' ?>>لا توجد منتجات مطابقة.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
