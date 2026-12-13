
<?php
$page = 'index';
$title = 'الرئيسية';
require_once __DIR__ . '/includes/db.php';

$latest = $pdo->query('SELECT id, name, price, image FROM products ORDER BY id DESC LIMIT 4')->fetchAll();

$stats = $pdo->query(
    'SELECT
        (SELECT COUNT(*) FROM products) AS products_count'
)->fetch();

$productCount = (int) ($stats['products_count'] ?? 0);
$categoryCount = count($CATEGORIES);

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-text fade-in">
        <p id="todayDate" class="today" aria-live="polite"></p>
        <h1>كل شنطة تحتاجها لرحلتك في مكان واحد</h1>
        <p>شنط سفر، ترولي، ظهر، كروس، صدر وبطن بأسعار مناسبة وجودة مضمونة.</p>
        <a class="btn" href="products.php">تصفح المنتجات</a>
    </div>

    <img class="hero-img" src="images/hero.png" alt="شنطة سفر من متجر حقيبتي">
</section>

<nav class="anchor-bar" aria-label="روابط أقسام الصفحة الرئيسية">
    <a href="#features">المميزات</a>
    <a href="#latest">أحدث المنتجات</a>
    <a href="#categories">الأقسام</a>
    <a href="#contact-us">تواصل معنا</a>
</nav>

<div class="container">

    <section id="features">
        <h2>لماذا تشتري منا؟</h2>

        <div class="grid3">
            <div class="box fade-in">
                <span>🚚</span>
                <h3>شحن سريع</h3>
                <p>