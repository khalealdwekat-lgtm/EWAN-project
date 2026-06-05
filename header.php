<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 🌐 1. استقبال طلب تغيير اللغة وحفظه في الجلسة فوراً
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = ($_GET['lang'] == 'en') ? 'en' : 'ar';
    $clean_url = strtok($_SERVER['REQUEST_URI'], '?'); // تنظيف الرابط من ?lang=
    header("Location: " . $clean_url);
    exit();
}

// 💱 2. استقبال طلب تغيير العملة وحفظه في الجلسة فوراً
if (isset($_GET['currency'])) {
    $allowed_currencies = ['SAR', 'USD', 'ILS'];
    if (in_array($_GET['currency'], $allowed_currencies)) {
        $_SESSION['currency'] = $_GET['currency'];
    }
    $clean_url = strtok($_SERVER['REQUEST_URI'], '?'); // تنظيف الرابط من ?currency=
    header("Location: " . $clean_url);
    exit();
}

// 📂 3. الآن نستدعي الكونفيج بعد أن تم تحديث الجلسة بنجاح
require_once 'config.php'; 

// 🎯 4. تأمين تعريف المتغيرات لتستخدم في وسم الـ html بالأسفل
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';
$dir  = ($lang == 'en') ? 'ltr' : 'rtl';
$curr = isset($_SESSION['currency']) ? $_SESSION['currency'] : 'ILS';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <style>
        /* 🚀 التعديل السحري: جعل الهيدر يلتصق بالقمة ذكياً تلقائياً دون تداخل مع المحتوى */
        .fixed-header-wrapper {
            position: -webkit-sticky; /* لدعم متصفحات سفاري */
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }
        
        /* تنظيف الـ padding لمنع أي مشاكل تداخل في المعرض والصفحة الرئيسية */
        body {
            margin: 0;
            padding: 0;
        }

        /* ✨ التعديل الخاص بفرد عناصر شريط القمة على سطر واحد واحتواء زر المصمم الجديد */
        .top-bar-white {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px 20px;
        }

        .container-top {
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: nowrap !important; /* يمنع نزول العناصر تحت بعض نهائياً */
        }

        .top-left-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .top-dropdown {
            position: relative;
            display: inline-block;
        }

        .top-item-dark {
            cursor: pointer;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.85rem;
            user-select: none;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            min-width: 100px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1);
            z-index: 1020;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            margin-top: 5px;
        }

        .dropdown-content a {
            color: #334155;
            padding: 8px 12px;
            text-decoration: none;
            display: block;
            font-size: 0.85rem;
            text-align: center;
            transition: background 0.2s;
        }

        .dropdown-content a:hover {
            background-color: #f8fafc;
            color: #bfa15f;
        }

        .dropdown-content.show {
            display: block;
        }

        /* تنسيق مرتب وأنيق لزر المصمم فوق قائمة اللغة */
        .designer-btn-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: transparent;
            color: #bfa15f !important;
            border: 1px solid #bfa15f;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap; /* يمنع انقسام كلمات الزر */
        }

        .designer-btn-top:hover {
            background-color: #bfa15f;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(191, 161, 95, 0.2);
        }

        /* تنسيق شريط البحث الممتد الجديد والذكي بوسط الهيدر */
        .header-search-box {
            position: relative;
            width: 320px; /* عرض متناسق ومناسب للفراغ */
            margin: 0 15px;
        }

        .search-input-wrapper {
            display: flex;
            align-items: center;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 25px;
            padding: 6px 15px;
            transition: all 0.3s ease;
        }

        .search-input-wrapper:focus-within {
            background-color: #ffffff;
            border-color: #bfa15f;
            box-shadow: 0 0 0 3px rgba(191, 161, 95, 0.15);
        }

        .search-input-wrapper input {
            border: none;
            background: none;
            outline: none;
            width: 100%;
            font-family: 'Cairo', sans-serif;
            font-size: 0.9rem;
            color: #1e293b;
            padding: 2px 5px;
        }

        .search-input-wrapper button {
            border: none;
            background: none;
            cursor: pointer;
            color: #6b7280;
            transition: color 0.2s;
        }
        .search-input-wrapper button:hover {
            color: #bfa15f;
        }

        /* نافذة "الأكثر بحثاً" المنبثقة الذكية أسفل الحقل مباشرة */
        .search-live-suggestions {
            position: absolute;
            top: 110%;
            right: 0;
            left: 0;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 1px solid #f1f5f9;
            padding: 15px;
            display: none; /* مخفية تفتح بالـ JS عند الضغط */
            z-index: 1010;
        }

        html[dir="rtl"] .search-live-suggestions { text-align: right; }
        html[dir="ltr"] .search-live-suggestions { text-align: left; }

        .search-live-suggestions h4 {
            margin: 0 0 10px 0;
            font-size: 0.85rem;
            color: #64748b;
            font-family: 'Cairo', sans-serif;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 5px;
        }

        .live-tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .live-tags-container span a {
            display: inline-block;
            background: #f8fafc;
            color: #334155;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }

        .live-tags-container span a:hover {
            background: #bfa15f;
            color: #ffffff;
            border-color: #bfa15f;
        }

        .nav-links a {
            transition: color 0.3s ease;
        }
        .nav-links a:hover {
            color: #bfa15f !important;
        }

        /* 🚪 🛠️ تنسيق القائمة الجانبية (Sidebar) الاحترافية */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .main-sidebar {
            position: fixed;
            top: 0;
            width: 300px;
            height: 100%;
            background: #ffffff;
            z-index: 2001;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        /* تحديد اتجاه فتح القائمة الجانبية بناءً على لغة الموقع */
        html[dir="rtl"] .main-sidebar { right: -300px; transform: translateX(0); }
        html[dir="rtl"] .sidebar-overlay.active .main-sidebar { transform: translateX(-300px); }

        html[dir="ltr"] .main-sidebar { left: -300px; transform: translateX(0); }
        html[dir="ltr"] .sidebar-overlay.active .main-sidebar { transform: translateX(300px); }

        .sidebar-overlay.active { display: block; opacity: 1; }

        .sidebar-header {
            background: #000000;
            color: #ffffff;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #bfa15f;
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.2rem;
            font-family: 'Cairo', sans-serif;
        }

        .close-sidebar-btn {
            background: none;
            border: none;
            color: #ffffff;
            font-size: 1.3rem;
            cursor: pointer;
            transition: color 0.2s;
        }
        .close-sidebar-btn:hover { color: #bfa15f; }

        .sidebar-menu-content {
            padding: 15px 0;
            overflow-y: auto;
            flex-grow: 1;
        }

        .sidebar-section-title {
            padding: 10px 20px 5px 20px;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #334155;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            border-right: 3px solid transparent;
        }

        html[dir="rtl"] .sidebar-link:hover { background: #f8fafc; color: #bfa15f; border-right-color: #bfa15f; }
        html[dir="ltr"] .sidebar-link:hover { background: #f8fafc; color: #bfa15f; border-left-color: #bfa15f; }

        .sidebar-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 15px 20px;
        }
        
        .logout-sidebar-link {
            color: #ef4444 !important;
        }
        html[dir="rtl"] .logout-sidebar-link:hover { border-right-color: #ef4444; background: #fef2f2; }
        html[dir="ltr"] .logout-sidebar-link:hover { border-left-color: #ef4444; background: #fef2f2; }

        /* أيقونة فتح القائمة بالهيدر */
        .sidebar-toggle-trigger {
            cursor: pointer;
            font-size: 1.3rem;
            transition: color 0.2s;
        }
        .sidebar-toggle-trigger:hover {
            color: #bfa15f;
        }
    </style>
</head>
<body dir="<?php echo $dir; ?>" style="background-color: #f9f9f9; font-family: 'Cairo', sans-serif; margin:0; padding:0;">

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()">
    <div class="main-sidebar" onclick="event.stopPropagation()">
        <div class="sidebar-header">
            <h3>تصفح الأقسام</h3>
            <button class="close-sidebar-btn" onclick="closeSidebar()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="sidebar-menu-content">
            <div class="sidebar-section-title">منتجاتنا</div>
            <a href="gallery.php?cat=all" class="sidebar-link"><i class="fa-solid fa-couch"></i> كل المنتجات</a>
            <a href="gallery.php?cat=modern" class="sidebar-link"><i class="fa-solid fa-chair"></i> كنب مودرن</a>
            <a href="gallery.php?cat=corner" class="sidebar-link"><i class="fa-solid fa-layer-group"></i> كنب زاوية</a>
            <a href="gallery.php?cat=sofa_set" class="sidebar-link"><i class="fa-solid fa-gopuram"></i> طاولات </a>
            <a href="gallery.php?cat=recliner" class="sidebar-link"><i class="fa-solid fa-hot-tub-person"></i>  كرسي\كرسي استرخاء</a>
            <a href="gallery.php?cat=outdoor" class="sidebar-link"><i class="fa-solid fa-tree"></i> الخارجية</a>
            <a href="gallery.php?cat=pillows" class="sidebar-link"><i class="fa-solid fa-wand-magic"></i> اكسسوارات الكنب</a>

            <div class="sidebar-divider"></div>

            <div class="sidebar-section-title">الحساب والأمان</div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php" class="sidebar-link"><i class="fa-solid fa-user-gear"></i> حسابي الشخصي</a>
                <a href="logout.php" class="sidebar-link logout-sidebar-link"><i class="fa-solid fa-right-from-bracket"></i> تسجيل الخروج</a>
            <?php else: ?>
                <a href="login.php" class="sidebar-link"><i class="fa-solid fa-lock-open"></i> تسجيل دخول</a>
                <a href="register.php" class="sidebar-link"><i class="fa-solid fa-user-plus"></i> تسجيل حساب آخر</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="fixed-header-wrapper">

    <div class="top-bar-white">
        <div class="container-top">
            <div class="top-right-designer">
                <a href="customizer.php" class="designer-btn-top">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> <?php echo isset($content['designer']) ? $content['designer'] : 'المصمم الذكي'; ?>
                </a>
            </div>
            
            <div class="top-left-group">
                <div class="top-dropdown">
                    <span class="top-item-dark" onclick="toggleDropdown(event, 'curr-menu')">
                        <?php echo isset($curr) ? $curr : 'ILS'; ?> <i class="fa-solid fa-chevron-down"></i>
                    </span>
                    <div id="curr-menu" class="dropdown-content">
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?currency=SAR">SAR</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?currency=USD">USD</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?currency=ILS">ILS</a>
                    </div>
                </div> <div class="top-dropdown">
                    <span class="top-item-dark" onclick="toggleDropdown(event, 'lang-menu')">
                        <?php echo ($lang == 'en') ? 'English' : 'العربية'; ?> <i class="fa-solid fa-chevron-down"></i>
                    </span>
                    <div id="lang-menu" class="dropdown-content">
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?lang=ar">العربية</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?lang=en">English</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header style="background: #000; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <nav class="nav-container" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 20px;">
            
            <div class="nav-links" style="display: flex; align-items: center; gap: 20px; color: #fff;">
                <i class="fa-solid fa-bars sidebar-toggle-trigger" onclick="openSidebar()" title="القائمة"></i>
                <a href="index.php" style="color: #ffffff; text-decoration: none; font-weight: bold;"><?php echo isset($content['home']) ? $content['home'] : 'الرئيسية'; ?></a>
                <a href="gallery.php" style="color: #ffffff; text-decoration: none; font-weight: bold;"><?php echo isset($content['gallery']) ? $content['gallery'] : 'المعرض'; ?></a>
                <a href="custom_order.php" style="color: #ffffff; text-decoration: none; font-weight: bold;"><?php echo isset($content['about']) ? $content['about'] : 'طلب خاص'; ?></a>
            </div>
            
            <div class="header-search-box">
                <form action="save_search.php" method="POST">
                    <div class="search-input-wrapper">
                        <input type="text" name="keyword" id="liveSearchInput" placeholder="اكتب للبحث..." required autocomplete="off">
                        <button type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
                
                <div class="search-live-suggestions" id="liveSuggestionsBox">
                    <h4>الأكثر بحثاً عـندنا 🔥</h4>
                    <div class="live-tags-container">
                        <span><a href="gallery.php?search=كنب">كنب مودرن</a></span>
                        <span><a href="gallery.php?search=زاوية">كنب زاوية</a></span>
                        <span><a href="gallery.php?search=كورنر">جلسات كورنر</a></span>
                        <span><a href="gallery.php?search=طاولات">إكسسوارات كنب</a></span>
                        <span><a href="gallery.php?search=عروض">أحدث العروض</a></span>
                    </div>
                </div>
            </div>
            
            <div class="logo-container">
                <a href="index.php" class="logo-link" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                    <img src="images/logo.svg" alt="Ewan Logo" class="main-logo-img" onerror="this.style.display='none'">
                    <span class="brand-text" style="color: #ffffff; font-weight: bold; font-size: 1.3rem;">EWAN <small style="color: #bfa15f; font-size: 0.65rem; display: block; letter-spacing: 1px;">FURNITURE</small></span>
                </a>
            </div>

            <div class="nav-icons" style="display: flex; align-items: center; gap: 15px; color: #ffffff;">
                <i class="fa-regular fa-heart" onclick="location.href='favorites-list.php'" style="cursor: pointer; font-size: 1.2rem; transition: color 0.2s;" onmouseover="this.style.color='#bfa15f'" onmouseout="this.style.color='#ffffff'"></i>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="fa-solid fa-user icon-btn" title="حسابي" style="color: #ffffff !important; font-size: 1.2rem; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#bfa15f'" onmouseout="this.style.color='#ffffff'"></a>
                    <a href="logout.php" class="fa-solid fa-right-from-bracket icon-btn" title="تسجيل خروج" style="text-decoration: none; color: #ff4d4d; font-size: 1.2rem;"></a>
                <?php else: ?>
                    <a href="login.php" class="fa-regular fa-user icon-btn" title="تسجيل الدخول" style="text-decoration: none; color: #ffffff; font-size: 1.2rem; cursor: pointer;" onmouseover="this.style.color='#bfa15f'" onmouseout="this.style.color='#ffffff'"></a>
                <?php endif; ?>

                <?php
                $total_cart_items = 0;
                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $total_cart_items += $item['quantity'];
                    }
                }
                ?>
                <a href="cart.php" class="icon-btn" style="text-decoration: none; color: #ffffff; position: relative; font-size: 1.2rem;" onmouseover="this.style.color='#bfa15f'" onmouseout="this.style.color='#ffffff'">
                   <i class="fa-solid fa-cart-shopping" id="cart-icon"></i>
                   <span id="cart-count" class="cart-badge" style="position: absolute; top: -10px; right: -10px; background: #bfa15f; color: white; border-radius: 50%; padding: 1px 6px; font-size: 10px; font-weight: bold; min-width: 15px; text-align: center;">
                       <?php echo $total_cart_items; ?>
                   </span>
                </a>
            </div>
        </nav>
    </header>

</div> 

<style>
.custom-toast {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: #22c55e;
    color: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    font-family: 'Cairo', sans-serif;
    font-size: 1rem;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 10px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
    pointer-events: none;
}
.custom-toast.show {
    opacity: 1;
    transform: translateY(0);
}
</style>

<div id="toastNotification" class="custom-toast">
    <i class="fas fa-check-circle"></i> <span id="toastMessage">تمت الإضافة بنجاح!</span>
</div>

<script>
const wordsToType = [
    "ابحث عن كنب زاوية فخم...",
    "ابحث عن طقم كنب كلاسيكي...",
    "ابحث عن كنب كورنر مدرن...",
    "ابحث عن أحدث عروض الكنب..."
];
let wordIndex = 0;
let charIndex = 0;
let isDeleting = false;
const searchInput = document.getElementById('liveSearchInput');

function typeEffect() {
    const currentWord = wordsToType[wordIndex];
    
    if (isDeleting) {
        searchInput.setAttribute('placeholder', currentWord.substring(0, charIndex - 1));
        charIndex--;
    } else {
        searchInput.setAttribute('placeholder', currentWord.substring(0, charIndex + 1));
        charIndex++;
    }

    let typeSpeed = isDeleting ? 40 : 80;

    if (!isDeleting && charIndex === currentWord.length) {
        typeSpeed = 2000; 
        isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        wordIndex = (wordIndex + 1) % wordsToType.length; 
        typeSpeed = 300;
    }

    setTimeout(typeEffect, typeSpeed);
}

function openSidebar() {
    document.getElementById('sidebarOverlay').classList.add('active');
}

function closeSidebar() {
    document.getElementById('sidebarOverlay').classList.remove('active');
}

function toggleDropdown(event, id) {
    event.stopPropagation();
    document.querySelectorAll('.dropdown-content').forEach(dropdown => {
        if (dropdown.id !== id) {
            dropdown.classList.remove('show');
        }
    });
    document.getElementById(id).classList.toggle('show');
}

document.addEventListener('DOMContentLoaded', function() {
    typeEffect();
    const liveSuggestionsBox = document.getElementById('liveSuggestionsBox');
    
    searchInput.addEventListener('focus', function() {
        liveSuggestionsBox.style.display = 'block';
    });
    
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !liveSuggestionsBox.contains(e.target)) {
            liveSuggestionsBox.style.display = 'none';
        }
        if (!e.target.matches('.top-item-dark')) {
            document.querySelectorAll('.dropdown-content').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
});

function showSuccessToast(message) {
    var toast = document.getElementById('toastNotification');
    var toastMsg = document.getElementById('toastMessage');
    toastMsg.innerText = message;
    toast.classList.add('show');
    setTimeout(function() {
        toast.classList.remove('show');
    }, 3000);
}
</script>