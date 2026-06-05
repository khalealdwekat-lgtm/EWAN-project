<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // الاتصال بقاعدة البيانات ewan_db

// التحقق: إذا لم يكن هناك مستخدم مسجل أو كانت السلة فارغة، نرجعه للسلة
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    // 1. استقبال البيانات القادمة من فورم السلة وتنظيفها لأمان قاعدة البيانات
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
    $address = isset($_POST['customer_address']) ? mysqli_real_escape_string($conn, trim($_POST['customer_address'])) : '';
    $payment_method = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, trim($_POST['payment_method'])) : 'الدفع عند الاستلام';

    // 2. الدوران حول عناصر السلة المخزنة في الـ SESSION وتخزينها عنصر عنصر بشكل حقيقي
    foreach ($_SESSION['cart'] as $key => $item) {
        
        if ($item['type'] == 'custom') {
            // أ) إذا كان المنتج قادم من الكاستميزر (مخصص بدقة)
            $cd = $item['custom_data'];
            
            $model_name  = mysqli_real_escape_string($conn, $cd['model_name']);
            $color_name  = mysqli_real_escape_string($conn, $cd['color_name']);
            $wood_type   = mysqli_real_escape_string($conn, $cd['wood_type']);
            $fabric_type = mysqli_real_escape_string($conn, $cd['fabric_type']);
            $seats_count = (int)$cd['seats_count'];
            $total_price = (float)$item['price'] * (int)$item['quantity'];
            
            // تجميع معلومات القياسات والهاتف داخل الـ notes حتى لا تضيع
            $measurements = mysqli_real_escape_string($conn, $cd['custom_measurements']);
            $notes = "جوال: " . $phone . " | العنوان: " . $address . " | القياسات المطلوبة: " . $measurements;

            // الإدخال المباشر في جدول sofa_orders متوافق مع الأعمدة الحقيقية 100%
            $query = "INSERT INTO `sofa_orders` (user_id, model_name, color_name, wood_type, fabric_type, seats_count, total_price, notes, payment_method) 
                      VALUES ('$user_id', '$model_name', '$color_name', '$wood_type', '$fabric_type', '$seats_count', '$total_price', '$notes', '$payment_method')";
            
            mysqli_query($conn, $query);

        } else {
            // ب) إذا كان المنتج جاهزاً من المعرض (Standard)
            $model_name  = mysqli_real_escape_string($conn, $item['name']);
            $total_price = (float)$item['price'] * (int)$item['quantity'];
            $quantity    = (int)$item['quantity'];
            $notes       = "منتج جاهز من المعرض | جوال: " . $phone . " | العنوان: " . $address;

            // إدخال المنتج الجاهز في نفس الجدول لتوحيد الطلبات أمام الدكتور
            $query = "INSERT INTO `sofa_orders` (user_id, model_name, color_name, wood_type, fabric_type, seats_count, total_price, notes, payment_method) 
                      VALUES ('$user_id', '$model_name', 'جاهز', 'جاهز', 'جاهز', '$quantity', '$total_price', '$notes', '$payment_method')";
            
            mysqli_query($conn, $query);
        }
    }

    // 3. تفريغ سلة المشتريات من الجلسة (SESSION) بعد ترحيل البيانات بنجاح للداتا بيس
    $_SESSION['cart'] = [];

    // 4. عرض رسالة النجاح الفخمة المتناسقة مع هوية معرض إيوان للأثاث
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تم حفظ طلبك بنجاح | معرض إيوان</title>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { background: #f4f4f4; margin: 0; padding: 0; font-family: "Cairo", sans-serif; direction: rtl; }
            .success-wrapper { text-align: center; padding: 60px 20px; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .success-card { background: #fff; max-width: 550px; width: 100%; margin: 0 auto; padding: 40px 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #cfa15a; }
            .success-card h1 { color: #cfa15a; margin-bottom: 10px; font-size: 2rem; }
            .success-card p { font-size: 1.1rem; color: #555; }
            .details-box { background: #fdfaf4; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px dashed #cfa15a; text-align: right; }
            .details-box p { margin: 8px 0; font-size: 1rem; color: #333; }
            .btn-home { display: inline-block; padding: 12px 35px; background: #cfa15a; color: #fff; text-decoration: none; border-radius: 30px; font-weight: bold; transition: 0.3s; margin-top: 15px; }
            .btn-home:hover { background: #b08442; }
        </style>
    </head>
    <body>

    <div class="success-wrapper">
        <div class="success-card">
            <h1><i class="fa-solid fa-circle-check"></i> تم حفظ طلبك بنجاح!</h1>
            <p>تفاصيل التصاميم والقياسات الخاصة بطلبك تم تسجيلها في قاعدة البيانات بأمان.</p>
            
            <div class="details-box">
                <p><b>📱 جوال التواصل:</b> <?php echo htmlspecialchars($phone); ?></p>
                <p><b>📍 عنوان التوصيل:</b> <?php echo htmlspecialchars($address); ?></p>
                <p><b>💵 طريقة السداد:</b> <?php echo htmlspecialchars($payment_method); ?></p>
            </div>

            <hr style="border:0; border-top:1px solid #eee; margin:25px 0;">
            <a href="index.php" class="btn-home">العودة للرئيسية <i class="fa-solid fa-house"></i></a>
        </div>
    </div>

    </body>
    </html>
    <?php
    exit();

} else {
    header("Location: cart.php");
    exit();
}
?><?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // الاتصال بقاعدة البيانات ewan_db

// التحقق: إذا لم يكن هناك مستخدم مسجل أو كانت السلة فارغة، نرجعه للسلة
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];

    // 1. استقبال البيانات القادمة من فورم السلة وتنظيفها لأمان قاعدة البيانات
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
    $address = isset($_POST['customer_address']) ? mysqli_real_escape_string($conn, trim($_POST['customer_address'])) : '';
    $payment_method = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, trim($_POST['payment_method'])) : 'الدفع عند الاستلام';

    // 2. الدوران حول عناصر السلة المخزنة في الـ SESSION وتخزينها عنصر عنصر بشكل حقيقي
    foreach ($_SESSION['cart'] as $key => $item) {
        
        if ($item['type'] == 'custom') {
            // أ) إذا كان المنتج قادم من الكاستميزر (مخصص بدقة)
            $cd = $item['custom_data'];
            
            $model_name  = mysqli_real_escape_string($conn, $cd['model_name']);
            $color_name  = mysqli_real_escape_string($conn, $cd['color_name']);
            $wood_type   = mysqli_real_escape_string($conn, $cd['wood_type']);
            $fabric_type = mysqli_real_escape_string($conn, $cd['fabric_type']);
            $seats_count = (int)$cd['seats_count'];
            $total_price = (float)$item['price'] * (int)$item['quantity'];
            
            // تجميع معلومات القياسات والهاتف داخل الـ notes حتى لا تضيع
            $measurements = mysqli_real_escape_string($conn, $cd['custom_measurements']);
            $notes = "جوال: " . $phone . " | العنوان: " . $address . " | القياسات المطلوبة: " . $measurements;

            // الإدخال المباشر في جدول sofa_orders متوافق مع الأعمدة الحقيقية 100%
            $query = "INSERT INTO `sofa_orders` (user_id, model_name, color_name, wood_type, fabric_type, seats_count, total_price, notes, payment_method) 
                      VALUES ('$user_id', '$model_name', '$color_name', '$wood_type', '$fabric_type', '$seats_count', '$total_price', '$notes', '$payment_method')";
            
            mysqli_query($conn, $query);

        } else {
            // ب) إذا كان المنتج جاهزاً من المعرض (Standard)
            $model_name  = mysqli_real_escape_string($conn, $item['name']);
            $total_price = (float)$item['price'] * (int)$item['quantity'];
            $quantity    = (int)$item['quantity'];
            $notes       = "منتج جاهز من المعرض | جوال: " . $phone . " | العنوان: " . $address;

            // إدخال المنتج الجاهز في نفس الجدول لتوحيد الطلبات أمام الدكتور
            $query = "INSERT INTO `sofa_orders` (user_id, model_name, color_name, wood_type, fabric_type, seats_count, total_price, notes, payment_method) 
                      VALUES ('$user_id', '$model_name', 'جاهز', 'جاهز', 'جاهز', '$quantity', '$total_price', '$notes', '$payment_method')";
            
            mysqli_query($conn, $query);
        }
    }

    // 3. تفريغ سلة المشتريات من الجلسة (SESSION) بعد ترحيل البيانات بنجاح للداتا بيس
    $_SESSION['cart'] = [];

    // 4. عرض رسالة النجاح الفخمة المتناسقة مع هوية معرض إيوان للأثاث
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تم حفظ طلبك بنجاح | معرض إيوان</title>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { background: #f4f4f4; margin: 0; padding: 0; font-family: "Cairo", sans-serif; direction: rtl; }
            .success-wrapper { text-align: center; padding: 60px 20px; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            .success-card { background: #fff; max-width: 550px; width: 100%; margin: 0 auto; padding: 40px 20px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #cfa15a; }
            .success-card h1 { color: #cfa15a; margin-bottom: 10px; font-size: 2rem; }
            .success-card p { font-size: 1.1rem; color: #555; }
            .details-box { background: #fdfaf4; padding: 15px; border-radius: 8px; margin: 20px 0; border: 1px dashed #cfa15a; text-align: right; }
            .details-box p { margin: 8px 0; font-size: 1rem; color: #333; }
            .btn-home { display: inline-block; padding: 12px 35px; background: #cfa15a; color: #fff; text-decoration: none; border-radius: 30px; font-weight: bold; transition: 0.3s; margin-top: 15px; }
            .btn-home:hover { background: #b08442; }
        </style>
    </head>
    <body>

    <div class="success-wrapper">
        <div class="success-card">
            <h1><i class="fa-solid fa-circle-check"></i> تم حفظ طلبك بنجاح!</h1>
            <p>تفاصيل التصاميم والقياسات الخاصة بطلبك تم تسجيلها في قاعدة البيانات بأمان.</p>
            
            <div class="details-box">
                <p><b>📱 جوال للتواصل:</b> <?php echo htmlspecialchars($phone); ?></p>
                <p><b>📍 عنوان بالتفصيل:</b> <?php echo htmlspecialchars($address); ?></p>
                <p><b>💵طريقة الدفع:</b> <?php echo htmlspecialchars($payment_method); ?></p>
            </div>

            <hr style="border:0; border-top:1px solid #eee; margin:25px 0;">
            <a href="index.php" class="btn-home">العودة للرئيسية <i class="fa-solid fa-house"></i></a>
        </div>
    </div>

    </body>
    </html>
    <?php
    exit();

} else {
    header("Location: cart.php");
    exit();
}
?>vv