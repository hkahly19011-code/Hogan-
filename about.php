<?php
$page = 'about';
$title = 'من نحن';
require_once __DIR__ . '/includes/db.php';

$minimumRows = $pdo->query('SELECT category, MIN(price) AS minimum_price FROM products GROUP BY category')->fetchAll();
$minimumPrices = [];
foreach ($minimumRows as $row) {
    $minimumPrices[$row['category']] = (float) $row['minimum_price'];
}

$categoryUses = [
    'travel' => 'الرحلات والسفر',
    'trolley' => 'السفر والتنقل في المطارات',
    'backpack' => 'الدراسة والعمل والاستخدام اليومي',
    'crossbody' => 'الخروج والاستخدام اليومي',
    'chest' => 'المشي والأنشطة الرياضية',
    'waist' => 'السفر وحمل الأغراض الصغيرة',
];

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1>من نحن</h1>

    <div class="story fade-in">
        <img src="images/hero.png" alt="منتجات متجر حقيبتي" loading="lazy">
        <p><?= e($STORE_NAME) ?> متجر متخصص في الشنط بكل أنواعها: شنط السفر والترولي وشنط الظهر والكروس وشنط الصدر والبطن. هدفنا عرض اختيارات متنوعة وتسهيل تصفح المنتجات والتواصل بشأنها.</p>
    </div>

    <h2>دليل اختيار الشنطة</h2>
    <p class="section-note">الأسعار التالية تُحسب تلقائيًا من المنتجات المسجلة في قاعدة البيانات.</p>

    <div class="table-wrap">
        <table id="guideTable">
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>الاستخدام المقترح</th>
                    <th>السعر يبدأ من</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($CATEGORIES as $key => $label): ?>
                    <tr tabindex="0">
                        <td><?= e($label) ?></td>
                        <td><?= e($categoryUses[$key] ?? 'استخدامات متنوعة') ?></td>
                        <td>
                            <?php if (isset($minimumPrices[$key])): ?>
                                <?= number_format($minimumPrices[$key], 2) ?> ج.م
                            <?php else: ?>
                                لا توجد منتجات في هذا القسم
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2>أسئلة شائعة</h2>

    <div class="faq">
        <div class="faq-item">
            <button class="faq-q" type="button" aria-expanded="false">كيف أطلب؟</button>
            <div class="faq-a" hidden>افتح تفاصيل المنتج وحدد الكمية، ثم أرسل الطلب. بعد تسجيله ستظهر لك وسيلة متابعة الطلب عبر واتساب عند إعداد رقم المتجر.</div>
        </div>

        <div class="faq-item">
            <button class="faq-q" type="button" aria-expanded="false">هل يوجد شحن؟</button>
            <div class="faq-a" hidden>يمكنك التواصل مع المتجر للاستفسار عن التوصيل والتفاصيل المتاحة.</div>
        </div>

        <div class="faq-item">
            <button class="faq-q" type="button" aria-expanded="false">كيف أتواصل مع المتجر؟</button>
            <div class="faq-a" hidden>استخدم نموذج صفحة تواصل معنا لإرسال اسمك ورقم هاتفك ورسالتك.</div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>