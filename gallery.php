<?php
// 1. تضمين ملف الاتصال بقاعدة البيانات والهيدر
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; 
include 'header.php'; // يقوم تلقائياً بفتح وسوم html و body وإدراج الـ ستايل المشترك

// جلب الفلاتر الأساسية من الرابط
$search_filter = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : 'all';
$show_offers = isset($_GET['offers']) ? 1 : 0;

// 🚀 جلب خيارات التصفية الجديدة المرسلة عبر الـ Form
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : '';
$price_from = isset($_GET['price_from']) && $_GET['price_from'] !== '' ? floatval($_GET['price_from']) : '';
$price_to = isset($_GET['price_to']) && $_GET['price_to'] !== '' ? floatval($_GET['price_to']) : '';
$only_discount = isset($_GET['only_discount']) ? 1 : 0;

// 2. بناء استعلام SQL المرن والذكي ليدمج الفئات مع التصفية الجديدة
$conditions = [];

// فحص الفئات والعروض والبحث
if ($show_offers == 1 || $only_discount == 1) {
    $conditions[] = "discount > 0";
}

if (!empty($search_filter)) {
    $safe_search = mysqli_real_escape_string($conn, $search_filter);
    $conditions[] = "(name LIKE '%$safe_search%' OR description LIKE '%$safe_search%')";
}

if ($category_filter != 'all') {
    $safe_cat = mysqli_real_escape_string($conn, $category_filter);
    $conditions[] = "category = '$safe_cat'";
}

// فلاتر أسعار المنتجات (مع مراعاة احتساب السعر بعد الخصم إن وجد)
if ($price_from !== '') {
    $conditions[] = "(CASE WHEN discount > 0 THEN price - (price * (discount / 100)) ELSE price END) >= $price_from";
}
if ($price_to !== '') {
    $conditions[] = "(CASE WHEN discount > 0 THEN price - (price * (discount / 100)) ELSE price END) <= $price_to";
}

// تجميع الشروط داخل الاستعلام
$sql = "SELECT * FROM products";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}

// تطبيق الترتيب والفرز حسب اختيار المستخدم
switch ($sort_by) {
    case 'latest':
        $sql .= " ORDER BY id DESC";
        break;
    case 'popular':
        $sql .= " ORDER BY discount DESC, id DESC"; // افتراض أن الأكثر خصماً أو الأحدث هو الأكثر شيوعاً
        break;
    case 'price_asc':
        $sql .= " ORDER BY (CASE WHEN discount > 0 THEN price - (price * (discount / 100)) ELSE price END) ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY (CASE WHEN discount > 0 THEN price - (price * (discount / 100)) ELSE price END) DESC";
        break;
    default:
        $sql .= " ORDER BY id DESC"; // الترتيب الافتراضي المريح
        break;
}

$result = mysqli_query($conn, $sql);
$total_found_products = mysqli_num_rows($result); // العداد الحي للمنتجات المطابقة للشروط

// استعلام خاص لجلب كراسي الاسترخاء فقط للسلايدر السفلي المتحرك لحالها
$recliner_sql = "SELECT * FROM products WHERE category = 'recliner' ORDER BY id DESC";
$recliner_result = mysqli_query($conn, $recliner_sql);
?>

<link rel="stylesheet" href="gallery.css">

