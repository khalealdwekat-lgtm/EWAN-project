<?php
// تأكد من فتح الوسم أعلاه في أول سطر بالملف

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// تعريف المتغيرات بناءً على الجلسة
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';
$curr = isset($_SESSION['currency']) ? $_SESSION['currency'] : 'ILS';
$dir  = ($lang == 'en') ? 'ltr' : 'rtl';

// مصفوفة الترجمة لموقع EWAN
if ($lang == 'en') {
    $content = [
        'home' => 'Home',
        'gallery' => 'Gallery',
        'about' => 'Custom Order',
        'designer' => 'Smart Designer'
    ];
} else {
    $content = [
        'home' => 'الرئيسية',
        'gallery' => 'المعرض',
        'about' => 'طلب خاص',
        'designer' => 'المصمم الذكي'
    ];
}

// باقي كود الاتصال بقاعدة البيانات أو الإعدادات الخاصة بك يستمر هنا...