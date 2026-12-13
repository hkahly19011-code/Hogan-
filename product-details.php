<?php
$page = 'product-details';
require_once __DIR__ . '/includes/db.php';

$productId = (int) ($_GET['id'] ?? 0);
$productStatement = $pdo->prepare('SELECT id, name, category, price, description, image FROM products WHERE id = ? LIMIT 1');
$productStatement->execute([$productId]);
$product = $productStatement->fetch();
$title = $product ? (string) $product['name'] : 'منتج غير موجود';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

    if (!csrf_is_valid()) {
        $_SESSION['bagstore_order_flash'] = [
            'product_id' => $productId,
            'type' => 'err',
            'message' => 'انتهت صلاحية النموذج. حدّث الصفحة وحاول مرة أخرى.',
        ];
        redirect_to('product-details.php?id=' . $productId);
    }

    if ($quantity === false || $quantity < 1 || $quantity > 99) {
        $_SESSION['bagstore_order_flash'] = [
            'product_id' => $productId,
            'type' => 'err',
            'message' => 'الكمية يجب أن تكون من 1 إلى 99.',
        ];
        redirect_to('product-details.php?id=' . $productId);
    }

    // السعر لا يؤخذ من المتصفح؛ نستخدم السعر الذي قرأناه من قاعدة البيانات.
    $unitPrice = (float) $product['price'];
    $totalPrice = round($unitPrice * $quantity, 2);

    try {
        $insertOrder = $pdo->prepare(
            'INSERT INTO order_requests (product_id, product_name, quantity, unit_price, total_price)
             VALUES (?, ?, ?, ?, ?)'
        );
        $insertOrder->execute([
            (int) $product['id'],
            (string) $product['name'],
            $quantity,
            $unitPrice,
            $totalPrice,
        ]);

        $orderId = (int) $pdo->lastInsertId();
        $whatsAppUrl = '';
        if ($WA_NUMBER !== '') {
            $whatsAppMessage = "مرحبًا، سجلت طلبًا مبدئيًا رقم #{$orderId}.\n" .
                'المنتج: ' . $product['name'] . "\n" .
                'الكمية: ' . $quantity . "\n" .
                'سعر الوحدة: ' . number_format($unitPrice, 2) . " ج.م\n" .
                'الإجمالي: ' . number_format($totalPrice, 2) . ' ج.م';
            $whatsAppUrl = 'https://wa.me/' . $WA_NUMBER . '?text=' . rawurlencode($whatsAppMessage);
        }

        $_SESSION['bagstore_order_flash'] = [
            'product_id' => $productId,
            'type' => 'success',
            'message' => 'تم تسجيل الطلب المبدئي بنجاح. رقم الطلب: #' . $orderId . '، والإجمالي ' . number_format($totalPrice, 2) . ' ج.م.',
            'whatsapp_url' => $whatsAppUrl,
        ];
    } catch (PDOException $exception) {
        error_log('BagStore order insert failed: ' . $exception->getMessage());
        $_SESSION['bagstore_order_flash'] = [
            'product_id' => $productId,
            'type' => 'err',
            'message' => 'تعذر تسجيل الطلب حاليًا. حاول مرة أخرى لاحقًا.',
        ];
    }

    redirect_to('product-details.php?id=' . $productId);
}

$orderFlash = null;
if (isset($_SESSION['bagstore_order_flash']) && is_array($_SESSION['bagstore_order_flash'])) {
    if ((int) ($_SESSION['bagstore_order_flash']['product_id'] ?? 0) === $productId) {
        $orderFlash = $_SESSION['bagstore_order_flash'];
        unset($_SESSION['bagstore_order_flash']);
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <?php if (!$product): ?>
        <h1>المنتج غير موجود</h1>
        <p>قد يكون المنتج حُذف أو أن الرابط غير صحيح.</p>
        <a class="btn" href="products.php">رجوع للمنتجات</a>
    <?php else: ?>
        <div class="details fade-in">
            <div class="gallery">
                <img id="mainImg" src="images/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <div class="detail-info">
                <span class="tag"><?= e($CATEGORIES[$product['category']] ?? 'منتج') ?></span>
                <h1><?= e($product['name']) ?></h1>
                <p><?= e($product['description']) ?></p>
                <p class="price" id="price" data-price="<?= e($product['price']) ?>">
                    <?= number_format((float) $product['price'], 2) ?> ج.م
                </p>

                <?php if ($orderFlash): ?>
                    <div class="alert <?= e($orderFlash['type'] ?? 'success') ?>" role="status">
                        <?= e($orderFlash['message'] ?? '') ?>
                    </div>
                    <?php if (!empty($orderFlash['whatsapp_url'])): ?>
                        <p><a class="btn btn-wa" href="<?= e($orderFlash['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer">متابعة الطلب عبر واتساب</a></p>
                    <?php else: ?>
                        <p class="section-note">تم حفظ الطلب في قاعدة البيانات. يمكن إعداد رقم واتساب المتجر لاحقًا من includes/config.php.</p>
                    <?php endif; ?>
                <?php endif; ?>

                <form method="post" action="product-details.php?id=<?= (int) $product['id'] ?>" id="orderForm">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="quantity" id="quantityInput" value="1">
                    <div class="qty">
                        <button id="minus" type="button" aria-label="تقليل الكمية">−</button>
                        <span id="qty" aria-live="polite">1</span>
                        <button id="plus" type="button" aria-label="زيادة الكمية">+</button>
                        <b>الإجمالي: <span id="total"><?= number_format((float) $product['price'], 2) ?></span> ج.م</b>
                    </div>
                    <button class="btn btn-order" type="submit">تسجيل الطلب المبدئي</button>
                </form>

                <p class="section-note">تسجيل الطلب المبدئي لا يعني الدفع الإلكتروني أو تأكيد توافر المخزون؛ سيتواصل المتجر لتأكيد التفاصيل.</p>
                <a class="btn back" href="products.php">رجوع للمنتجات</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