<style>
    html {
        scroll-behavior: smooth;
    }
    
    /* ستايل زر الواتساب العائم في اليمين الثابت */
    .whatsapp-floating-btn {
        position: fixed;
        bottom: 120px;
        right: 25px;
        width: 60px;
        height: 60px;
        background-color: #25d366;
        color: white !important;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 99999;
        transition: transform 0.3s ease, background-color 0.3s ease;
        text-decoration: none;
    }
    .whatsapp-floating-btn:hover {
        transform: scale(1.1);
        background-color: #20ba5a;
    }

    .ewan-slider-container {
        position: relative;
        width: 100%;
        max-width: 1300px;
        margin: 10px auto 30px auto;
        height: 400px;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    /* 🛠️ تحديث مسار السلايدر ليتسع لـ 3 صور (300%) بدلاً من صورتين */
    .ewan-slider-track {
        display: flex;
        width: 300%;
        height: 100%;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* 🛠️ كل سلايد يأخذ ثلث المساحة الكلية للـ Track ليصبح 100% من عرض الشاشة الحقيقي */
    .ewan-slide-item {
        width: 33.3333%;
        height: 100%;
        position: relative;
    }
    .ewan-slide-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ewan-slide-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.25);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: 0.3s ease;
    }
    .ewan-slide-item:hover .ewan-slide-overlay {
        opacity: 1;
    }
    .ewan-overlay-hint {
        color: #fff;
        padding: 10px 20px;
        font-family: 'Cairo', sans-serif;
        font-weight: 600;
        font-size: 1.2rem;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
    }
    .ewan-slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.85);
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1.1rem;
        color: #222;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10;
        transition: 0.3s;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
    .ewan-slider-nav:hover { background: #bfa15f; color: #fff; }
    .ewan-slider-nav.prev-arrow { left: 20px; }
    .ewan-slider-nav.next-arrow { right: 20px; }

    .floating-red-badge {
        position: fixed;
        bottom: 35px;
        left: 25px;
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #e63946, #c30010);
        color: #ffffff !important;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-decoration: none !important;
        box-shadow: 0 8px 20px rgba(230, 57, 70, 0.4);
        z-index: 999;
        font-family: 'Cairo', sans-serif;
        font-weight: 700;
        font-size: 0.85rem;
        border: 2px solid #ffffff;
        transition: 0.3s ease;
        animation: badgePulse 2s infinite;
    }
    .floating-red-badge:hover {
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 10px 25px rgba(230, 57, 70, 0.6);
    }
    .floating-red-badge i { font-size: 1.1rem; margin-bottom: 2px; }
    @keyframes badgePulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.06); }
        100% { transform: scale(1); }
    }

    .load-more-container { text-align: center; margin: 30px 0; }
    .btn-load-more {
        background-color: #1e293b; color: white; border: none; padding: 10px 30px;
        font-family: 'Cairo', sans-serif; font-size: 1rem; font-weight: bold; border-radius: 25px;
        cursor: pointer; transition: 0.3s all ease; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .btn-load-more:hover { background-color: #bfa15f; }

    .section-divider {
        border: 0; height: 1px; background: #e2e8f0; max-width: 1300px; margin: 50px auto 30px auto;
    }

    /* 📦 ستايل السلايدر الثنائي المحدث لكراسي الاسترخاء ليعرض بوكسين بجانب بعضهما بنفس الحجم والالوان تماماً */
    
.recliner-slider-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto 40px auto;
    padding: 0 15px;
    overflow: hidden;
}

.recliner-slider-wrapper {
    overflow: hidden;
    width: 100%;
}

.recliner-slider-track {
    display: flex;
    gap: 30px; /* مسافة مريحة بين البوكسات */
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    direction: rtl;
}

/* 🛠️ التعديل الجوهري: تحويل الكارت ليكون أفقياً (Row) مثل الصفحة الرئيسية */
.recliner-slider-track .product-card {
    display: flex !important;
    flex-direction: row !important; /* صورة على الجنب والنص على الجنب الآخر */
    flex: 0 0 calc(50% - 15px) !important; /* يعرض بوكسين ممتازين في السطر */
    max-width: calc(50% - 15px) !important;
    min-width: 450px; /* لضمان عدم انضغاط العناصر الداخلية */
    height: 200px !important; /* ارتفاع ثابت يمنع التمدد ومناسب جداً للعين */
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
    box-sizing: border-box;
}

/* 🛠️ التحكم بحاوية الصورة (النصف الأيمن من الكرت) */
.recliner-slider-track .product-image-wrapper {
    width: 45% !important; /* الصورة تأخذ أقل من نصف مساحة البوكس بقليل */
    height: 100% !important;
    position: relative;
    overflow: hidden;
}

/* ضبط الصورة لتملأ مكانها بشكل احترافي وبأبعادها الأصلية الجميلة */
.recliner-slider-track .product-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover !important; /* يحافظ على ملامح الكرسي دون مط */
}

/* 🛠️ تفاصيل المنتج والنصوص (النصف الأيسر من الكرت) */
.recliner-slider-track .product-info {
    width: 55% !important;
    padding: 20px !important;
    display: flex;
    flex-direction: column;
    justify-content: center; /* توسيط النصوص عمودياً بجانب الصورة */
    text-align: right;
    box-sizing: border-box;
}

/* تحسينات الخطوط والمسافات للنصوص داخل السلايدر */
.recliner-slider-track .product-title {
    margin: 0 0 10px 0 !important;
    font-size: 1.15rem !important;
    font-weight: bold;
}

