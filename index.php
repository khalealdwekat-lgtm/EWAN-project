<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}
include 'db.php'; 
include 'header.php'; 

// جلب كراسي الاسترخاء من قاعدة البيانات لعرضها في السلايدر التلقائي الثنائي بالرئيسية
$recliner_sql = "SELECT * FROM products WHERE category = 'recliner' ORDER BY id DESC";
$recliner_result = mysqli_query($conn, $recliner_sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EWAN | إيوان للمفروشات والكنب الفاخر</title>
    <link rel="icon" type="image/png" href="images/logo.png" sizes="32x32">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
    <style>
        .hero {
            background: linear-gradient(rgba(15, 23, 42, 0.15), rgba(15, 23, 42, 0.15)), url('images/hero-sofa.png') no-repeat center center/cover;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: flex-start; 
            position: relative;
            padding: 0 40px;
        }

        .hero-content {
            text-align: center; 
            max-width: 420px; 
            margin-right: 32%; 
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 5px;
            letter-spacing: 2px;
            color: #ffffff;
            text-shadow: 0 2px 12px rgba(0,0,0,0.7);
        }

        .hero-content h3 {
            font-size: 1.6rem;
            color: #bfa15f;
            margin-bottom: 15px;
            font-weight: bold;
            text-shadow: 0 2px 10px rgba(0,0,0,0.8);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.7;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.8);
        }

        .design-btn {
            background-color: #bfa15f;
            color: #fff;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 1.05rem;
            font-weight: bold;
            transition: 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
        .design-btn:hover {
            background-color: #a3854c;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
        }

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

        /* 🔴 ستايل الدائرة الحمراء العائمة الخاصة بالعروض */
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

        /* الخط الفاصل المخصص فوق العنوان */
        .section-divider {
            border: 0; 
            height: 1px; 
            background: #e2e8f0; 
            max-width: 1200px; 
            margin: 50px auto 30px auto;
        }

        /* 📦 ستايل السلايدر الثنائي لكراسي الاسترخاء */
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
            gap: 30px; 
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            direction: rtl;
        }

        .recliner-slider-track .product-card {
            display: flex !important;
            flex-direction: row !important; 
            flex: 0 0 calc(50% - 15px) !important; 
            max-width: calc(50% - 15px) !important;
            min-width: 450px; 
            height: 220px !important; 
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            overflow: hidden;
            box-sizing: border-box;
            position: relative;
        }

        .recliner-slider-track .product-image-wrapper {
            width: 45% !important; 
            height: 100% !important;
            position: relative;
            overflow: hidden;
        }

        .recliner-slider-track .product-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover !important; 
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        /* 🛠️ شارة الخصم الحمراء المستطيلة بحواف دائرية ناعمة تماماً مثل صورة الجالري المرفقة */
        .recliner-slider-track .discount-badge-red {
            position: absolute;
            top: 12px;
            right: 12px;
            background-color: #ef4444; 
            color: #ffffff;
            padding: 4px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: 'Cairo', sans-serif;
            border-radius: 8px; /* حواف دائرية ناعمة متطابقة */
            z-index: 10;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
        }

        .recliner-slider-track .product-info {
            width: 55% !important;
            padding: 18px 20px !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between; 
            text-align: right;
            box-sizing: border-box;
        }

        .recliner-slider-track .product-title {
            margin: 0 0 5px 0 !important;
            font-size: 1.15rem !important;
            font-weight: bold;
        }

        .recliner-slider-track .product-description {
            font-size: 0.9rem !important;
            color: #64748b;
            margin: 0 0 8px 0 !important;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* 🛠️ ستايل السطر السفلي (السعر + الأزرار الدائرية بجانبه) */
        .recliner-slider-track .product-footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .recliner-slider-track .product-price-row {
            font-size: 1.15rem !important;
            color: #bfa15f;
            font-weight: bold;
        }

        /* 🛠️ ستايل أزرار المفضلة والسلة الدائرية المدمجة بالأسفل */
        .recliner-slider-track .home-action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .recliner-slider-track .circle-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #f1f5f9;
            border: none;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #475569;
            font-size: 0.95rem;
        }
        
        .recliner-slider-track .circle-action-btn:hover {
            background-color: #bfa15f;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .recliner-slider-track .circle-action-btn.wishlist-btn:hover {
            background-color: #ef4444;
            color: #ffffff;
        }

        @media (max-width: 768px) {
            .recliner-slider-track .product-card {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                min-width: 100%;
                height: auto !important; 
                flex-direction: column !important; 
            }
            .recliner-slider-track .product-image-wrapper {
                width: 100% !important;
                height: 200px !important;
            }
            .recliner-slider-track .product-info {
                width: 100% !important;
                padding: 15px !important;
            }
        }
    </style>
