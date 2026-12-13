<?php
declare(strict_types=1);

/*
 * إعدادات الاستضافة.
 * اكتب بيانات قاعدة البيانات التي تظهر في لوحة الاستضافة، وليس بيانات XAMPP
 * إلا عند التشغيل المحلي على جهازك.
 */
$dbPassFromEnvironment = getenv('DB_PASS');

return [
    'db_host' =>  'sql106.infinityfree.com',
    'db_name' =>  'if0_43687610_Hoganstore',
    'db_user' =>  'if0_43687610',
    'db_pass' => 'fdTyiFPoLpHO2rQ',

    // رقم واتساب دولي بأرقام فقط، مثال شكلي: 2010XXXXXXXX
    // اتركه فارغًا إلى أن تضع رقم المتجر الحقيقي.
    'whatsapp_number' => getenv('WA_NUMBER') ?: '',

    'store_name' => 'حقيبتي',
];
