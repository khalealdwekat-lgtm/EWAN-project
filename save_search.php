<?php
session_start();
include 'db.php'; // تضمين ملف الاتصال بقاعدة البيانات

if (isset($_POST['keyword']) && !empty(trim($_POST['keyword']))) {
    $keyword = trim($_POST['keyword']);
    
    // تأمين الكلمة قبل إدخالها للاستعلام
    $safe_keyword = mysqli_real_escape_string($conn, $keyword);
    
    // 📊 إدخال حقيقي بداخل جدول search_log الخاص بقاعدتك
    $log_sql = "INSERT INTO search_log (search_query, search_date) VALUES ('$safe_keyword', NOW())";
    mysqli_query($conn, $log_sql);

    // تحويل الزبون لصفحة المعرض وتمرير الكلمة عبر الرابط
    header("Location: gallery.php?search=" . urlencode($keyword));
    exit();
} else {
    // إذا ضغط على زر العدسة والحقل فارغ
    header("Location: index.php");
    exit();
}
?>