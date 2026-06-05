<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | إيوان</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');

        body.login-page {
            font-family: 'Cairo', sans-serif !important;
            margin: 0 !important;
            padding: 0 !important;
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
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

        .login-container {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(197, 160, 89, 0.3) !important;
            padding: 40px !important;
            border-radius: 20px !important;
            width: 100% !important;
            max-width: 420px !important;
            box-shadow: 0 10px 30px rgba(163, 127, 61, 0.12) !important;
            text-align: center !important;
            box-sizing: border-box !important;
        }

        .input-group {
            position: relative !important;
            margin-bottom: 20px !important;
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
            color: #1e293b !important;
            width: 100% !important;
            font-size: 0.95rem !important;
            font-family: 'Cairo', sans-serif !important;
        }

        .input-group input::placeholder {
            color: #707f94 !important;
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
        }

        .input-group:focus-within .icon-wrapper,
        .input-group:focus-within .toggle-password {
            color: #bfa15f !important;
        }

        .toggle-password {
            position: absolute !important;
            left: 15px !important;
            color: #707f94 !important;
            cursor: pointer !important;
            padding: 10px !important;
            font-size: 1.1rem !important;
            z-index: 999 !important;
            transition: color 0.2s !important;
        }

        .login-btn {
            background: linear-gradient(135deg, #bfa15f, #a37f3d) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 14px !important;
            width: 100% !important;
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            box-shadow: 0 4px 12px rgba(191, 161, 95, 0.2) !important;
            margin-top: 10px !important;
        }

        .login-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(191, 161, 95, 0.4) !important;
            background: linear-gradient(135deg, #d4b46f, #bfa15f) !important;
        }

        .logo-code { font-size: 3rem !important; color: #bfa15f !important; margin-bottom: 10px !important; }
        .logo-text .top-text { font-size: 1.8rem !important; font-weight: 700 !important; color: #1e293b !important; }
        .login-container h2 { color: #1e293b !important; margin: 10px 0 30px 0 !important; }
        .social-icons .social-btn { width: 40px !important; height: 40px !important; border-radius: 50% !important; background: #ffffff !important; border: 1px solid #e2e8f0 !important; color: #64748b !important; display: inline-flex !important; justify-content: center !important; align-items: center !important; text-decoration: none !important; }
        .social-icons .social-btn:hover { color: #ffffff !important; }
        .social-icons .social-btn.google:hover { background: #ea4335 !important; }
        .social-icons .social-btn.facebook:hover { background: #1877f2 !important; }
        .social-icons .social-btn.twitter:hover { background: #1da1f2 !important; }
        .social-icons .social-btn.whatsapp:hover { background: #25d366 !important; }
        .login-footer { margin-top: 25px !important; border-top: 1px solid #e2e8f0 !important; padding-top: 20px !important; font-size: 0.9rem !important; color: #64748b !important; }
        .login-footer a { color: #bfa15f !important; text-decoration: none !important; font-weight: 600 !important; }
        .back-home { display: block !important; margin-top: 12px !important; color: #94a3b8 !important; }
    </style>
</head>
<body class="login-page">

    <div class="login-container" style="margin: 40px 0;">
        <div class="logo-code">
            <i class="fa-solid fa-couch"></i>
            <div class="logo-text">
                <span class="top-text">EWAN</span>
            </div>
        </div>

        <h2>تسجيل الدخول</h2>
        <form action="login_action.php" method="POST" id="loginForm">
            <div class="input-group">
                <div class="icon-wrapper">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            </div>
            
            <div class="input-group login-password-group">
                <div class="icon-wrapper">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password" id="loginPassword" placeholder="كلمة المرور" required>
                <i class="fa-regular fa-eye toggle-password" id="toggleLoginPassword"></i>
            </div>
            
            <div style="text-align: left; margin-bottom: 20px;">
                <a href="forgot_password.php" style="color: #bfa15f; font-size: 0.9rem; text-decoration: none;">نسيت كلمة المرور؟</a>
            </div>

            <button type="submit" class="login-btn">دخول</button>

            <div class="social-login">
                <p style="margin: 20px 0 15px 0; color: #94a3b8;">أو سجل دخولك بواسطة</p>
                <div class="social-icons" style="display: flex; gap: 12px; justify-content: center;">
                    <a href="#" class="social-btn google"><i class="fa-brands fa-google"></i></a>
                    <a href="#" class="social-btn facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-btn twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="social-btn whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </form>
        
        <div class="login-footer">
            <p style="margin: 0 0 10px 0;">ليس لديك حساب؟ <a href="register.php">أنشئ حساباً الآن</a></p>
            <a href="index.php" class="back-home">العودة للرئيسية</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
    
    <script>
        window.addEventListener("load", function() {
            const eyeIcon = document.getElementById('toggleLoginPassword');
            const passInput = document.getElementById('loginPassword');

            if (eyeIcon && passInput) {
                eyeIcon.onclick = function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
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