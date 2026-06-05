<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// تضمين ملفات الإعدادات وقاعدة البيانات والهيدر للموقع
include 'db.php'; 
include 'config.php';
include 'header.php';

// استقبال ID المنتج بأمان وتجنب الـ SQL Injection
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$select_product = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$product_id'") or die('Query failed');
$fetch_product = mysqli_fetch_assoc($select_product);

// التحقق في حال لم يوجد منتج بهذا الـ ID
if (!$fetch_product) {
    echo "<div style='text-align:center; padding:50px; font-family:Cairo,sans-serif;'><h2>عذراً، المنتج غير موجود أو تم حذفه!</h2><a href='gallery.php'>العودة للمعرض</a></div>";
    include 'footer.php';
    exit;
}

// جلب القسم الخاص بالمنتج الحالي لإعطائه ستايل نشط (Active) في بوكس الخيارات
$cat_slug = $fetch_product['category'];

$product_name = htmlspecialchars($fetch_product['name']);
$product_price = number_format($fetch_product['price'], 2);
$image_path = "images/" . $fetch_product['main_image'];

// تجهيز مسميات الأقسام ديناميكياً لشريط التنقل
$cat_name = "قسم المنتجات";
if ($cat_slug == 'modern') { $cat_name = "كنب مودرن"; }
elseif ($cat_slug == 'corner') { $cat_name = "كنب زاوية"; }
elseif ($cat_slug == 'sofa_set') { $cat_name = "طقم كنب"; }
elseif ($cat_slug == 'recliner') { $cat_name = "كرسي استرخاء"; }
elseif ($cat_slug == 'outdoor') { $cat_name = "الخارجية"; }
elseif ($cat_slug == 'pillows') { $cat_name = "إكسسوارات الكنب"; }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product_name; ?> - معرض إيوان</title>
    <style>
        .product-page-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            font-family: 'Cairo', sans-serif;
        }

        /* بوكس خيارات الأقسام العلوي التفاعلي */
        .categories-filter-box {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            background: #ffffff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }
        .cat-filter-btn {
            padding: 8px 18px;
            background: #f8fafc;
            color: #475569;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: bold;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .cat-filter-btn:hover {
            background: #cfa15a;
            color: white;
            border-color: #cfa15a;
        }
        .cat-filter-btn.active {
            background: #1e293b;
            color: white;
            border-color: #1e293b;
        }

        /* ستايل شريط مسار التنقل */
        .breadcrumb-trail {
            font-size: 0.9rem;
            color: #475569;
            margin-bottom: 25px;
            background: #f8fafc;
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .breadcrumb-trail a {
            color: #cfa15a;
            text-decoration: none;
            font-weight: bold;
        }
        .breadcrumb-trail span {
            color: #94a3b8;
            margin: 0 10px;
        }

        /* ستايل عرض المنتج */
        .product-view-flex {
            display: flex;
            gap: 40px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .product-gallery-side {
            flex: 1;
            max-width: 500px;
            position: relative;
        }
        .product-gallery-side img.main-display-img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: src 0.3s ease;
        }
        
        /* ستايل شريط الصور المصغرة المضافة حديثاً */
        .thumbnails-container {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            justify-content: flex-start;
        }
        .thumb-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            border: 2px solid transparent;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }
        .thumb-img:hover, .thumb-img.active-thumb {
            border-color: #cfa15a;
            transform: scale(1.05);
        }
        
        .image-top-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 10px;
            z-index: 10;
        }
        .action-circle-btn {
            background: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            color: #333;
            text-decoration: none;
            transition: 0.2s;
            position: relative;
        }
        .action-circle-btn:hover { transform: scale(1.05); }
        
        .share-dropdown {
            display: none;
            position: absolute;
            top: 45px;
            right: 0;
            background: white;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 160px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .share-dropdown a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            color: #333;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .share-dropdown a:hover { background: #f8fafc; }

        .product-details-side {
            flex: 1;
            text-align: right;
        }
        .product-details-side h1 {
            font-size: 2.2rem;
            color: #1e293b;
            margin: 0 0 10px 0;
        }
        .product-details-side .price-tag {
            font-size: 1.7rem;
            color: #b08968;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        /* ستايل شارة حالة توفر المنتج الذكية (نقطة خضراء / حمراء) */
        .availability-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            font-weight: bold;
            margin-bottom: 20px;
            padding: 4px 12px;
            border-radius: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }
        .status-dot.available {
            background-color: #22c55e;
            box-shadow: 0 0 8px #22c55e;
        }
        .status-dot.unavailable {
            background-color: #ef4444;
            box-shadow: 0 0 8px #ef4444;
        }
        
        .quantity-control-wrapper {
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .quantity-control-wrapper label {
            font-weight: bold;
            color: #475569;
        }
        .qty-picker {
            display: flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            width: 130px;
        }
        .qty-picker button {
            background: #f1f5f9;
            border: none;
            width: 40px;
            height: 38px;
            font-size: 1.2rem;
            cursor: pointer;
            font-weight: bold;
        }
        .qty-picker button:hover { background: #e2e8f0; }
        .qty-picker input {
            width: 50px;
            text-align: center;
            border: none;
            font-size: 1.1rem;
            font-weight: bold;
            outline: none;
        }

        /* ستايل حقل الوصف المخرج حديثاً أسفل البوكس وبمظهر مستقل فخم */
        .product-description-outside-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-top: 25px;
            text-align: right;
        }
        .desc-text {
            color: #475569;
            line-height: 1.8;
            font-size: 0.95rem;
        }
        
        .action-buttons-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        .btn-action-submit {
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            flex: 1;
            font-family: 'Cairo', sans-serif;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
        }

        /* ستايل قسم إكسسوارات الكنب التفاعلي */
        .accessories-section {
            margin-top: 40px;
            text-align: right;
        }
        .accessories-title {
            font-size: 1.3rem;
            color: #1e293b;
            margin-bottom: 18px;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
            font-weight: bold;
        }
        .accessories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .accessory-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            text-align: center;
            transition: transform 0.3s;
        }
        .accessory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .accessory-card a.acc-link {
            text-decoration: none;
            display: block;
        }
        .accessory-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .accessory-card h5 {
            font-size: 1rem;
            color: #1e293b;
            margin: 10px 0 5px 0;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .accessory-card .acc-price {
            color: #cfa15a;
            font-weight: bold;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }
        .accessory-card .acc-btn {
            display: block;
            background: #1e293b;
            color: white;
            text-decoration: none;
            padding: 8px;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: background 0.2s;
        }
        .accessory-card .acc-btn:hover {
            background: #cfa15a;
        }
    </style>
</head>
<body>

<div class="product-page-container">
    
    <div class="categories-filter-box">
        <a href="gallery.php" class="cat-filter-btn">كل المنتجات</a>
        <a href="gallery.php?cat=modern" class="cat-filter-btn <?php echo ($cat_slug == 'modern') ? 'active' : ''; ?>">كنب مودرن</a>
        <a href="gallery.php?cat=corner" class="cat-filter-btn <?php echo ($cat_slug == 'corner') ? 'active' : ''; ?>">كنب زاوية</a>
        <a href="gallery.php?cat=sofa_set" class="cat-filter-btn <?php echo ($cat_slug == 'sofa_set') ? 'active' : ''; ?>">طقم كنب</a>
        <a href="gallery.php?cat=recliner" class="cat-filter-btn <?php echo ($cat_slug == 'recliner') ? 'active' : ''; ?>">كرسي استرخاء</a>
        <a href="gallery.php?cat=outdoor" class="cat-filter-btn <?php echo ($cat_slug == 'outdoor') ? 'active' : ''; ?>">الخارجية</a>
        <a href="gallery.php?cat=pillows" class="cat-filter-btn <?php echo ($cat_slug == 'pillows') ? 'active' : ''; ?>">إكسسوارات الكنب</a>
    </div>
    
    <div class="breadcrumb-trail">
        <a href="index.php">الرئيسية</a>
        <span><i class="fa-solid fa-chevron-left" style="font-size: 10px;"></i></span>
        <a href="gallery.php">كل المنتجات</a>
        <span><i class="fa-solid fa-chevron-left" style="font-size: 10px;"></i></span>
        <a href="gallery.php?cat=<?php echo $cat_slug; ?>"><?php echo $cat_name; ?></a>
        <span><i class="fa-solid fa-chevron-left" style="font-size: 10px;"></i></span>
        <strong style="color: #1e293b;"><?php echo $product_name; ?></strong>
    </div>

    <div class="product-view-flex">
        <div class="product-gallery-side">
            <div class="image-top-actions">
                <button onclick="ajaxAction('cart_action2.php?action=add_to_wishlist_get&id=<?php echo $product_id; ?>', 'تمت إضافة المنتج للمفضلة بنجاح! ❤️')" class="action-circle-btn" title="إضافة للمفضلة">
                    <i class="fa-solid fa-heart" style="color: #dc3545; font-size: 1.2rem;"></i>
                </button>
                
                <button class="action-circle-btn" onclick="toggleShareMenu()" title="مشاركة المنتج">
                    <i class="fa-solid fa-share-nodes" style="color: #333; font-size: 1.2rem;"></i>
                    <div class="share-dropdown" id="shareMenu">
                        <a href="<?php echo $image_path; ?>" download="<?php echo $product_name; ?>.jpg" id="downloadImageLink">
                            <i class="fa-solid fa-download" style="color: #0284c7;"></i> تنزيل الصورة
                        </a>
                        <?php 
                            $whatsapp_text = urlencode("مرحباً معرض إيوان، أود الاستفسار عن كنب: " . $product_name . " بسعر: " . $product_price . " شيكل. رابط المنتج: " . (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
                        ?>
                        <a href="https://api.whatsapp.com/send?text=<?php echo $whatsapp_text; ?>" target="_blank">
                            <i class="fa-brands fa-whatsapp" style="color: #22c55e; font-size: 1.2rem;"></i> مشاركة واتساب
                        </a>
                    </div>
                </button>
            </div>
            
            <img src="<?php echo $image_path; ?>" alt="<?php echo $product_name; ?>" class="main-display-img" id="mainProductImg">
            
           <div class="thumbnails-container">
                <img src="<?php echo $image_path; ?>" class="thumb-img active-thumb" onclick="updateMainImage(this)">
                
                <?php if(!empty($fetch_product['image2']) && $fetch_product['image2'] !== 'NULL'): ?>
                    <img src="images/<?php echo $fetch_product['image2']; ?>" class="thumb-img" onclick="updateMainImage(this)">
                <?php endif; ?>
                
                <?php if(!empty($fetch_product['image3']) && $fetch_product['image3'] !== 'NULL'): ?>
                    <img src="images/<?php echo $fetch_product['image3']; ?>" class="thumb-img" onclick="updateMainImage(this)">
                <?php endif; ?>
            </div>
        </div>
        
        <div class="product-details-side">
            <h1><?php echo $product_name; ?></h1>
            <div class="price-tag"><?php echo $product_price; ?> شيكل</div>
            
            <div class="availability-status">
                <?php 
                if (isset($fetch_product['availability']) && $fetch_product['availability'] == '0') {
                    echo '<span class="status-dot unavailable"></span> <span style="color: #ef4444;">غير متوفر حالياً</span>';
                } else {
                    echo '<span class="status-dot available"></span> <span style="color: #22c55e;">متوفر في المعرض</span>';
                }
                ?>
            </div>
            
            <div class="quantity-control-wrapper">
                <label>الكمية المطلوبة:</label>
                <div class="qty-picker">
                    <button type="button" onclick="changeQty(-1)">-</button>
                    <input type="text" id="displayQty" value="1" readonly>
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
            </div>
            
            <div class="action-buttons-group">
                <button onclick="handleCartAction('add_standard')" class="btn-action-submit" style="background: #1e293b;">
                    إضافة إلى السلة <i class="fa-solid fa-cart-plus"></i>
                </button>
                <button onclick="handleCartAction('buy_now')" class="btn-action-submit" style="background: #cfa15a;">
                    اشتري الآن الفوري <i class="fa-solid fa-bag-shopping"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="accessories-section">
        <div class="accessories-title">إكسسوارات كنب مقترحة لكِ:</div>
        <div class="accessories-grid">
            <?php
            // جلب منتجات قسم pillows مع استثناء المفتوح حالياً وعرض 4 إكسسوارات
            $select_acc = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'pillows' AND id != '$product_id' LIMIT 4") or die('Accessories query failed');
            if (mysqli_num_rows($select_acc) > 0) {
                while ($fetch_acc = mysqli_fetch_assoc($select_acc)) {
                    $acc_id = $fetch_acc['id'];
                    $acc_name = htmlspecialchars($fetch_acc['name']);
                    $acc_price = number_format($fetch_acc['price'], 2);
                    $acc_img = "images/" . $fetch_acc['main_image'];
            ?>
                    <div class="accessory-card">
                        <a href="product-details.php?id=<?php echo $acc_id; ?>" class="acc-link">
                            <img src="<?php echo $acc_img; ?>" alt="<?php echo $acc_name; ?>">
                            <h5><?php echo $acc_name; ?></h5>
                            <div class="acc-price"><?php echo $acc_price; ?> شيكل</div>
                        </a>
                        <a href="product-details2.php?id=<?php echo $acc_id; ?>" class="acc-btn">عرض التفاصيل</a>
                    </div>
            <?php
                }
            } else {
                echo "<p style='color:#94a3b8; font-size:0.95rem; grid-column: 1/-1;'>لا توجد إكسسوارات متاحة حالياً في المعرض.</p>";
            }
            ?>
        </div>
    </div>

    <div class="product-description-outside-box">
        <div class="desc-text">
            <h4 style="margin-bottom: 12px; color: #1e293b; font-size: 1.25rem; font-family: 'Cairo', sans-serif; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">وصف وتفاصيل المنتج الفاخر:</h4>
            <p style="font-size: 0.95rem; color: #475569;"><?php echo nl2br(htmlspecialchars($fetch_product['description'])); ?></p>
        </div>
    </div>

</div>

<script>
function updateMainImage(thumbnailElement) {
    var mainImg = document.getElementById('mainProductImg');
    var downloadLink = document.getElementById('downloadImageLink');
    
    mainImg.src = thumbnailElement.src;
    downloadLink.href = thumbnailElement.src;
    
    var thumbs = document.getElementsByClassName('thumb-img');
    for (var i = 0; i < thumbs.length; i++) {
        thumbs[i].classList.remove('active-thumb');
    }
    thumbnailElement.classList.add('active-thumb');
}

function toggleShareMenu() {
    var menu = document.getElementById('shareMenu');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
}

window.onclick = function(event) {
    if (!event.target.matches('.action-circle-btn') && !event.target.matches('.fa-share-nodes')) {
        var dropdowns = document.getElementsByClassName("share-dropdown");
        for (var i = 0; i < dropdowns.length; i++) {
            dropdowns[i].style.display = "none";
        }
    }
}

function changeQty(amount) {
    var qtyInput = document.getElementById('displayQty');
    var currentQty = parseInt(qtyInput.value);
    var newQty = currentQty + amount;
    if (newQty >= 1) { qtyInput.value = newQty; }
}

function ajaxAction(url, successMessage) {
    fetch(url)
    .then(response => {
        if(typeof showSuccessToast === "function") {
            showSuccessToast(successMessage);
        } else {
            alert(successMessage);
        }
    })
    .catch(error => console.error('Error:', error));
}

function handleCartAction(type) {
    var qty = document.getElementById('displayQty').value;
    var productId = "<?php echo $product_id; ?>";
    
    if(type === 'add_standard') {
        ajaxAction("cart_action2.php?action=add_standard&id=" + productId + "&quantity=" + qty, "تمت إضافة المنتج إلى السلة بنجاح! 🛒");
    } else if(type === 'buy_now') {
        window.location.href = "cart_action2.php?action=add_standard&id=" + productId + "&quantity=" + qty + "&checkout=true";
    }
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>