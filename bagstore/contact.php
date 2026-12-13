<?php $page='contact'; $title='تواصل معنا';
include 'includes/header.php';
$msg=''; $ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??''); $text=trim($_POST['message']??'');
  if ($name===''||!preg_match('/^[0-9+]{8,15}$/',$phone)||strlen($text)<5) {
    $msg='من فضلك أدخل بيانات صحيحة.';
  } else {
    $st=$pdo->prepare("INSERT INTO inquiries (name,phone,message) VALUES (?,?,?)");
    $st->execute([$name,$phone,$text]);
    $ok=true; $msg='تم إرسال رسالتك بنجاح، سنرد عليك قريبًا ✅';
  }
} ?>
<div class="container">
  <h1>تواصل معنا</h1>
  <div class="contact-wrap">
    <form method="post" id="contactForm" class="fade-in" novalidate>
      <?php if($msg): ?><div class="alert <?= $ok?'ok':'err' ?>"><?= e($msg) ?></div><?php endif; ?>
      <label>الاسم</label><input type="text" name="name" id="name">
      <small class="error" id="nameErr"></small>
      <label>رقم الموبايل</label><input type="text" name="phone" id="phone">
      <small class="error" id="phoneErr"></small>
      <label>الرسالة</label><textarea name="message" id="message" rows="5"></textarea>
      <small class="error" id="msgErr"></small>
      <button class="btn" type="submit">إرسال</button>
    </form>
    <div class="side fade-in">
      <h3>طرق التواصل</h3>
      <p>📞 واتساب: <a href="https://wa.me/<?= "01014780180" ?>" target="_blank"><?= "01014780180" ?></a></p>
      <p>📍 الإسكندرية، مصر</p>
      <p>🕘 يوميًا من 10 ص إلى 10 م</p>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
