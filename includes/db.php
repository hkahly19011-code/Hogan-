<?php
// ====== غيّروا القيم دي بعد الرفع على الاستضافة ======
$DB_HOST = 'localhost';
$DB_NAME = 'bagstore';
$DB_USER = 'root';
$DB_PASS = '';
define('STORE_NAME', 'حقيبتي');
define('WA_NUMBER', '201000000000'); // رقم واتساب بالصيغة الدولية بدون +

$CATEGORIES = [
  'travel'=>'شنط سفر','trolley'=>'ترولي','backpack'=>'شنط ظهر',
  'crossbody'=>'كروس','chest'=>'شنط صدر','waist'=>'شنط بطن'
];
try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (PDOException $e) { die('تعذر الاتصال بقاعدة البيانات'); }
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
