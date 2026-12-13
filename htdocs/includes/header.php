<?php
require_once __DIR__ . '/db.php';

$allowedPages = ['index', 'products', 'product-details', 'about', 'contact'];
$page = isset($page) && in_array($page, $allowedPages, true) ? $page : 'index';
$title = isset($title) ? (string) $title : 'المتجر';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#12363a">
    <title><?= e($title) ?> | <?= e($STORE_NAME) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/<?= e($page) ?>.css">
</head>
<body class="page-<?= e($page) ?>" id="top">
<header class="site-header">
    <a class="logo" href="index.php" aria-label="العودة إلى الصفحة الرئيسية">🧳 <?= e($STORE_NAME) ?></a>
    <button class="menu-toggle" id="menuToggle" type="button" aria-label="فتح القائمة" aria-controls="navbar" aria-expanded="false">☰</button>
    <nav class="navbar" id="navbar" aria-label="القائمة الرئيسية">
        <a href="index.php" class="<?= $page === 'index' ? 'active' : '' ?>">الرئيسية</a>
        <div class="dropdown">
            <a href="products.php" class="<?= $page === 'products' || $page === 'product-details' ? 'active' : '' ?>">المنتجات ▾</a>
            <div class="dropdown-menu">
                <?php foreach ($CATEGORIES as $key => $label): ?>
                    <a href="products.php?cat=<?= e($key) ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <a href="about.php" class="<?= $page === 'about' ? 'active' : '' ?>">من نحن</a>
        <a href="contact.php" class="<?= $page === 'contact' ? 'active' : '' ?>">تواصل معنا</a>
    </nav>
</header>
<main id="main-content">