</head>
<body>

    <a href="https://wa.me/970599000000" target="_blank" class="whatsapp-floating-btn" title="تواصل معنا عبر واتساب">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <a href="gallery.php?offers=1" class="floating-red-badge" title="اضغط لمشاهدة أقوى التنزيلات">
        <i class="fa-solid fa-percent"></i>
        <span>العروض</span>
    </a>

    <section class="hero">
        <div class="hero-content">
            <h1>EWAN</h1>
            <h3>مكان الجلوس الفخم قديماً</h3>
            <p>
                <span class="special-word">إيوان...</span> هنا يبدأ الإبداع في عالم الكنب
            </p>
            <a href="customizer.php" class="design-btn" style="text-decoration: none; display: inline-block; text-align: center;">ابدأ تصميم كنبك <i class="fa-solid fa-wand-magic-sparkles"></i></a>
        </div>
    </section>

    <section class="features-section">
        <div class="features-container">
            <div class="feature-box">
                <i class="fa-solid fa-couch"></i>
                <h4>صمم بطريقتك</h4>
                <p>اختر كل التفاصيل التي تناسب ذوقك الفني</p>
            </div>
            <div class="divider"></div>
            <div class="feature-box">
                <i class="fa-solid fa-swatchbook"></i>
                <h4>خامات عالية الجودة</h4>
                <p>أقمشة، أخشاب وإسفنج مختار بعناية فائقة</p>
            </div>
            <div class="divider"></div>
            <div class="feature-box">
                <i class="fa-solid fa-ruler-combined"></i>
                <h4>مقاسات تناسبك</h4>
                <p>صياغة المقاس المثالي المخصص لمساحة غرفتك</p>
            </div>
            <div class="divider"></div>
            <div class="feature-box">
                <i class="fa-solid fa-truck-fast"></i>
                <h4>توصيل وتركيب</h4>
                <p>نصلك أينما كنت مع تركيب احترافي آمن</p>
            </div>
        </div>
    </section>

    <section class="home-gallery-shortcut" style="padding: 60px 20px; max-width: 1300px; margin: 0 auto; text-align: right; direction: rtl;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="font-size: 2rem; color: #1e293b; margin: 0; font-family: 'Cairo', sans-serif;">من تصاميم معرض إيوان الفاخرة</h2>
            <a href="gallery.php" style="color: #bfa15f; text-decoration: none; font-weight: bold; font-size: 1.1rem;">عرض المعرض الكامل <i class="fas fa-arrow-left"></i></a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; margin-bottom: 50px;">
            
            <div style="position: relative; height: 280px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="images/p3.jpg" alt="كنب خارجي" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x250?text=Outdoor+Sofa'">
                <div style="position: absolute; bottom: 0; right: 0; left: 0; background: linear-gradient(transparent, rgba(15,23,42,0.95)); padding: 20px; color: white;">
                    <h3>جلسات وكنب للشرفات الخارجية</h3>
                    <p>مقاومة للعوامل الجوية بأحدث التصاميم العصرية المتينة.</p>
                    <a href="gallery.php?cat=outdoor" style="background-color: #bfa15f; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 0.9rem; margin-top: 5px;">تصفح المجموعة</a>
                </div>
            </div>

            <div style="position: relative; height: 280px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <img src="images/p4.jpg" alt="مخدات كنب" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/400x250?text=Pillows'">
                <div style="position: absolute; bottom: 0; right: 0; left: 0; background: linear-gradient(transparent, rgba(15,23,42,0.95)); padding: 20px; color: white;">
                    <h3>مخدات وإكسسوارات كنب فخمة</h3>
                    <p>لمسات مريحة ومكملة لأناقة منزلك المتميز بألوان متناسقة.</p>
                    <a href="gallery.php?cat=pillows" style="background-color: #bfa15f; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; font-size: 0.9rem; margin-top: 5px;">شاهد المزيد</a>
                </div>
            </div>

        </div>
    </section>

    <hr class="section-divider">

    <h2 style="font-family: 'Cairo', sans-serif; font-size: 1.8rem; color: #1e293b; text-align: center; max-width: 1300px; margin: 0 auto 30px auto;">
        كراسي الاسترخاء الفاخرة
    </h2>

    <section class="recliner-slider-container">
        <div class="recliner-slider-wrapper">
            <div class="recliner-slider-track" id="reclinerTrack">
                <?php
                if (mysqli_num_rows($recliner_result) > 0) {
                    mysqli_data_seek($recliner_result, 0); 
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
                                    <span class="discount-badge-red">خصم <?php echo intval($r_discount); ?>%</span>
                                <?php endif; ?>
                                
                                <a href="product-details2.php?id=<?php echo $rec_product['id']; ?>">
                                    <img src="<?php echo $r_main_img_path; ?>" 
                                         data-hover="<?php echo $r_hover_img_path; ?>" 
                                         class="product-img" 
                                         alt="<?php echo htmlspecialchars($rec_product['name']); ?>">
                                </a>
                            </div>

                            <div class="product-info">
                                <div>
                                    <h3 class="product-title">
                                        <a href="product-details2.php?id=<?php echo $rec_product['id']; ?>" style="text-decoration: none; color: #333;">
                                            <?php echo htmlspecialchars($rec_product['name']); ?>
                                        </a>
                                    </h3>
                                    
                                    <p class="product-description">
                                        <?php echo htmlspecialchars($rec_product['description']); ?>
                                    </p>
                                </div>
                                
                                <div class="product-footer-row">
                                    <div class="product-price-row">
                                        <?php echo number_format($r_final_price, 2); ?> شيكل
                                    </div>

                                    <div class="home-action-buttons">
                                        <button type="button" class="circle-action-btn wishlist-btn" onclick="fetch('cart_action2.php?action=add_to_wishlist_get&id=<?php echo $rec_product['id']; ?>').then(() => { if(typeof showSuccessToast === 'function') { showSuccessToast('تم حفظ المنتج في المفضلة! ❤️'); } else { alert('تم الحفظ في المفضلة!'); } })" title="إضافة للمفضلة">
                                            <i class="fas fa-heart"></i>
                                        </button>

                                        <button type="button" class="circle-action-btn" onclick="fetch('cart_action2.php?action=add_standard&id=<?php echo $rec_product['id']; ?>&ajax=1').then(res => res.json()).then(data => { if(data.status === 'success') { document.getElementById('cart-count').innerText = data.cart_count; if(typeof showSuccessToast === 'function') { showSuccessToast('تمت إضافة المنتج للسلة بنجاح! 🛒'); } } })" title="إضافة للسلة">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </div>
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

    <?php include 'footer.php'; ?>
    
    <script>
        const reclinerTrack = document.getElementById('reclinerTrack');
        let reclinerOffset = 0;
        if(reclinerTrack && reclinerTrack.children.length > 0) {
            setInterval(() => {
                const cardWidth = reclinerTrack.children[0].offsetWidth + 30; 
                const maxScroll = reclinerTrack.scrollWidth - reclinerTrack.parentElement.offsetWidth;
                
                reclinerOffset += (cardWidth * 2); 
                if(reclinerOffset > maxScroll + 10) {
                    reclinerOffset = 0; 
                }
                reclinerTrack.style.transform = `translateX(${reclinerOffset}px)`;
            }, 4000);
        }
        
        document.querySelectorAll('.product-img').forEach(img => {
            const originalSrc = img.src;
            const hoverSrc = img.getAttribute('data-hover');
            img.addEventListener('mouseenter', () => { if(hoverSrc) img.src = hoverSrc; });
            img.addEventListener('mouseleave', () => { img.src = originalSrc; });
        });
    </script>
    <script src="script.js"></script>
    
</body>
</html>