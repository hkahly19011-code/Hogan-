<?php require_once __DIR__.'/db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | <?= STORE_NAME ?></title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/<?= $page ?>.css">
</head>
<body class="page-<?= $page ?>" id="top">
<header class="site-header">
  <a class="logo" href="index.php">🧳 <?= STORE_NAME ?></a>
  <button class="menu-toggle" id="menuToggle" aria-label="القائمة">☰</button>
  <nav class="navbar" id="navbar">
    <a href="index.php" class="<?= $page=='index'?'active':'' ?>">الرئيسية</a>
    <div class="dropdown">
      <a href="products.php" class="<?= $page=='products'?'active':'' ?>">المنتجات ▾</a>
      <div class="dropdown-menu">
        <?php foreach($CATEGORIES as $k=>$v): ?>
          <a href="products.php?cat=<?= $k ?>"><?= $v ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <a href="about.php" class="<?= $page=='about'?'active':'' ?>">من نحن</a>
    <a href="contact.php" class="<?= $page=='contact'?'active':'' ?>">تواصل معنا</a>
  </nav>
</header>
<main>
