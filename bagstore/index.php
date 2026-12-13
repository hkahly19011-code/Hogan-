<?php $page='index'; $title='الرئيسية';
include 'includes/header.php';
$latest = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4")->fetchAll(); ?>
<section class="hero">
  <div class="hero-text fade-in">
    <p id="todayDate" class="today"></p>
    <h1>كل شنطة تحتاجها لرحلتك في مكان واحد</h1>
    <p>شنط سفر، ترولي، ظهر، كروس، صدر وبطن بأسعار مناسبة وجودة مضمونة.</p>
    <a class="btn" href="products.php">تصفح المنتجات</a>
  </div>
  <img class="hero-img" src="images/hero.png" alt="شنط سفر">
</section>
<div class="anchor-bar">
  <a href="#features">المميزات</a>
  <a href="#latest">أحدث المنتجات</a>
  <a href="#categories">الأقسام</a>
  <a href="#contact-us">تواصل معنا</a>
</div>
<div class="container">
  <section id="features">
    <h2>لماذا تشتري منا؟</h2>
    <div class="grid3">
      <div class="box fade-in"><span>🚚</span><h3>شحن سريع</h3><p>توصيل لجميع المحافظات.</p></div>
      <div class="box fade-in"><span>🛡️</span><h3>جودة مضمونة</h3><p>خامات قوية تتحمل السفر.</p></div>
      <div class="box fade-in"><span>💬</span><h3>اطلب بواتساب</h3><p>اطلب مباشرة بضغطة واحدة.</p></div>
    </div>
    <div class="counters">
      <div><b class="count" data-to="12">0</b><small>منتج</small></div>
      <div><b class="count" data-to="6">0</b><small>أقسام</small></div>
      <div><b class="count" data-to="500">0</b><small>عميل سعيد</small></div>
    </div>
  </section>
  <section id="latest">
    <h2>أحدث المنتجات</h2>
    <div class="grid4">
      <?php foreach($latest as $p): ?>
      <a class="mini-card fade-in" href="product-details.php?id=<?= $p['id'] ?>">
        <img src="images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
        <h3><?= e($p['name']) ?></h3><p><?= number_format($p['price']) ?> ج.م</p>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <section id="categories">
    <h2>الأقسام</h2>
    <div class="cats">
      <?php foreach($CATEGORIES as $k=>$v): ?><a href="products.php?cat=<?= $k ?>"><?= $v ?></a><?php endforeach; ?>
    </div>
  </section>
  <section id="contact-us" class="cta">
    <h2>عندك استفسار؟</h2>
    <a class="btn" href="contact.php">راسلنا الآن</a>
  </section>
</div>
<button id="toTop" title="للأعلى">⬆</button>
<?php include 'includes/footer.php'; ?>
