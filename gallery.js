document.addEventListener("DOMContentLoaded", function() {
    // تأثير تغيير الصورة عند مرور الماوس (Hover) في شبكة العرض
    const productImages = document.querySelectorAll('.product-img');

    productImages.forEach(img => {
        const originalSrc = img.src;
        const hoverSrc = img.getAttribute('data-hover');

        if(hoverSrc && hoverSrc !== originalSrc && !hoverSrc.includes('via.placeholder')) {
            img.parentElement.addEventListener('mouseenter', () => {
                img.src = hoverSrc;
            });
            img.parentElement.addEventListener('mouseleave', () => {
                img.src = originalSrc;
            });
        }
    });
});

// فتح النافذة المنبثقة الجانبية للمنتج وملء البيانات حقيقياً
function openProductDetails(product) {
    const modal = document.getElementById('productModal');
    
    // 1. تعبئة الاسم والوصف الكامل
    document.getElementById('modalTitle').innerText = product.name;
    document.getElementById('modalDesc').innerText = product.description; // يظهر النص كاملاً بدون قص
    
    // 2. تعبئة الصورة الرئيسية للمودال مع التأكد من المسار الصحيح
    const mainImg = document.getElementById('modalMainImg');
    const basePath = "jpg/";
    
    // التحقق من وجود الصورة الرئيسية
    if (product.main_image) {
        mainImg.src = basePath + product.main_image;
    } else {
        mainImg.src = "https://via.placeholder.com/400x300?text=No+Image";
    }
    
    // 3. بناء الصور المصغرة للتبديل بين الزوايا (الجانب، التفاصيل)
    const thumbsRow = document.getElementById('modalThumbs');
    thumbsRow.innerHTML = ''; // تنظيف الصور السابقة
    
    // تجميع الصور المتوفرة في مصفوفة
    let imagesArr = [];
    if(product.main_image) imagesArr.push(product.main_image);
    if(product.image2) imagesArr.push(product.image2);
    if(product.image3) imagesArr.push(product.image3);
    
    // توليد مربعات الصور الصغيرة
    imagesArr.forEach((imgName, index) => {
        let imgTag = document.createElement('img');
        imgTag.src = basePath + imgName;
        imgTag.alt = "زاوية " + (index + 1);
        
        // إعطاء ستايل نشط للصورة الأولى
        if(index === 0) imgTag.classList.add('active-thumb');
        
        // حدث الضغط لتبديل الصورة الكبيرة بسلاسة
        imgTag.addEventListener('click', function() {
            mainImg.src = this.src;
            document.querySelectorAll('.thumb-images-row img').forEach(t => t.classList.remove('active-thumb'));
            this.classList.add('active-thumb');
        });
        
        thumbsRow.appendChild(imgTag);
    });
    
    // 4. ضبط الأسعار والخصومات الحقيقية بالشيكل
    const priceBox = document.getElementById('modalPriceBox');
    let originalPrice = parseFloat(product.price);
    let discount = parseFloat(product.discount);
    
    if(discount > 0) {
        let finalPrice = originalPrice - (originalPrice * (discount / 100));
        priceBox.innerHTML = `
            <span style="font-size: 1.6rem; font-weight: bold; color: #bfa15f;">${finalPrice.toFixed(2)} شيكل</span>
            <span style="text-decoration: line-through; color: #94a3b8; margin-right: 12px; font-size: 1.1rem;">${originalPrice.toFixed(2)} شيكل</span>
            <span style="background: #e63946; color:white; padding: 3px 10px; border-radius: 20px; font-size: 0.85rem; margin-right: 10px; display: inline-block; vertical-align: middle;">خصم ${discount}%</span>
        `;
    } else {
        priceBox.innerHTML = `<span style="font-size: 1.6rem; font-weight: bold; color: #bfa15f;">${originalPrice.toFixed(2)} شيكل</span>`;
    }
    
    // 5. ربط زر إضافة السلة بالـ ID والكمية المطلوبة
    document.getElementById('modalCartBtn').onclick = function() {
        let qty = document.getElementById('modalQty').value;
        addToCart(product.id, qty);
    };

    // إظهار المودال
    modal.style.display = "block";
}

// إغلاق المودال الجانبي
function closeProductDetails() {
    document.getElementById('productModal').style.display = "none";
}

// إغلاق المودال عند الضغط في أي مكان خارجي
window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// دالة الإضافة للسلة عبر الـ Fetch API
function addToCart(productId, qty = 1) {
    fetch('cart_action2.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}&quantity=${qty}`
    })
    .then(response => response.text())
    .then(data => {
        alert("تم إضافة المنتج إلى السلة بنجاح! 🛒");
    })
    .catch(error => {
        console.error('Error:', error);
        alert("حدث خطأ أثناء الإضافة.");
    });
}