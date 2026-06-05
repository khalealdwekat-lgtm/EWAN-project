<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | إيوان</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');

        body.register-page {
            font-family: 'Cairo', sans-serif !important;
            margin: 0 !important;
            padding: 0 !important;
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            /* ☀️ خلفية مفتحة مشرقة مع أنيميشن التدرج الحيوي */
            background: linear-gradient(-45deg, #f8f9fa, #f4f1ea, #fcfbfa, #f1eae0) !important;
            background-size: 400% 400% !important;
            animation: lightGradientBG 12s ease infinite !important;
            overflow-x: hidden !important;
        }

        @keyframes lightGradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* صندوق التسجيل الزجاجي الأبيض الفخم */
        .register-container {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(197, 160, 89, 0.3) !important;
            padding: 40px !important;
            border-radius: 20px !important;
            width: 100% !important;
            max-width: 450px !important;
            box-shadow: 0 10px 30px rgba(163, 127, 61, 0.12) !important;
            text-align: center !important;
            box-sizing: border-box !important;
            animation: fadeInCard 0.6s ease-out !important;
        }

        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* اللوجو والأيقونة العائمة */
        .logo-code {
            font-size: 2.8rem !important;
            color: #bfa15f !important;
            margin-bottom: 10px !important;
            animation: floatIcon 3s ease-in-out infinite !important;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .logo-text .top-text {
            font-size: 1.7rem !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            letter-spacing: 2px !important;
        }

        .register-container h2 {
            color: #1e293b !important;
            margin: 10px 0 25px 0 !important;
            font-weight: 600 !important;
            font-size: 1.5rem !important;
        }

        /* 🔒 سيستم إجبار وضوح الكتابة والمدخلات */
        .input-group {
            position: relative !important;
            margin-bottom: 18px !important;
            display: flex !important;
            align-items: center !important;
            background: #ffffff !important;
            border: 1px solid #b8c1cc !important;
            border-radius: 12px !important;
            transition: all 0.3s ease !important;
        }

        .input-group input {
            background: transparent !important;
            border: none !important;
            outline: none !important;
            padding: 14px 10px !important;
            color: #1e293b !important; /* لون الكتابة غامق وواضح */
            width: 100% !important;
            font-size: 0.95rem !important;
            font-family: 'Cairo', sans-serif !important;
        }

        .input-group input::placeholder {
            color: #707f94 !important; /* لون التلميح غامق وواضح */
            opacity: 1 !important;
        }

        .icon-wrapper {
            padding: 0 15px !important;
            color: #707f94 !important;
            font-size: 1.1rem !important;
        }

        .input-group:focus-within {
            border-color: #bfa15f !important;
            box-shadow: 0 0 10px rgba(191, 161, 95, 0.3) !important;
            transform: scale(1.01) !important;
        }

        /* 👁️ كبسة العين المصححة */
        .toggle-password {
            position: absolute !important;
            left: 15px !important;
            color: #707f94 !important;
            cursor: pointer !important;
            padding: 10px !important;
            font-size: 1.1rem !important;
            z-index: 999 !important;
        }

        .register-btn {
            background: linear-gradient(135deg, #bfa15f, #a37f3d) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 14px !important;
            width: 100% !important;
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            font-family: 'Cairo', sans-serif !important;
            box-shadow: 0 4px 12px rgba(191, 161, 95, 0.2) !important;
            margin-top: 5px !important;
            transition: 0.3s ease !important;
        }

        .register-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(191, 161, 95, 0.4) !important;
            background: linear-gradient(135deg, #d4b46f, #bfa15f) !important;
        }

        .login-footer {
            margin-top: 25px !important;
            border-top: 1px solid #e2e8f0 !important;
            padding-top: 20px !important;
            font-size: 0.9rem !important;
            color: #64748b !important;
        }

        .login-footer a {
            color: #bfa15f !important;
            text-decoration: none !important;
            font-weight: 600 !important;
        }

        .back-home {
            display: block !important;
            margin-top: 12px !important;
            color: #94a3b8 !important;
        }

        footer {
            background: #f8f9fa !important;
            border-top: 1px solid #e2e8f0 !important;
            width: 100% !important;
            margin-top: auto !important;
        }
    </style>
</head>
<body class="register-page">

    <div class="register-container" style="margin: 40px 0;">
        <div class="logo-code">
            <i class="fa-solid fa-couch"></i>
            <div class="logo-text">
                <span class="top-text">EWAN</span>
            </div>
        </div>

        <h2>إنشاء حساب جديد</h2>
        
        <form action="register_action.php" method="POST" id="registerForm">
            <div class="input-group">
                <div class="icon-wrapper">
                    <i class="fa-regular fa-user"></i>
                </div>
                <input type="text" name="fullname" placeholder="الاسم الكامل" required>
            </div>

            <div class="input-group">
                <div class="icon-wrapper">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>
            
            <div class="input-group">
                <div class="icon-wrapper">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <input type="tel" name="phone" placeholder="رقم الجوال" required>
            </div>

            <div class="input-group">
                <div class="icon-wrapper">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password" id="registerPassword" placeholder="كلمة المرور" required>
                <i class="fa-regular fa-eye toggle-password" id="toggleRegisterPassword"></i>
            </div>
            
            <p style="font-size: 0.8rem; color: #94a3b8; margin: 10px 0 20px 0; text-align: right;">
                * بإنشائك للحساب، أنت توافق على شروط وأحكام معرض إيوان.
            </p>

            <button type="submit" class="register-btn">إنشاء الحساب</button>
        </form>
        
        <div class="login-footer">
            <p style="margin: 0 0 10px 0;">لديك حساب بالفعل؟ <a href="login.php">سجل دخولك من هنا</a></p>
            <a href="index.php" class="back-home">العودة للرئيسية</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
    
    <script>
        // دالة العين القوية لصفحة التسجيل لمنع أي تداخل خارجي
        window.addEventListener("load", function() {
            const eyeIcon = document.getElementById('toggleRegisterPassword');
            const passInput = document.getElementById('registerPassword');

            if (eyeIcon && passInput) {
                eyeIcon.onclick = function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // كسر أي كود جافا سكريبت خارجي يحاول التدخل
                    
                    if (passInput.type === 'password') {
                        passInput.type = 'text';
                        eyeIcon.className = 'fa-regular fa-eye-slash toggle-password';
                    } else {
                        passInput.type = 'password';
                        eyeIcon.className = 'fa-regular fa-eye toggle-password';
                    }
                };
            }
        });
    </script>
</body>
</html>