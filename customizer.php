<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إيوان | مصمم الكنب المحترف</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="csscust.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="customizer-layout">
    <h1 style="color: #000; font-weight: 800; text-align: center; margin-bottom: 40px; border-bottom: 2px solid #bfa15f; padding-bottom: 15px;">من صورة في بالك   -  الي قطعة أثاث في بيتك </h1>

<main class="customizer-wrapper">            
    <section class="visual-panel">
        <div class="image-container">
            <img src="images/sofa-line-art.png" id="main-sofa-img" alt="Sofa Preview">
        </div>
        <div class="price-container-wrapper">
            <div class="price-display-wrapper">
                <div class="under-image-actions">
                    <button type="button" class="icon-action-btn" onclick="addToCart()" title="إضافة للسلة">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </button>
                    <button type="button" class="icon-action-btn" onclick="addToFav()" title="إضافة للمفضلة">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <p class="price-display">السعر التقديري: <span id="view-price">2000</span> ₪</p>
            </div>
        </div>
    </section>

    <aside class="options-panel">
        <h2 class="section-title">1. الموديل</h2>
        <div class="options-grid">
            <div class="opt-btn active" onclick="updateDesign('model', 'modern', 'مودرن', 2000, this)">مودرن</div>
            <div class="opt-btn" onclick="updateDesign('model', 'classic', 'كلاسيك', 3000, this)">كلاسيك</div>
            <div class="opt-btn" onclick="updateDesign('model', 'L-shape', 'حرف L', 4500, this)">حرف L</div>
            <div class="opt-btn" onclick="updateDesign('model', 'U-shape', 'حرف U', 5500, this)">حرف U</div>
            <div class="opt-btn" onclick="updateDesign('model', 'floor', 'كنب أرضي', 1500, this)">كنب أرضي</div>
            <div class="opt-btn" onclick="updateDesign('model', 'amrici', 'امريكي', 4000, this)">امريكي</div>
        </div>

        <h2 class="section-title">2. اللون</h2>
        <div class="colors-grid">
            <div class="color-circle active" style="background:#f5f5dc;" title="بيج" onclick="updateDesign('color', 'beige', 'بيج', 0, this)"></div>
            <div class="color-circle" style="background:#000080;" title="كحلي" onclick="updateDesign('color', 'navy', 'كحلي', 100, this)"></div>
            <div class="color-circle" style="background:#000000;" title="أسود" onclick="updateDesign('color', 'black', 'أسود', 0, this)"></div>
            <div class="color-circle" style="background:#f8f8f8; border: 1px solid #ddd;" title="اوف وايت" onclick="updateDesign('color', 'ofwhite', 'اوف وايت', 0, this)"></div>
            <div class="color-circle" style="background:#8b4513;" title="بني" onclick="updateDesign('color', 'brown', 'بني', 50, this)"></div>
            <div class="color-circle" style="background:#808080;" title="رمادي" onclick="updateDesign('color', 'gray', 'رمادي', 0, this)"></div>
            <div class="color-circle" style="background:#800000;" title="مارون" onclick="updateDesign('color', 'maroon', 'مارون', 50, this)"></div>
            <div class="color-circle" style="background:#008000;" title="أخضر" onclick="updateDesign('color', 'green', 'أخضر', 50, this)"></div>
            <div class="color-circle" style="background:#ff0000;" title="أحمر" onclick="updateDesign('color', 'red', 'أحمر', 50, this)"></div>
            <div class="color-circle" style="background:#800080;" title="بنفسجي" onclick="updateDesign('color', 'purple', 'بنفسجي', 50, this)"></div>
            <div class="color-circle" style="background:#808080;" title="رمادي غامق" onclick="updateDesign('color', 'dark gray', 'رمادي غامق', 50, this)"></div>
            <div class="color-circle" style="background:#556B2F;" title=" زيتي" onclick="updateDesign('color', 'olive', ' زيتي', 50, this)"></div>
            <div class="color-circle" style="background:#00809b;" title="تركوازي" onclick="updateDesign('color', 'trkuaz', 'تركوازي ', 50, this)"></div>
        </div>

        <h2 class="section-title">3. المواصفات الفنية</h2>
        <div class="select-group">
            <label>نوع الخشب</label>
            <select onchange="updateDetails('wood', this.value, 500)">
                <option value="زان">خشب زان</option>
                <option value="بلوط">خشب بلوط</option>
                <option value="جوز">خشب جوز</option>
                <option value="سنديان">خشب سنديان</option>
                <option value="أرز">خشب أرز</option>
                <option value="الMDF">خشب MDF</option>
            </select>
        </div>

        <div class="select-group">
            <label>نوع القماش</label>
            <select onchange="updateDetails('fabric', this.value, 300)">
                <option value="مخمل">مخمل</option>
                <option value="جلد">جلد طبيعي</option>
                <option value="كتان">كتان</option>
                <option value="الشانيل">الشانيل</option>
                <option value="القطن">القطن</option>
                <option value="الشامواه">الشامواه</option>
                <option value="مايكروفايبر">مايكروفايبر</option>
            </select>
        </div>

        <div class="select-group">
            <label>نوع الإسفنج</label>
            <select onchange="updateDetails('foam', this.value, 200)">
                <option value="ضغط 40">إسفنج ضغط 40</option>
                <option value="ضغط 30">إسفنج ضغط 30</option>
                <option value="طبي">إسفنج طبي</option>
            </select>
        </div>

        <div class="select-group">
            <label>نوع الحشوة</label>
            <select onchange="updateDetails('filling', this.value, 150)">
                <option value="ريش ناعم">ريش ناعم</option>
                <option value="قطن">قطن</option>
                <option value="ديباج">ديباج</option>
            </select>
        </div>

        <h2 class="section-title">4. عدد المقاعد</h2>
        <div class="select-group">
            <input type="number" class="seats-input" value="3" min="1" max="11" onchange="updateDetails('seats', this.value, 400)">
        </div>

        <div class="select-group">
            <label for="custom_measurements_input" style="font-weight: bold;">القياسات المطلوبة (اختياري):</label>
            <textarea id="custom_measurements_input" placeholder="اكتب القياسات الخاصة هنا..." rows="3"></textarea>
        </div>

        <div class="checkout-btn-area">
            <button type="button" class="btn-final-checkout" onclick="addToCart()">
                <span>إضافة التصميم إلى السلة</span> <i class="fa-solid fa-cart-shopping"></i>
            </button>
        </div>
    </aside>
</main>

<div id="fallbackToast" class="fallback-toast">
</div>

<input type="hidden" id="h_model" value="modern">
<input type="hidden" id="h_color" value="beige">
<input type="hidden" id="h_wood" value="زان">
<input type="hidden" id="h_fabric" value="مخمل">
<input type="hidden" id="h_foam" value="ضغط 40">
<input type="hidden" id="h_filling" value="ريش ناعم">
<input type="hidden" id="h_seats" value="3">
<input type="hidden" id="h_price" value="2000">
<input type="hidden" id="custom_measurements" value="">

<?php include 'footer.php'; ?>

<script src="script.js"></script>
<script src="jscust.js"></script>
</body>
</html>