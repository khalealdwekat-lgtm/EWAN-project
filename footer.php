<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>  
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>  
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>  

<style>  
.reviews-section {  
    padding: 50px 20px;  
    background: #f9f9f9;  
    color: #000;
    direction: rtl;
} 

.reviews-section h2 {
    text-align: center;
    margin-bottom: 10px; /* تقليل المسافة لتناسب الخط */
    font-family: 'Cairo', sans-serif;
}

/* --- تصميم الخط الجمالي المتحرك تحت العنوان --- */
.title-divider {
    position: relative;
    width: 100px;
    height: 3px;
    background: #e2e8f0; /* لون الخط الثابت الخلفي */
    margin: 0 auto 35px auto;
    border-radius: 2px;
    overflow: hidden;
}

.title-divider::after {
    content: '';
    position: absolute;
    left: -50%;
    top: 0;
    width: 50px;
    height: 100%;
    background: #bfa15f; /* اللون الذهبي الخاص بإيوان */
    border-radius: 2px;
    animation: moveLine 3s linear infinite; /* حركة ذهاب وإياب مستمرة */
}

@keyframes moveLine {
    0% { left: -50%; }
    100% { left: 100%; }
}
/* ------------------------------------------- */

.reviews-slider {
    max-width: 1200px;
    margin: auto;
    display: block; 
}

.review-card-item {
    padding: 10px; 
    box-sizing: border-box;
}

.review-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
    text-align: center;
    border-top: 4px solid #bfa15f;
    min-height: 180px; 
    display: flex !important;
    flex-direction: column;
    justify-content: space-between;
}

.review-card p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 15px;
}

.review-card h4 {
    color: #bfa15f;
    margin: 10px 0 5px 0;
}

.star-btn {
    position: fixed;
    bottom: 150px;
    left: 20px;
    background: #bfa15f;
    color: #fff;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    z-index: 1000;
}

.slick-dots li button:before {
    font-size: 12px;
    color: #bfa15f;
}
.slick-dots li.slick-active button:before {
    color: #1e293b;
}
</style>

<a href="add_review.php" class="star-btn">  
    <i class="fa fa-star"></i>  
</a>  

<div class="reviews-section">  
    <h2>آراء عملائنا</h2>  
    <div class="title-divider"></div>

    <div class="reviews-slider">  
    <?php  
    $result = mysqli_query($conn, "SELECT * FROM reviews WHERE is_approved=1 ORDER BY id DESC LIMIT 6");  

    while($row = mysqli_fetch_assoc($result)){  
    ?>  
        <div class="review-card-item">
            <div class="review-card">  
                <p>"<?php echo htmlspecialchars($row['review_text']); ?>"</p>  
                <div>
                    <h4><?php echo htmlspecialchars($row['customer_name']); ?></h4>  
                    <div style="color:#FFD700; font-size:18px;">  
                        <?php echo str_repeat("★", $row['rating']); ?>  
                    </div>  
                </div>
            </div>  
        </div>
    <?php } ?>  
    </div>
</div>  

<script type="text/javascript">  
var checkSlick = setInterval(function() {  
    if (typeof jQuery !== 'undefined' && $.fn.slick) {  
        clearInterval(checkSlick);  

        $('.reviews-slider').slick({  
            rtl: true,  
            dots: true,  
            infinite: true,  
            speed: 600,            // سرعة التحول بين الكروت (ناعم وسلس)
            slidesToShow: 3,  
            slidesToScroll: 1,  
            autoplay: true,        // تفعيل التبديل التلقائي ليعمل لوحده
            autoplaySpeed: 2500,  // ينتقل للكرت التالي تلقائياً كل ثانيتين ونصف دون توقف
            pauseOnHover: false,   // يضمن عدم توقف السلايدر حتى لو وقف الماوس فوق الكرت
            arrows: false,  

            responsive: [  
                {  
                    breakpoint: 992,  
                    settings: {  
                        slidesToShow: 2  
                    }  
                },  
                {  
                    breakpoint: 600,  
                    settings: {  
                        slidesToShow: 1  
                    }  
                }  
            ]  
        });  
    }
}, 100);
</script>
<section class="footer-brands">  
    <div class="brands-wrapper">  
        <h3 class="brands-title">ماركاتنا | Our Brands</h3>  
        <div class="brands-slider">  
            <div class="brand-logo"><img src="images/brand1.jpg" alt="Brand 1"></div>  
            <div class="brand-logo"><img src="images/brand2.jpg" alt="Brand 2"></div>  
            <div class="brand-logo"><img src="images/brand3.jpg" alt="Brand 3"></div>  
            <div class="brand-logo"><img src="images/brand4.jpg" alt="Brand 4"></div>  
          
        </div>  
    </div>  
</section>  <footer class="main-footer">  
    <div class="footer-newsletter">  
        <div class="newsletter-content">  
            <h3>اشترك اليوم لتتعرف أولاً على مبيعاتنا</h3>  
            <div class="subscribe-box">  
                <input type="email" placeholder="أدخل بريدك الإلكتروني">  
                <button>اشترك</button>  
            </div>  
        </div>  
    </div>  <div class="footer-main-content">  
    <div class="footer-col">
            <h4>اتصل بنا</h4>
            <p>📞 920002540</p>
            <p>📍 نابلس - شارع روجيب</p>
            <p>🕒 9 صباحاً - 11 مساءً</p>
       
        <div class="authorized-store"><img src="images/L1.jpeg" alt="Authorized Store"></div>  
    </div>  

    <div class="footer-col">  
        <h4>خدمة الزبائن</h4>  
        <ul>  
            <li><a href="help.php">مركز المساعدة</a></li>  
            <li><a href="policy.php">سياسة الإرجاع والاستبدال</a></li>  
            <li><a href="about.php">من نحن</a></li>  
            <li><a href="term.php">الشروط والاحكام</a></li>  
        </ul>  
    </div>  

    <div class="footer-col">  
        <h4>خدماتنا</h4>  
        <ul>  
            <li><a href="customizer.php">تصميم داخلي</a></li>  
            <li><a href="terms.php">السياسة والخصوصية</a></li>  
            <li><a href="gallery.php">كنب</a></li>  
            <li><a href="contant_services.php">طلب صيانة</a></li>  
        </ul>  
    </div>  

    <div class="footer-col">  
        <h4>عن إيوان</h4>  
        <p>إيوان للأثاث - نابلس. الفخامة والجودة في عالم الأثاث المنزلي والمكتبي.</p>  
        <div class="social-links">  
            <a href="#"><i class="fab fa-instagram"></i></a>  
            <a href="#"><i class="fab fa-facebook"></i></a>  
            <a href="#"><i class="fab fa-tiktok"></i></a>  
            <a href="#"><i class="fab fa-snapchat"></i></a>  
        </div>  
    </div>  
</div>  

<div class="footer-bottom">  
    <div class="payment-methods">  
        <i class="fab fa-cc-visa"></i>  
        <i class="fab fa-cc-mastercard"></i>  
        <i class="fab fa-apple-pay"></i>  
        <span>دفع نقدي عند الاستلام</span>  
    </div>  
    <div class="created"> created by <span>Eng.Alaa and Eng.Diala</span> | all rights reserve </div>  
</div>

</footer> 