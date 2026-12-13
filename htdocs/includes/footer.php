</main>
<footer class="site-footer">
    <p>© <?= date('Y') ?> <?= e($STORE_NAME) ?> - جميع الحقوق محفوظة</p>
    <p>
        <a href="index.php">العودة للرئيسية</a>
        <?php if ($WA_NUMBER !== ''): ?>
            | <a href="https://wa.me/<?= e($WA_NUMBER) ?>" target="_blank" rel="noopener noreferrer">واتساب</a>
        <?php else: ?>
            | <a href="contact.php">تواصل معنا</a>
        <?php endif; ?>
    </p>
</footer>
<script src="js/main.js" defer></script>
<script src="js/<?= e($page) ?>.js" defer></script>
</body>
</html>
