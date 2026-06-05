<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// ⚠️ تضمين ملفات مكتبة PHPMailer (تأكد من صحة المسارات عندك)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'mail/Exception.php';
require 'mail/PHPMailer.php';
require 'mail/SMTP.php';

$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1️⃣ المرحلة الأولى: فحص البريد وتوليد الـ OTP وإرساله حقيقياً
    if (isset($_POST['action_step']) && $_POST['action_step'] == 'check_email') {
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // توليد كود التحقق
            $otp_code = rand(100000, 999999);
            
            // حفظ البيانات بالسشن
            $_SESSION['reset_email'] = $user['email'];
            $_SESSION['reset_otp'] = $otp_code;
            $_SESSION['otp_expiry'] = time() + 600; // 10 دقائق صلاحية
            
            // 🔥 بَدء عملية إرسال الإيميل الحقيقي باستخدام PHPMailer
            $mail = new PHPMailer(true);
            
            try {
                // إعدادات السيرفر (SMTP)
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';             // سيرفر الجيميل للإرسال
                $mail->SMTPAuth   = true;
                $mail->Username   = 'khalealdwekat@gmail.com';       // 🔴 اكتب إيميلك الجيميل هان
                $mail->Password   = 'yyhfnbasnkdlkvoh';          // 🔴 كلمة مرور التطبيقات من جوجل (App Password)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;                          // المنفذ الخاص بـ TLS
                
                // إعدادات الرسالة
                $mail->setFrom('your_gmail@gmail.com', 'معرض إيوان'); // من مين الرسالة
                $mail->addAddress($user['email']);                     // لمين رايحة (إيميل الزبون)
                $mail->isHTML(true);                                   // تفعيل صيغة HTML
                $mail->CharSet = 'UTF-8';                              // لدعم اللغة العربية
                
                // محتوى الإيميل الفخم للزبون
                $mail->Subject = 'كود التحقق لإعادة تعيين كلمة المرور - معرض إيوان';
                $mail->Body    = "
                    <div style='direction: rtl; text-align: right; font-family: Cairo, sans-serif; padding: 20px; border: 1px solid #bfa15f; border-radius: 10px;'>
                        <h2 style='color: #bfa15f;'>معرض إيوان للأثاث</h2>
                        <p>مرحباً بك،</p>
                        <p>لقد تلقينا طلباً لإعادة تعيين كلمة المرور لحسابك. رمز التحقق الخاص بك هو:</p>
                        <div style='background-color: #f4f1ea; padding: 15px; text-align: center; font-size: 1.8rem; font-weight: bold; color: #1e293b; letter-spacing: 5px; border-radius: 8px; margin: 20px 0;'>
                            $otp_code
                        </div>
                        <p style='color: #707f94; font-size: 0.85rem;'>هذا الرمز صالح لمدة 10 دقائق فقط. إذا لم تكن أنت من طلب هذا الرمز، يرجى تجاهل هذا الإيميل.</p>
                    </div>
                ";
                
                $mail->send(); // إرسال الإيميل!
                
                // إذا نجح الإرسال ننقله للخطوة الثانية
                $_SESSION['reset_step'] = 2;
                $success_msg = "تم إرسال رمز التحقق بنجاح إلى بريدك الإلكتروني الشخصي، يرجى فحص الوارد (أو الـ Spam).";
                
            } catch (Exception $e) {
                $error_msg = "فشل إرسال الإيميل. خطأ السيرفر: {$mail->ErrorInfo}";
            }
            
        } else {
            $error_msg = "هذا البريد الإلكتروني غير مسجل لدينا!";
        }
    }
    
    // 2️⃣ المرحلة الثانية: فحص الـ OTP المدخل (يبقى كما هو)
    if (isset($_POST['action_step']) && $_POST['action_step'] == 'verify_otp') {
        $user_otp = trim($_POST['otp_digit']);
        
        if (time() > $_SESSION['otp_expiry']) {
            $error_msg = "انتهت صلاحية الكود! اطلب كود جديد.";
            $_SESSION['reset_step'] = 1;
        } elseif ($user_otp == $_SESSION['reset_otp']) {
            $_SESSION['otp_verified'] = true;
            $_SESSION['reset_step'] = 3;
            $success_msg = "تم التحقق بنجاح! اكتب كلمة المرور الجديدة.";
        } else {
            $error_msg = "رمز التحقق غير صحيح!";
        }
    }
    
    // 3️⃣ المرحلة الثالثة: حفظ الباسورد الجديد (يبقى كما هو)
    if (isset($_POST['action_step']) && $_POST['action_step'] == 'reset_password') {
        if (isset($_SESSION['reset_email']) && isset($_SESSION['otp_verified'])) {
            $email = $_SESSION['reset_email'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($new_password !== $confirm_password) {
                $error_msg = "كلمتا المرور غير متطابقتين!";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT); // أو md5 حسب داتابيز مشروعك
                $update_query = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
                if (mysqli_query($conn, $update_query)) {
                    $success_msg = "تم تحديث كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول.";
                    session_destroy(); // تنظيف كامل
                }
            }
        }
    }
}

