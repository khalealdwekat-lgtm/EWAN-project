<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1️⃣ تصفير مصفوفة الجلسة بالكامل (حذف بيانات المستخدم والسلة السابقة)
$_SESSION = array();

// 2️⃣ مسح الكوكيز الخاصة بالجلسة القديمة من المتصفح
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3️⃣ تدمير الجلسة القديمة
session_destroy();

// 4️⃣ الوجبة السحرية: بدء جلسة جديدة ونظيفة فوراً للزائر قبل توجيهه
// هاي الخطوة بتخلي المتصفح يمسك الجلسة الجديدة فوراً، فالتحديث بالـ AJAX أو السلة بلقط العداد مباشرة
session_start();
session_regenerate_id(true);

// 5️⃣ إعادة التوجيه إلى الصفحة الرئيسية
header("Location: index.php");
exit();
?>