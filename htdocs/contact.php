<?php
$page = 'contact';
$title = 'تواصل معنا';
require_once __DIR__ . '/includes/db.php';

$message = '';
$isSuccess = false;
$formData = ['name' => '', 'phone' => '', 'message' => ''];
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name'] = trim((string) ($_POST['name'] ?? ''));
    $formData['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $formData['message'] = trim((string) ($_POST['message'] ?? ''));

    $normalizedPhone = preg_replace('/[\s().-]+/', '', $formData['phone']);
    $nameLength = text_length($formData['name']);
    $messageLength = text_length($formData['message']);

    if (!csrf_is_valid()) {
        $message = 'انتهت صلاحية النموذج. حدّث الصفحة وحاول مرة أخرى.';
    } elseif ($nameLength < 3 || $nameLength > 100) {
        $message = 'الاسم يجب أن يكون من 3 إلى 100 حرف.';
    } elseif (!preg_match('/^\+?[0-9]{8,15}$/D', (string) $normalizedPhone)) {
        $message = 'من فضلك أدخل رقم هاتف صحيحًا من 8 إلى 15 رقمًا.';
    } elseif ($messageLength < 5 || $messageLength > 2000) {
        $message = 'الرسالة يجب أن تكون من 5 إلى 2000 حرف.';
    } else {
        try {
            $statement = $pdo->prepare('INSERT INTO inquiries (name, phone, message) VALUES (?, ?, ?)');
            $statement->execute([$formData['name'], $normalizedPhone, $formData['message']]);

            set_flash([
                'type' => 'success',
                'message' => 'تم إرسال رسالتك بنجاح، سنرد عليك قريبًا ✅',
            ]);

            redirect_to('contact.php');
        } catch (PDOException $exception) {
            error_log('BagStore contact insert failed: ' . $exception->getMessage());
            $message = 'تعذر حفظ الرسالة حاليًا. حاول مرة أخرى لاحقًا.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $flash = take_flash();
}

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1>تواصل معنا</h1>

    <div class="contact-wrap">

        <form method="post" action="contact.php" id="contactForm" class="fade-in" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <?php if ($flash): ?>
                <div class="alert <?= e($flash['type'] ?? 'success') ?>" role="status">
                    <?= e($flash['message'] ?? '') ?>
                </div>
            <?php elseif ($message !== ''): ?>
                <div class="alert err" role="alert">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <label for="name">الاسم</label>
            <input type="text" name="name" id="name" maxlength="100" minlength="3" autocomplete="name" required value="<?= e($formData['name']) ?>">
            <small class="error" id="nameErr"></small>

            <label for="phone">رقم الموبايل</label>
            <input type="tel" name="phone" id="phone" maxlength="20" autocomplete="tel" required value="<?= e($formData['phone']) ?>">
            <small class="error" id="phoneErr"></small>

            <label for="message">الرسالة</label>
            <textarea name="message" id="message" rows="5" minlength="5" maxlength="2000" required><?= e($formData['message']) ?></textarea>
            <small class="error" id="msgErr"></small>

            <button class="btn" type="submit">إرسال</button>
        </form>

        <div class="side fade-in">
            <h3>طرق التواصل</h3>

            <p>
                📞 واتساب:
                <a href="https://wa.me/201014780180"
                   target="_blank"
                   rel="noopener noreferrer">
                    تواصل عبر واتساب
                </a>
            </p>

            <p>📍 الإسكندرية، مصر</p>
            <p>🕘 يوميًا من 11 ص إلى 1 م</p>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>