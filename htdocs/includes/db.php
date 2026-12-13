<?php
declare(strict_types=1);

// توحيد توقيت الخادم مع مصر.
date_default_timezone_set('Africa/Cairo');

// إعداد جلسة آمنة لاستخدام رسائل النجاح ورمز حماية النماذج.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$config = require __DIR__ . '/config.php';

$DB_HOST = trim((string) ($config['db_host'] ?? ''));
$DB_NAME = trim((string) ($config['db_name'] ?? ''));
$DB_USER = (string) ($config['db_user'] ?? '');
$DB_PASS = (string) ($config['db_pass'] ?? '');

$STORE_NAME = (string) ($config['store_name'] ?? 'حقيبتي');
$WA_NUMBER = preg_replace('/\D+/', '', (string) ($config['whatsapp_number'] ?? ''));

$CATEGORIES = [
    'travel' => 'شنط سفر',
    'trolley' => 'ترولي',
    'backpack' => 'شنط ظهر',
    'crossbody' => 'كروس',
    'chest' => 'شنط صدر',
    'waist' => 'شنط بطن',
];

if ($DB_HOST === '' || $DB_NAME === '' || $DB_USER === '' || strpos($DB_HOST, 'CHANGE_') === 0 || strpos($DB_NAME, 'CHANGE_') === 0 || strpos($DB_USER, 'CHANGE_') === 0 || strpos($DB_PASS, 'CHANGE_') === 0) {
    http_response_code(503);
    exit('الموقع يحتاج إلى إعداد بيانات قاعدة البيانات في includes/config.php.');
}

if (!extension_loaded('pdo_mysql')) {
    http_response_code(503);
    exit('الاستضافة لا تحتوي على PDO MySQL. فعّل إضافة pdo_mysql من إعدادات PHP.');
}

try {
    $dsn = 'mysql:host=' . $DB_HOST . ';dbname=' . $DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log('BagStore database connection failed: ' . $exception->getMessage());
    http_response_code(503);
    exit('تعذر الاتصال بقاعدة البيانات. راجع إعدادات الاستضافة ثم سجل أخطاء PHP.');
}

/** تحويل النص إلى صيغة آمنة للعرض داخل HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** إنشاء رمز حماية للنماذج. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['csrf_token'];
}

/** التحقق من رمز حماية النموذج. */
function csrf_is_valid(): bool
{
    $sentToken = (string) ($_POST['csrf_token'] ?? '');
    $savedToken = (string) ($_SESSION['csrf_token'] ?? '');
    return $sentToken !== '' && $savedToken !== '' && hash_equals($savedToken, $sentToken);
}

/** قياس عدد الحروف مع دعم العربية حتى عند عدم تفعيل mbstring. */
function text_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? strlen($value) : $count;
}

/** حفظ رسالة مؤقتة تظهر بعد إعادة توجيه المستخدم. */
function set_flash(array $flash): void
{
    $_SESSION['bagstore_flash'] = $flash;
}

/** قراءة الرسالة المؤقتة ثم حذفها. */
function take_flash(): ?array
{
    if (empty($_SESSION['bagstore_flash']) || !is_array($_SESSION['bagstore_flash'])) {
        return null;
    }
    $flash = $_SESSION['bagstore_flash'];
    unset($_SESSION['bagstore_flash']);
    return $flash;
}

/** تحويل المستخدم إلى صفحة داخل الموقع ثم إيقاف التنفيذ. */
function redirect_to(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}