<?php $page='about'; $title='من نحن';
include 'includes/header.php'; ?>
<div class="container">
  <h1>من نحن</h1>
  <div class="story fade-in">
    <img src="images/hero.png" alt="فريق المتجر">
    <p><?= STORE_NAME ?> متجر متخصص في الشنط بكل أنواعها: شنط السفر والترولي وشنط الظهر والكروس وشنط الصدر والبطن. هدفنا نوفر منتجات عملية بجودة عالية وسعر مناسب، مع خدمة طلب سهلة عن طريق واتساب.</p>
  </div>

  <h2>دليل اختيار الشنطة</h2>
  <div class="table-wrap">
  <table id="guideTable">
    <thead><tr><th>النوع</th><th>الاستخدام الأفضل</th><th>السعة التقريبية</th><th>السعر يبدأ من</th></tr></thead>
    <tbody>
      <tr><td>شنط سفر</td><td>رحلات طويلة</td><td>50 - 80 لتر</td><td>620 ج.م</td></tr>
      <tr><td>ترولي</td><td>الطيران والسفر</td><td>35 - 100 لتر</td><td>1450 ج.م</td></tr>
      <tr><td>شنط ظهر</td><td>مدرسة وعمل</td><td>15 - 30 لتر</td><td>480 ج.م</td></tr>
      <tr><td>كروس</td><td>الاستخدام اليومي</td><td>2 - 5 لتر</td><td>290 ج.م</td></tr>
      <tr><td>شنط صدر</td><td>رياضة ومشي</td><td>1 - 3 لتر</td><td>210 ج.م</td></tr>
      <tr><td>شنط بطن</td><td>سفر وأمان للمقتنيات</td><td>1 - 2 لتر</td><td>180 ج.م</td></tr>
    </tbody>
  </table>
  </div>

  <h2>فريق العمل</h2>
  <div class="table-wrap">
  <table>
    <thead><tr><th>الاسم</th><th>Front-End</th><th>JavaScript</th><th>PHP / DB</th><th>Testing</th></tr></thead>
    <tbody>
      <tr><td>الطالب 1</td><td>الرئيسية</td><td>index.js</td><td>الاتصال بالقاعدة</td><td>اختبار الرئيسية</td></tr>
      <tr><td>الطالب 2</td><td>المنتجات</td><td>products.js</td><td>جلب المنتجات</td><td>اختبار الفلترة</td></tr>
      <tr><td>الطالب 3</td><td>التفاصيل</td><td>product-details.js</td><td>Prepared Statements</td><td>اختبار واتساب</td></tr>
      <tr><td>الطالب 4</td><td>التواصل</td><td>contact.js</td><td>حفظ الرسائل</td><td>اختبار الفورم</td></tr>
    </tbody>
  </table>
  </div>

  <h2>أسئلة شائعة</h2>
  <div class="faq">
    <div class="faq-item"><button class="faq-q">كيف أطلب؟</button><div class="faq-a">اختر المنتج واضغط زر واتساب وستصلنا رسالة جاهزة بالطلب.</div></div>
    <div class="faq-item"><button class="faq-q">هل يوجد شحن؟</button><div class="faq-a">نعم، نشحن لجميع المحافظات.</div></div>
    <div class="faq-item"><button class="faq-q">هل يمكن الاستبدال؟</button><div class="faq-a">نعم خلال 14 يومًا بشرط عدم الاستخدام.</div></div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