$current_step = isset($_SESSION['reset_step']) ? $_SESSION['reset_step'] : 1;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق الحقيقي من الحساب | إيوان</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* [ملاحظة: نفس الستايل الأنيق الفاتح والـ !important السابق بدون أي تغيير] */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        body.forgot-page { font-family: 'Cairo', sans-serif !important; margin: 0 !important; padding: 0 !important; min-height: 100vh !important; display: flex !important; flex-direction: column !important; justify-content: center !important; align-items: center !important; background: linear-gradient(-45deg, #f8f9fa, #f4f1ea, #fcfbfa, #f1eae0) !important; background-size: 400% 400% !important; animation: lightGradientBG 12s ease infinite !important; }
        @keyframes lightGradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .forgot-container { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(10px) !important; border: 1px solid rgba(197, 160, 89, 0.3) !important; padding: 40px !important; border-radius: 20px !important; width: 100% !important; max-width: 440px !important; box-shadow: 0 10px 30px rgba(163, 127, 61, 0.12) !important; text-align: center !important; box-sizing: border-box; }
        .logo-code { font-size: 3rem !important; color: #bfa15f !important; margin-bottom: 10px !important; }
        .forgot-container h2 { color: #1e293b !important; margin: 10px 0 !important; font-weight: 600 !important; font-size: 1.5rem !important; }
        .forgot-instructions { color: #64748b !important; font-size: 0.9rem !important; line-height: 1.6 !important; margin-bottom: 25px !important; }
        .alert { padding: 12px !important; border-radius: 10px !important; font-size: 0.9rem !important; margin-bottom: 20px !important; font-weight: 600 !important; text-align: right !important; line-height: 1.5; }
        .alert-danger { background-color: #fef2f2 !important; color: #b91c1c !important; border: 1px solid #fca5a5 !important; }
        .alert-success { background-color: #f0fdf4 !important; color: #15803d !important; border: 1px solid #86efac !important; }
        .input-group { position: relative !important; margin-bottom: 20px !important; display: flex !important; align-items: center !important; background: #ffffff !important; border: 1px solid #b8c1cc !important; border-radius: 12px !important; }
        .input-group input { background: transparent !important; border: none !important; outline: none !important; padding: 14px 10px !important; color: #1e293b !important; width: 100% !important; font-size: 0.95rem !important; }
        .input-group input::placeholder { color: #707f94 !important; }
        .icon-wrapper { padding: 0 15px !important; color: #707f94 !important; font-size: 1.1rem !important; }
        .input-group:focus-within { border-color: #bfa15f !important; box-shadow: 0 0 10px rgba(191, 161, 95, 0.3) !important; }
        .toggle-password { position: absolute !important; left: 15px !important; color: #707f94 !important; cursor: pointer !important; padding: 10px !important; z-index: 999 !important; }
        .forgot-btn { background: linear-gradient(135deg, #bfa15f, #a37f3d) !important; color: #ffffff !important; border: none !important; border-radius: 12px !important; padding: 14px !important; width: 100% !important; font-size: 1.05rem !important; font-weight: 600 !important; cursor: pointer; font-family: 'Cairo', sans-serif !important; box-shadow: 0 4px 12px rgba(191, 161, 95, 0.2) !important; transition: 0.3s ease !important; }
        .forgot-btn:hover { transform: translateY(-2px) !important; box-shadow: 0 6px 20px rgba(191, 161, 95, 0.4) !important; background: linear-gradient(135deg, #d4b46f, #bfa15f) !important; }
        .forgot-footer { margin-top: 25px !important; border-top: 1px solid #e2e8f0 !important; padding-top: 20px !important; font-size: 0.9rem !important; color: #64748b !important; }
        .forgot-footer a { color: #bfa15f !important; text-decoration: none !important; font-weight: 600 !important; }
    </style>
</head>
<body class="forgot-page">

    <div class="forgot-container" style="margin: 40px 0;">
        <?php if(!empty($error_msg)): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
        <?php endif; ?>
        <?php if(!empty($success_msg)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
        <?php endif; ?>

        <?php if ($current_step == 1): ?>
            <div class="logo-code"><i class="fa-solid fa-envelope-circle-check"></i></div>
            <h2>تأكيد الحساب عبر الإيميل</h2>
            <p class="forgot-instructions">أدخل بريدك الإلكتروني، وسيقوم النظام بإرسال كود تحقق حقيقي إلى بريدك الشخصي فوراً.</p>
            <form action="forgot_password.php" method="POST">
                <input type="hidden" name="action_step" value="check_email">
                <div class="input-group">
                    <div class="icon-wrapper"><i class="fa-regular fa-envelope"></i></div>
                    <input type="email" name="email" placeholder="بريدك الإلكتروني الحقيقي" required>
                </div>
                <button type="submit" class="forgot-btn">إرسال كود التحقق لإيميلي</button>
            </form>
        <?php endif; ?>

        <?php if ($current_step == 2): ?>
            <div class="logo-code" style="color: #10b981 !important;"><i class="fa-solid fa-paper-plane"></i></div>
            <h2>أدخل الرمز المستلم</h2>
            <p class="forgot-instructions">يرجى فحص بريدك الإلكتروني (على الهاتف أو الكمبيوتر) وإدخال الرمز المستلم المكون من 6 أرقام:</p>
            <form action="forgot_password.php" method="POST">
                <input type="hidden" name="action_step" value="verify_otp">
                <div class="input-group" style="letter-spacing: 4px;">
                    <div class="icon-wrapper"><i class="fa-solid fa-key"></i></div>
                    <input type="text" name="otp_digit" placeholder="------" maxlength="6" style="text-align: center; font-weight: bold; font-size: 1.3rem;" required autocomplete="off">
                </div>
                <button type="submit" class="forgot-btn">تأكيد الرمز وتغيير الباسورد</button>
            </form>
        <?php endif; ?>

        <?php if ($current_step == 3): ?>
            <div class="logo-code"><i class="fa-solid fa-lock-open"></i></div>
            <h2>تعيين كلمة المرور</h2>
            <form action="forgot_password.php" method="POST">
                <input type="hidden" name="action_step" value="reset_password">
                <div class="input-group">
                    <div class="icon-wrapper"><i class="fa-solid fa-lock"></i></div>
                    <input type="password" name="new_password" id="newPass" placeholder="كلمة المرور الجديدة" required>
                    <i class="fa-regular fa-eye toggle-password" id="toggleNewPass"></i>
                </div>
                <div class="input-group">
                    <div class="icon-wrapper"><i class="fa-solid fa-lock"></i></div>
                    <input type="password" name="confirm_password" id="confirmPass" placeholder="تأكيد كلمة المرور" required>
                    <i class="fa-regular fa-eye toggle-password" id="toggleConfirmPass"></i>
                </div>
                <button type="submit" class="forgot-btn">تحديث الحساب الآن</button>
            </form>
        <?php endif; ?>

        <div class="forgot-footer">
            <p><a href="login.php">العودة لتسجيل الدخول</a></p>
        </div>
    </div>

    <script>
        window.addEventListener("load", function() {
            function setupEye(eyeId, inputId) {
                const eye = document.getElementById(eyeId);
                const input = document.getElementById(inputId);
                if(eye && input) { eye.onclick = function(e) { e.preventDefault(); e.stopPropagation(); if(input.type === 'password') { input.type = 'text'; eye.className = 'fa-regular fa-eye-slash toggle-password'; } else { input.type = 'password'; eye.className = 'fa-regular fa-eye toggle-password'; } }; }
            }
            setupEye('toggleNewPass', 'newPass');
            setupEye('toggleConfirmPass', 'confirmPass');
        });
    </script>
</body>
</html>