.recliner-slider-track .product-description {
    font-size: 0.9rem !important;
    color: #666;
    margin: 0 0 12px 0 !important;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* إخفاء النص الزائد بعد سطرين برتابة */
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.recliner-slider-track .product-price-row {
    font-size: 1.1rem !important;
    color: #b08968;
    font-weight: bold;
}

/* 📱 التجاوب مع شاشات الموبايل (تحويله لبوكس واحد كامل العرض) */
@media (max-width: 768px) {
    .recliner-slider-track .product-card {
        flex: 0 0 100% !important;
        max-width: 100% !important;
        min-width: 100%;
        height: auto !important; /* ارتفاع تلقائي على الموبايل ليتناسب مع صغر حجم الشاشة */
        flex-direction: column !important; /* يعود عمودياً على الجوال فقط لراحة المتصفح */
    }
    .recliner-slider-track .product-image-wrapper {
        width: 100% !important;
        height: 180px !important;
    }
    .recliner-slider-track .product-info {
        width: 100% !important;
        padding: 15px !important;
    }
}

    /* 🛠️ الستايل الخاص بشريط التصفية والعداد الجديد كلياً */
    .filter-count-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1300px;
        margin: 20px auto 10px auto;
        padding: 12px 20px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        font-family: 'Cairo', sans-serif;
        direction: rtl;
    }
    .filter-trigger-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 18px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.95rem;
        color: #334155;
        transition: all 0.2s ease;
    }
    .filter-trigger-btn:hover {
        border-color: #bfa15f;
        color: #bfa15f;
        background: #fffdf9;
    }
    .products-total-counter {
        font-size: 0.95rem;
        color: #64748b;
        font-weight: 600;
    }

    /* 📦 تنسيق النافذة المنبثقة للتصفية (Filter Pop-up Modal) لتطابق الصورة تماماً */
    .filter-modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
        z-index: 9999;
        display: none; /* يتم تفعيله عبر الـ JS */
        justify-content: center;
        align-items: center;
        font-family: 'Cairo', sans-serif;
    }
    .filter-modal-box {
        background: #ffffff;
        width: 90%;
        max-width: 440px;
        border-radius: 16px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
        animation: modalScaleUp 0.3s ease;
        position: relative;
        direction: rtl;
        text-align: right;
    }
    @keyframes modalScaleUp {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .filter-modal-header {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .filter-modal-header h3 {
        margin: 0; font-size: 1.1rem; color: #1e293b; font-weight: bold;
    }
    .close-modal-btn {
        background: none; border: none; font-size: 1.2rem; color: #94a3b8; cursor: pointer; transition: 0.2s;
    }
    .close-modal-btn:hover { color: #ef4444; }
    
    .filter-modal-body { padding: 20px; }
    
    .filter-group-title {
        font-size: 0.9rem; color: #475569; font-weight: bold; margin-bottom: 10px; display: block;
    }
    
    /* راديو بوتون لخيارات الترتيب بشكل أنيق ومريح بالضغط */
    .sort-options-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;
    }
    .sort-radio-label {
        background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px;
        text-align: center; cursor: pointer; font-size: 0.85rem; color: #334155; transition: 0.2s;
        display: block; user-select: none;
    }
    .sort-radio-label input { display: none; }
    .sort-radio-label:has(input:checked) {
        background: #fffdf4; border-color: #bfa15f; color: #bfa15f; font-weight: bold;
    }

    /* حقول نطاق الأسعار */
    .price-range-inputs {
        display: flex; gap: 12px; align-items: center; margin-bottom: 20px;
    }
    .price-input-wrapper { flex: 1; }
    .price-input-wrapper input {
        width: 100%; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 8px;
        font-family: 'Cairo', sans-serif; font-size: 0.9rem; outline: none; box-sizing: border-box;
    }
    .price-input-wrapper input:focus { border-color: #bfa15f; }

    /* حقل العروض والمخفضة فقط */
    .discount-checkbox-wrapper {
        display: flex; align-items: center; gap: 10px; margin-bottom: 25px; cursor: pointer; user-select: none;
    }
    .discount-checkbox-wrapper input {
        width: 18px; height: 18px; accent-color: #bfa15f; cursor: pointer;
    }

    /* أزرار الحفظ وإعادة التعيين بالأسفل باللون الأسود والرمادي */
    .filter-actions-row {
        display: flex; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 15px;
    }
    .btn-apply-filter {
        flex: 1; background: #000000; color: #ffffff; border: none; padding: 10px;
        border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: bold; cursor: pointer; transition: 0.2s;
    }
    .btn-apply-filter:hover { background: #222222; }
    .btn-reset-filter {
        flex: 1; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; padding: 10px;
        border-radius: 8px; font-family: 'Cairo', sans-serif; font-weight: bold; cursor: pointer; transition: 0.2s;
    }
    .btn-reset-filter:hover { background: #e2e8f0; }
</style>

<a href="https://wa.me/970599000000" target="_blank" class="whatsapp-floating-btn" title="تواصل معنا عبر واتساب">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<a href="gallery.php?offers=1" class="floating-red-badge" title="اضغط لمشاهدة أقوى التنزيلات">
    <i class="fa-solid fa-percent"></i>
    <span>العروض</span>
</a>

<div class="filter-modal-overlay" id="filterModal">
    <div class="filter-modal-box">
        <div class="filter-modal-header">
            <h3>ترتيب حسب</h3>
            <button type="button" class="close-modal-btn" onclick="toggleFilterModal(false)"><i class="fas fa-times"></i></button>
        </div>
        <form action="gallery.php" method="GET">
            <input type="hidden" name="cat" value="<?php echo htmlspecialchars($category_filter); ?>">
            <?php if(!empty($search_filter)): ?>
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_filter); ?>">
            <?php endif; ?>
            <?php if($show_offers == 1): ?>
                <input type="hidden" name="offers" value="1">
            <?php endif; ?>

            <div class="filter-modal-body">
                <span class="filter-group-title">خيارات الترتيب</span>
                <div class="sort-options-grid">
                    <label class="sort-radio-label">
                        <input type="radio" name="sort_by" value="latest" <?php echo ($sort_by == 'latest' || empty($sort_by)) ? 'checked' : ''; ?>> الأحدث
                    </label>
                    <label class="sort-radio-label">
                        <input type="radio" name="sort_by" value="popular" <?php echo $sort_by == 'popular' ? 'checked' : ''; ?>> الأكثر شيوعاً
                    </label>
                    <label class="sort-radio-label">
                        <input type="radio" name="sort_by" value="price_asc" <?php echo $sort_by == 'price_asc' ? 'checked' : ''; ?>> من الأقل إلى الأعلى
                    </label>
                    <label class="sort-radio-label">
                        <input type="radio" name="sort_by" value="price_desc" <?php echo $sort_by == 'price_desc' ? 'checked' : ''; ?>> من الأعلى إلى الأقل
                    </label>
                </div>

                <span class="filter-group-title">نطاق السعر (شيكل)</span>
                <div class="price-range-inputs">
                    <div class="price-input-wrapper">
                        <input type="number" name="price_from" placeholder="من" value="<?php echo htmlspecialchars($price_from); ?>">
                    </div>
                    <span style="color: #94a3b8;">إلى</span>
                    <div class="price-input-wrapper">
                        <input type="number" name="price_to" placeholder="إلى" value="<?php echo htmlspecialchars($price_to); ?>">
                    </div>
                </div>

                <label class="discount-checkbox-wrapper">
                    <input type="checkbox" name="only_discount" value="1" <?php echo $only_discount == 1 ? 'checked' : ''; ?>>
                    <span>عرض المخفضة فقط</span>
                </label>

                <div class="filter-actions-row">
                    <button type="submit" class="btn-apply-filter">حفظ</button>
                    <button type="button" class="btn-reset-filter" onclick="resetFilterForm(this)">إعادة تعيين</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="gallery-container" style="margin-top: 25px; padding: 0 10px;">
    
    <?php if ($category_filter == 'all' && $show_offers == 0 && empty($search_filter) && empty($sort_by) && $price_from === '' && $price_to === '' && $only_discount == 0): ?>
        <div class="ewan-slider-container">
            <button type="button" class="ewan-slider-nav prev-arrow" onclick="changeEwanSlide(-1)"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="ewan-slider-nav next-arrow" onclick="changeEwanSlide(1)"><i class="fas fa-chevron-right"></i></button>
            
            <div class="ewan-slider-track" id="ewanTrack">
                <div class="ewan-slide-item">
                    <a href="javascript:void(0);" onclick="scrollToProducts();">
                        <img src="images/corner_banner.jpg" alt="معرض إيوان - كل المنتجات">
                        <div class="ewan-slide-overlay">
                            <div class="ewan-overlay-hint">اضغط هنا لاستكشاف كافة المنتجات 🛋️</div>
                        </div>
                    </a>
                </div>
                <div class="ewan-slide-item">
                    <a href="gallery.php?offers=1">
                        <img src="images/p5.jpg" alt="معرض إيوان - أحدث العروض">
                        <div class="ewan-slide-overlay">
                            <div class="ewan-overlay-hint">اضغط هنا لرؤية أحدث العروض والنزيلات القوية %</div>
                        </div>
                    </a>
                </div>
                <div class="ewan-slide-item">
                    <a href="gallery.php?cat=modern">
                        <img src="images/p3.jpg" alt="معرض إيوان - تشكيلة المودرن">
                        <div class="ewan-slide-overlay">
                            <div class="ewan-overlay-hint">اكتشف أرقى أطقم الكنب المودرن   ✨</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

   <nav class="gallery-tabs" id="products-section" style="scroll-margin-top: 20px;">
        <a href="gallery.php?cat=all" class="<?php echo ($category_filter == 'all' && $show_offers == 0 && empty($search_filter)) ? 'active' : ''; ?>">كل المنتجات</a>
        <a href="gallery.php?cat=modern" class="<?php echo $category_filter == 'modern' ? 'active' : ''; ?>">كنب مودرن</a>
        <a href="gallery.php?cat=corner" class="<?php echo $category_filter == 'corner' ? 'active' : ''; ?>">كنب زاوية</a>
        <a href="gallery.php?cat=sofa_set" class="<?php echo $category_filter == 'sofa_set' ? 'active' : ''; ?>">طاولات</a>
        <a href="gallery.php?cat=recliner" class="<?php echo $category_filter == 'recliner' ? 'active' : ''; ?>">كرسي استرخاء\كرسي </a>
        <a href="gallery.php?cat=outdoor" class="<?php echo $category_filter == 'outdoor' ? 'active' : ''; ?>">الخارجية</a>
        <a href="gallery.php?cat=pillows" class="<?php echo $category_filter == 'pillows' ? 'active' : ''; ?>">إكسسوارات الكنب</a>
    </nav>حجري

    <div class="filter-count-bar">
        <button type="button" class="filter-trigger-btn" onclick="toggleFilterModal(true)">
            <i class="fa-solid fa-sliders"></i> تصفية
        </button>
        <div class="products-total-counter">
            إجمالي <?php echo $total_found_products; ?> منتج
        </div>
    </div>
        
    <?php if ($show_offers == 1): ?>
        <h2 style="font-family: 'Cairo', sans-serif; margin: 20px 0 10px 0; text-align: right; color: #c30010; padding-right: 15px;">
            <i class="fa-solid fa-fire-flame-curved"></i> العروض الحالية والتنزيلات القوية:
        </h2>
    <?php elseif (!empty($search_filter)): ?>
        <h2 style="font-family: 'Cairo', sans-serif; margin: 20px 0 10px 0; text-align: right; color: #1e293b; padding-right: 15px;">
            نتائج البحث عن: <span style="color: #bfa15f;">"<?php echo htmlspecialchars($search_filter); ?>"</span>
        </h2>
    <?php endif; ?>

   <main class="products-grid" style="margin-top: 15px;">
    <?php
    $product_count = 0;
    if ($total_found_products > 0) {
        while ($product = mysqli_fetch_assoc($result)) {
            $product_count++;
            $original_price = $product['price'];
            $discount = $product['discount'];
            $final_price = $original_price;
            
            if ($discount > 0) {
                $final_price = $original_price - ($original_price * ($discount / 100));
            }

            $main_img_path = "images/" . $product['main_image'];
            $hover_img_path = !empty($product['image2']) ? "images/" . $product['image2'] : $main_img_path;
            
            // 🛠️ التعديل هنا: إذا زاد عن 25 منتج، يتم إخفاؤه بـ !important لمنع تداخله
            $display_style = ($product_count > 25) ? 'display: none !important;' : '';
            $extra_class = ($product_count > 25) ? 'ewan-more-item' : '';
            ?>

            <div class="product-card <?php echo $extra_class; ?>" data-id="<?php echo $product['id']; ?>" style="<?php echo $display_style; ?>">
                
                <div class="product-image-wrapper">
                    <?php if ($discount > 0): ?>
                        <span class="discount-badge">خصم <?php echo intval($discount); ?>%</span>
                    <?php endif; ?>
                    
                    <a href="product-details2.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo $main_img_path; ?>" 
                             data-hover="<?php echo $hover_img_path; ?>" 
                             class="product-img" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="cursor: pointer; width: 100%; height: 100%; object-fit: cover;">
                    </a>
                         
                    <div class="quick-actions" style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                        <button type="button" onclick="fetch('cart_action2.php?action=add_standard&id=<?php echo $product['id']; ?>&ajax=1').then(res => res.json()).then(data => { if(data.status === 'success') { document.getElementById('cart-count').innerText = data.cart_count; if(typeof showSuccessToast === 'function') { showSuccessToast('تمت إضافة المنتج للسلة بنجاح! 🛒'); } } })" title="إضافة للسلة" style="background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                            <i class="fas fa-shopping-cart" style="color: #333;"></i>
                        </button>

                        <button type="button" onclick="fetch('cart_action2.php?action=add_to_wishlist_get&id=<?php echo $product['id']; ?>').then(() => { if(typeof showSuccessToast === 'function') { showSuccessToast('تم حفظ المنتج في المفضلة! ❤️'); } else { alert('تم الحفظ في المفضلة!'); } })" title="إضافة للمفضلة" style="background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                            <i class="fas fa-heart" style="color: #dc3545;"></i>
                        </button>
                    </div>
                </div>

                <div class="product-info" style="padding: 15px; text-align: right; direction: rtl;">
                    <h3 class="product-title" style="margin: 0 0 8px 0; font-size: 1.1rem;">
                        <a href="product-details2.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: #333;">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                    </h3>
                    
                    <p class="product-description" style="margin: 0 0 12px 0; font-size: 0.9rem; color: #666; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>
                    
                    <div class="product-price-row" style="font-weight: bold; color: #b08968; font-size: 1.1rem;">
                        <?php echo number_format($final_price, 2); ?> شيكل
                    </div>
                </div>
            </div>

            <?php
        }
    } else {
        echo "<div class='no-products' style='grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #64748b;'>";
        echo "<i class='fa-regular fa-face-frown' style='font-size: 3.5rem; color: #cbd5e1; margin-bottom: 15px;'></i>";
        echo "<p style='font-size: 1.2rem; font-family: \"Cairo\", sans-serif;'>للأسف، لا يوجد أي قطع أثاث متوفرة تطابق خيارات التصفية الحالية.</p>";
        echo "<a href='gallery.php' style='color: #bfa15f; text-decoration: none; font-weight: bold;'>إعادة عرض كافة المعروضات من هنا</a>";
        echo "</div>";
    }
    ?>
</main>

<?php if ($product_count > 25): ?>
    <div class="load-more-container" id="loadMoreContainer">
        <button type="button" class="btn-load-more" onclick="loadMoreProducts()">عرض المزيد من المنتجات <i class="fas fa-plus"></i></button>
    </div>
<?php endif; ?>
</div>
<section class="home-gallery-shortcut" style="padding: 40px 20px; max-width: 1300px; margin: 0 auto; text-align: right; direction: rtl;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; margin-bottom: 20px;">
        
        <div style="position: relative; height: 280px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <img src="images/p3.jpg" alt="كنب خارجي" style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; bottom: 0; right: 0; left: 0; background: linear-gradient(transparent, rgba(15,23,42,0.95)); padding: 20px; color: white;">
                <h3 style="margin: 0 0 5px 0;">جلسات وكنب للشرفات الخارجية</h3>
                <p style="margin: 0 0 10px 0; font-size: 0.9rem;">مقاومة للعوامل الجوية بأحدث التصاميم العصرية المتينة.</p>
                <a href="gallery.php?cat=outdoor" style="background-color: #bfa15f; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 0.9rem;">تصفح المجموعة</a>
            </div>
        </div>

        <div style="position: relative; height: 280px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <img src="images/p4.jpg" alt="مخدات كنب" style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; bottom: 0; right: 0; left: 0; background: linear-gradient(transparent, rgba(15,23,42,0.95)); padding: 20px; color: white;">
                <h3 style="margin: 0 0 5px 0;">مخدات وإكسسوارات كنب فخمة</h3>
                <p style="margin: 0 0 10px 0; font-size: 0.9rem;">لمسات مريحة ومكملة لأناقة منزلك المتميز بألوان متناسقة.</p>
                <a href="gallery.php?cat=pillows" style="background-color: #bfa15f; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 0.9rem;">شاهد المزيد</a>
            </div>
        </div>

    </div>
</section>
<hr class="section-divider">

<h2 style="font-family: 'Cairo', sans-serif; font-size: 1.6rem; color: #1e293b; text-align: right; max-width: 1300px; margin: 0 auto 20px auto; padding-right: 15px;">
    كراسي الاسترخاء المتميزة
</h2>

<section class="recliner-slider-container">
    <div class="recliner-slider-wrapper">
        <div class="recliner-slider-track" id="reclinerTrack">
            <?php
            if (mysqli_num_rows($recliner_result) > 0) {
                mysqli_data_seek($recliner_result, 0); // إعادة تعيين المؤشر لضمان قراءة البيانات من البداية
                while ($rec_product = mysqli_fetch_assoc($recliner_result)) {
                    $r_original_price = $rec_product['price'];
                    $r_discount = $rec_product['discount'];
                    $r_final_price = $r_original_price;
                    
                    if ($r_discount > 0) {
                        $r_final_price = $r_original_price - ($r_original_price * ($r_discount / 100));
                    }

                    $r_main_img_path = "images/" . $rec_product['main_image'];
                    $r_hover_img_path = !empty($rec_product['image2']) ? "images/" . $rec_product['image2'] : $r_main_img_path;
                    ?>
                    
                    <div class="product-card" data-id="<?php echo $rec_product['id']; ?>">
                        <div class="product-image-wrapper">
                            <?php if ($r_discount > 0): ?>
                                <span class="discount-badge">خصم <?php echo intval($r_discount); ?>%</span>
                            <?php endif; ?>
                            
                            <a href="product-details2.php?id=<?php echo $rec_product['id']; ?>">
                                <img src="<?php echo $r_main_img_path; ?>" 
                                     data-hover="<?php echo $r_hover_img_path; ?>" 
                                     class="product-img" 
                                     alt="<?php echo htmlspecialchars($rec_product['name']); ?>"
                                     style="cursor: pointer; width: 100%; height: 100%; object-fit: cover;">
                            </a>
                                 
                            <div class="quick-actions" style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                <button type="button" onclick="fetch('cart_action2.php?action=add_standard&id=<?php echo $product['id']; ?>&ajax=1').then(res => res.json()).then(data => { if(data.status === 'success') { document.getElementById('cart-count').innerText = data.cart_count; if(typeof showSuccessToast === 'function') { showSuccessToast('تمت إضافة المنتج للسلة بنجاح! 🛒'); } } })" title="إضافة للسلة" style="background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                    <i class="fas fa-shopping-cart" style="color: #333;"></i>
                                </button>

                                <button type="button" onclick="fetch('cart_action2.php?action=add_to_wishlist_get&id=<?php echo $product['id']; ?>').then(() => { if(typeof showSuccessToast === 'function') { showSuccessToast('تم حفظ المنتج في المفضلة! ❤️'); } else { alert('تم الحفظ في المفضلة!'); } })" title="إضافة للمفضلة" style="background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: inline-flex; justify-content: center; align-items: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                    <i class="fas fa-heart" style="color: #dc3545;"></i>
                                </button>
                            </div>
                        </div>

                        <div class="product-info" style="padding: 15px; text-align: right; direction: rtl;">
                            <h3 class="product-title" style="margin: 0 0 8px 0; font-size: 1.1rem;">
                                <a href="product-details2.php?id=<?php echo $rec_product['id']; ?>" style="text-decoration: none; color: #333;">
                                    <?php echo htmlspecialchars($rec_product['name']); ?>
                                </a>
                            </h3>
                            
                            <p class="product-description" style="margin: 0 0 12px 0; font-size: 0.9rem; color: #666; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo htmlspecialchars($rec_product['description']); ?>
                            </p>
                            
                            <div class="product-price-row" style="font-weight: bold; color: #b08968; font-size: 1.1rem;">
                                <?php echo number_format($r_final_price, 2); ?> شيكل
                            </div>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "<p style='text-align: center; width: 100%; color: #94a3b8; font-family: \"Cairo\", sans-serif;'>لا يوجد كراسي استرخاء متوفرة بالسلايدر حالياً.</p>";
            }
            ?>
        </div>
    </div>
</section>

<script>
    function toggleFilterModal(show) {
        const modal = document.getElementById('filterModal');
        if (show) { modal.style.display = 'flex'; } else { modal.style.display = 'none'; }
    }

    function resetFilterForm(btn) {
        const form = btn.closest('form');
        form.querySelectorAll('input[type="number"]').forEach(input => input.value = '');
        form.querySelectorAll('input[type="checkbox"]').forEach(ch => ch.checked = false);
        const defaultRadio = form.querySelector('input[value="latest"]');
        if (defaultRadio) defaultRadio.checked = true;
        const currentCat = form.querySelector('input[name="cat"]').value;
        window.location.href = 'gallery.php?cat=' + currentCat;
    }

    window.onclick = function(event) {
        const modal = document.getElementById('filterModal');
        if (event.target == modal) { modal.style.display = 'none'; }
    }

    // 🛠️ جافا سكريبت معدلة بالكامل لتدعم التحرك بين 3 صور تلقائياً وبأزرار التنقل
    let activeEwanIndex = 0;
    const trackElem = document.getElementById('ewanTrack');
    const totalSlides = 3; // عدد الصور الإجمالي الجديد

    function moveTrack() {
        if(trackElem) { 
            // يتم الضرب في (100 / عدد الصور) أي 33.333% للانتقال الدقيق جداً
            trackElem.style.transform = `translateX(${activeEwanIndex * (100 / totalSlides)}%)`; 
        }
    }
    
    function changeEwanSlide(step) {
        if (step === 1) { 
            activeEwanIndex = (activeEwanIndex + 1) % totalSlides; 
        } else { 
            activeEwanIndex = (activeEwanIndex - 1 + totalSlides) % totalSlides; 
        }
        moveTrack();
    }

    if(trackElem) {
        // تنظيف أي إنترفال قديم وتعيين حركة تلقائية صحيحة للـ 3 صور
        setInterval(() => { changeEwanSlide(1); }, 4000);
    }

    function scrollToProducts() {
        const target = document.getElementById('products-section');
        if(target) { target.scrollIntoView({ behavior: 'smooth' }); }
    }

   function loadMoreProducts() {
    // جلب كافة المنتجات المخفية حالياً في الصفحة
    const hiddenItems = document.querySelectorAll('.ewan-more-item[style*="display: none"]');
    
    // تحديد عدد المنتجات المراد إظهارها في الضغطة الواحدة
    const amountToShow = 25;
    
    // إظهار العدد المطلوب فقط
    for (let i = 0; i < amountToShow && i < hiddenItems.length; i++) {
        hiddenItems[i].style.setProperty('display', 'block', 'important');
    }
    
    // التحقق فوراً إذا كان هناك أي منتج لا يزال مخفياً
    const remainingHidden = document.querySelectorAll('.ewan-more-item[style*="display: none"]');
    
    // إذا ظهرت جميع المنتجات، نقوم بإخفاء حاوية الزر تماماً
    if (remainingHidden.length === 0) {
        const container = document.getElementById('loadMoreContainer');
        if (container) {
            container.style.display = 'none';
        }
    }
}

    // 🚀 جافا سكريبت لتحريك بوكسين بوكسين لكراسي الاسترخاء تلقائياً
    const reclinerTrack = document.getElementById('reclinerTrack');
    let reclinerOffset = 0;
    if(reclinerTrack && reclinerTrack.children.length > 0) {
        setInterval(() => {
            const cardWidth = reclinerTrack.children[0].offsetWidth + 20; 
            const maxScroll = reclinerTrack.scrollWidth - reclinerTrack.parentElement.offsetWidth;
            
            reclinerOffset += (cardWidth * 2); // الانتقال خطوتين (بوكسين) للأمام
            if(reclinerOffset > maxScroll + 10) {
                reclinerOffset = 0; 
            }
            reclinerTrack.style.transform = `translateX(${reclinerOffset}px)`;
        }, 4000);
    }
    
    // تأثير مرجحة ماوس لتغيير الصور التفاعلي
    document.querySelectorAll('.product-img').forEach(img => {
        const originalSrc = img.src;
        const hoverSrc = img.getAttribute('data-hover');
        img.addEventListener('mouseenter', () => { if(hoverSrc) img.src = hoverSrc; });
        img.addEventListener('mouseleave', () => { img.src = originalSrc; });
    });
    // دالة إظهار المنتجات تدريجياً لزر عرض المزيد
function loadMoreProducts() {
    // جلب كافة الكروت المخفية حالياً بالصفحة
    const hiddenItems = document.querySelectorAll('.ewan-more-item[style*="display: none"]');
    
    // عدد المنتجات الإضافية المراد كشفها في كل ضغطة
    const amountToShow = 25;
    
    // حلقة تكرارية لإظهار العدد المطلوب فقط بسلاسة
    for (let i = 0; i < amountToShow && i < hiddenItems.length; i++) {
        hiddenItems[i].style.setProperty('display', 'block', 'important');
    }
    
    // فحص فوري: هل لا يزال هناك منتجات مخفية؟
    const remainingHidden = document.querySelectorAll('.ewan-more-item[style*="display: none"]');
    
    // إذا ظهرت كل المنتجات بالكامل، يتم إخفاء زر "عرض المزيد" لكي لا يبقى معلقاً
    if (remainingHidden.length === 0) {
        const container = document.getElementById('loadMoreContainer');
        if (container) {
            container.style.display = 'none';
        }
    }
}
</script>

<script src="gallery.js"></script>

<?php include 'footer.php'; ?>
</body>
</html>