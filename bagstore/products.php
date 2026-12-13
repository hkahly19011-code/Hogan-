<?php $page='products'; $title='المنتجات';
include 'includes/header.php';
$products = $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll();
$cat = $_GET['cat'] ?? 'all'; ?>
<div class="container">
  <h1>منتجاتنا</h1>
  <div class="toolbar">
    <input type="text" id="search" placeholder="ابحث عن منتج...">
    <select id="sort">
      <option value="default">الترتيب الافتراضي</option>
      <option value="low">السعر: الأقل أولًا</option>
      <option value="high">السعر: الأعلى أولًا</option>
    </select>
  </div>
  <div class="filters" id="filters" data-initial="<?= e($cat) ?>">
    <button data-cat="all" class="active">الكل</button>
    <?php foreach($CATEGORIES as $k=>$v): ?><button data-cat="<?= $k ?>"><?= $v ?></button><?php endforeach; ?>
  </div>
  <div class="grid" id="grid">
    <?php foreach($products as $p): ?>
    <article class="card fade-in" data-cat="<?= e($p['category']) ?>" data-name="<?= e($p['name']) ?>" data-price="<?= $p['price'] ?>">
      <img src="images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
      <div class="info">
        <h3><?= e($p['name']) ?></h3>
        <p class="price"><?= number_format($p['price']) ?> ج.م</p>
        <a class="btn" href="product-details.php?id=<?= $p['id'] ?>">التفاصيل</a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <p id="empty" class="empty">لا توجد منتجات مطابقة.</p>
</div>
<?php include 'includes/footer.php'; ?>
