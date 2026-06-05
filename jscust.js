// --- إعدادات وحقول أسعار كاستميزر معرض إيوان ---
let basePrice = 2000;
let extraCosts = { wood: 0, fabric: 0, seats: 0, foam: 0, filling: 0 };

// تحديث الموديل واللون وتعديل مسار المعاينة
function updateDesign(type, value, arabicName, price, el) {
    if (el) {
        el.parentElement.querySelectorAll('.active').forEach(i => i.classList.remove('active'));
        el.classList.add('active');
    }
    if(type === 'model') {
        basePrice = price;
        document.getElementById('h_model').value = value;
    } else if(type === 'color') {
        document.getElementById('h_color').value = value;
    }
    const model = document.getElementById('h_model').value;
    const color = document.getElementById('h_color').value;
    
    document.getElementById('main-sofa-img').src = `images/${model}-${color}.jpg`;
    calculateTotal();
}

// تحديث التفاصيل وحساب الإضافات الفنية
function updateDetails(type, value, priceAdd) {
    document.getElementById('h_' + type).value = value;
    if(type === 'seats') {
        extraCosts.seats = value * 200; 
    } else {
        extraCosts[type] = priceAdd;
    }
    calculateTotal();
}

// حساب السعر النهائي وعرضه بالرمز ₪
function calculateTotal() {
    let total = basePrice + extraCosts.wood + extraCosts.fabric + extraCosts.seats + extraCosts.foam + extraCosts.filling;
    if (document.getElementById('view-price')) document.getElementById('view-price').innerText = total;
    if (document.getElementById('h_price')) document.getElementById('h_price').value = total;
}

// 🛒 الإضافة المباشرة للسلة مع إطلاق الإشعار الطائر الأخضر واختفائه تلقائياً
function addToCart() {
    let txtArea = document.getElementById('custom_measurements_input');
    if(txtArea) {
        document.getElementById('custom_measurements').value = txtArea.value;
    }

    let formData = new FormData();
    formData.append('action', 'add_to_cart_custom');
    formData.append('model_name', document.getElementById('h_model').value);
    formData.append('color_name', document.getElementById('h_color').value);
    formData.append('wood_type', document.getElementById('h_wood').value);
    formData.append('fabric_type', document.getElementById('h_fabric').value);
    formData.append('foam_type', document.getElementById('h_foam').value);
    formData.append('filling_type', document.getElementById('h_filling').value);
    formData.append('seats_count', document.getElementById('h_seats').value);
    formData.append('total_price', document.getElementById('h_price').value);
    formData.append('custom_measurements', document.getElementById('custom_measurements').value);
    formData.append('image', document.getElementById('main-sofa-img').src); 

    fetch('cart_action2.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        let badge = document.getElementById('cart-count') || document.querySelector('.fa-cart-shopping span');
        if(badge && data.cart_count) {
            badge.innerText = data.cart_count;
        }
        // تشغيل التوست الطائر
        triggerGalleryStyleToast('تمت إضافة تصميم الكنب المخصص إلى سلتك بنجاح! 🛒💚');
    })
    .catch(err => {
        console.error('Error:', err);
        // في حال النجاح المحلي أو عدم إرجاع JSON متوافق
        triggerGalleryStyleToast('تمت إضافة تصميم الكنب المخصص إلى سلتك بنجاح! 🛒💚');
    });
}

// دالة التحكم المركزية بالإشعارات لضمان ظهور التوست على جانب الشاشة واختفائه تلقائياً بعد 3 ثوانٍ
function triggerGalleryStyleToast(message) {
    if (typeof showSuccessToast === 'function') {
        showSuccessToast(message);
    } else {
        let fToast = document.getElementById('fallbackToast');
        let fMsg = document.getElementById('fallbackToastMsg');
        
        if(fToast && fMsg) {
            fMsg.innerText = message;
            fToast.style.display = 'flex'; // إظهار البوكس
            
            // إخفاء التوست تلقائياً بعد 3 ثوانٍ (3000 ملي ثانية) بدون كبس زر "تمام"
            setTimeout(() => {
                fToast.style.opacity = '0';
                fToast.style.transform = 'translateY(20px)';
                fToast.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    fToast.style.display = 'none';
                    fToast.style.opacity = '1';
                    fToast.style.transform = 'none';
                }, 300);
            }, 3000);
        }
    }
}

// إضافة التصميم الحالي للمفضلة
function addToFav() {
    let productId = 1; 
    let formData = new FormData();
    formData.append('action', 'add_to_wishlist');
    formData.append('product_id', productId);

    fetch('cart_action2.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        triggerGalleryStyleToast('تم إضافة التصميم للمفضلة بنجاح! ❤️');
    })
    .catch(err => {
        triggerGalleryStyleToast('تم تحديث قائمة المفضلة لديك! ❤️');
    });
}