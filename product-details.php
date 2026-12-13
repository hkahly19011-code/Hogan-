<?php $page='product-details';
require_once 'includes/db.php';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([(int)($_GET['id'] ?? 0)]);
$p = $stmt->fetch();
$title = $p ? $p['name'] : 'منتج غير موجود';
include 'includes/header.php'; ?>
<div class="container">
<?php if(!$p): ?>
  <h1>المنتج غير موجود</h1><a class="btn" href="products.php">رجوع للمنتجات</a>
<?php else: ?>
  <div class="details fade-in">
    <div class="gallery"><img id="mainImg" src="images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>"></div>
    <div class="detail-info">
      <span class="tag"><?= e($CATEGORIES[$p['category']] ?? '') ?></span>
      <h1><?= e($p['name']) ?></h1>
      <p><?= e($p['description']) ?></p>
      <p class="price" id="price" data-price="<?= $p['price'] ?>"><?= number_format($p['price']) ?> ج.م</p>
      <div class="qty">
        <button id="minus">−</button><span id="qty">1</span><button id="plus">+</button>
        <b>الإجمالي: <span id="total"><?= number_format($p['price']) ?></span> ج.م</b>
      </div>
      <a id="waBtn" class="btn btn-wa" target="_blank"
         data-wa="<?= WA_NUMBER ?>" data-name="<?= e($p['name']) ?>">اطلب عبر واتساب 💬</a>
      <a class="btn back" href="products.php">رجوع للمنتجات</a>
    </div>
  </div>
<?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
