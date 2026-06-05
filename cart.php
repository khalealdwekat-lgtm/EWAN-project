<?php 
include 'db.php'; 
include 'header.php'; 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة المشتريات | معرض إيوان</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-page-container { display: flex; max-width: 1200px; margin: 10px auto 30px auto; gap: 20px; padding: 0 15px; font-family: 'Cairo', sans-serif; }
        .cart-items-section { flex: 2; display: flex; flex-direction: column; gap: 15px; }
        
        /* شريط التحكم بالتحديد */
        .select-all-bar { display: flex; align-items: center; background: #f9f9f9; padding: 12px 15px; border-radius: 8px; border: 1px solid #eee; font-weight: bold; font-size: 0.95rem; color: #444; }
        .select-all-bar input[type="checkbox"] { margin-left: 10px; transform: scale(1.2); cursor: pointer; }

        .cart-item-card { display: flex; background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 15px; align-items: center; justify-content: space-between; box-shadow: 0 2px 5px rgba(0,0,0,0.02); position: relative; }
        .cart-item-left-side { display: flex; align-items: center; gap: 12px; }
        
        /* مربعات التحديد للمنتجات */
        .item-checkbox { transform: scale(1.3); cursor: pointer; }

        .cart-item-details { display: flex; align-items: center; gap: 15px; }
        .cart-item-img { width: 100px; height: 100px; object-fit: cover; border-radius: 6px; border: 1px solid #f0f0f0; }
        .item-title { font-size: 1.1rem; font-weight: bold; color: #333; margin: 0 0 5px 0; }
        .item-meta { font-size: 0.85rem; color: #777; margin: 0; }
        .cart-item-actions { text-align: left; }
        
        /* أسعار المنتجات وإشارات الخ5صم */
        .price-wrapper { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; }
        .item-price { font-size: 1.1rem; color: #cfa15a; font-weight: bold; }
        .item-old-price { font-size: 0.9rem; color: #999; text-decoration: line-through; }
        .discount-badge { background: #e74c3c; color: #fff; font-size: 0.75rem; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-top: 2px; }

        .btn-delete-item { background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 0.9rem; margin-top: 10px; display: inline-block; }
        
        .cart-summary-sidebar { flex: 1; background: #fdfdfd; border: 1px solid #e0e0e0; border-radius: 8px; padding: 20px; height: fit-content; position: sticky; top: 20px; }
        .summary-title { font-size: 1.3rem; font-weight: bold; margin-bottom: 20px; border-bottom: 2px solid #cfa15a; padding-bottom: 8px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 1rem; color: #555; }
        .summary-total { font-size: 1.4rem; font-weight: bold; color: #333; border-top: 1px dashed #ccc; padding-top: 15px; margin-top: 15px; }
        
        .checkout-form-group { margin-top: 15px; display: flex; flex-direction: column; gap: 5px; }
        .checkout-form-group label { font-size: 0.9rem; color: #444; font-weight: bold; }
        .checkout-form-group input, .checkout-form-group textarea, .checkout-form-group select { padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Cairo'; font-size: 0.95rem; }
        
        .btn-submit-order { background: #cfa15a; color: #fff; border: none; width: 100%; padding: 12px; border-radius: 6px; font-size: 1.1rem; cursor: pointer; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .btn-submit-order:hover { background: #b08442; }
        .btn-continue-shopping { display: block; text-align: center; text-decoration: none; color: #555; margin-top: 10px; font-size: 0.95rem; }
        .empty-cart-msg { text-align: center; padding: 40px 0; font-size: 1.2rem; color: #777; width: 100%; }
    </style>
</head>
<body>

<div style="text-align: right; max-width: 1200px; margin: 30px auto 10px auto; padding: 0 15px; font-family: 'Cairo', sans-serif;">
    <h1 style="color: #1e293b; font-size: 1.8rem; border-bottom: 3px solid #cfa15a; display: inline-block; padding-bottom: 8px; margin: 0;">سلّة المشتريات الخاصة بك 🛒</h1>
</div>

<div class="cart-page-container">
    <div class="cart-items-section">
        <?php if (empty($cart)): ?>
            <div class="empty-cart-msg">
                <i class="fa-solid fa-basket-shopping" style="font-size: 3rem; color: #ccc; display:block; margin-bottom:15px;"></i>
                سلة المشتريات فارغة حالياً.
                <a href="gallery.php" style="color:#cfa15a; display:block; margin-top:10px;">تصفح المعرض من هنا</a>
            </div>
        <?php else: ?>
            <div class="select-all-bar">
                <input type="checkbox" id="selectAllCheckbox" checked onclick="toggleSelectAll(this)">
                <label style="cursor:pointer;" for="selectAllCheckbox">تحديد جميع عناصر السلة لشراءها</label>
            </div>

            <?php foreach ($cart as $key => $item): 
                // حساب وحقن بيانات الخصم إذا تواجدت بالـ Session من المعرض
                $current_price = $item['price'];
                $old_price = isset($item['old_price']) && $item['old_price'] > $current_price ? $item['old_price'] : null;
                $has_discount = !is_null($old_price);
                $total_item_price = $current_price * $item['quantity'];
            ?>
                <div class="cart-item-card" id="card-<?php echo $key; ?>">
                    <div class="cart-item-left-side">
                        <input type="checkbox" class="item-checkbox" checked data-key="<?php echo $key; ?>" data-subtotal="<?php echo $total_item_price; ?>" onclick="calculateCartTotals()">
                        
                        <div class="cart-item-details">
                            <img src="images/<?php echo basename($item['image']); ?>" class="cart-item-img" alt="<?php echo $item['name']; ?>">
                            <div>
                                <h3 class="item-title"><?php echo $item['name']; ?></h3>
                                <?php if ($item['type'] == 'custom' && !empty($item['custom_data'])): $cd = $item['custom_data']; ?>
                                    <p class="item-meta">اللون: <?php echo $cd['color_name']; ?> | القماش: <?php echo $cd['fabric_type']; ?> | الخشب: <?php echo $cd['wood_type']; ?></p>
                                    <p class="item-meta">المقاعد: <?php echo $cd['seats_count']; ?> | القياسات: <?php echo !empty($cd['custom_measurements']) ? $cd['custom_measurements'] : 'افتراضية'; ?></p>
                                <?php endif; ?>
                                <p class="item-meta">الكمية: <?php echo $item['quantity']; ?></p>
                                
                                <?php if ($has_discount): 
                                    $discount_percentage = round((($old_price - $current_price) / $old_price) * 100);
                                ?>
                                    <span class="discount-badge"><i class="fa-solid fa-tags"></i> خصم <?php echo $discount_percentage; ?>%</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="cart-item-actions">
                        <div class="price-wrapper">
                            <div class="item-price"><?php echo number_format($total_item_price, 2); ?> ₪</div>
                            <?php if ($has_discount): ?>
                                <div class="item-old-price"><?php echo number_format($old_price * $item['quantity'], 2); ?> ₪</div>
                            <?php endif; ?>
                        </div>
                        <button class="btn-delete-item" onclick="removeFromCart('<?php echo $key; ?>')">
                            <i class="fa-solid fa-trash-can"></i> حذف
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="cart-summary-sidebar">
        <div class="summary-title">ملخص الإجمالي</div>
        <div class="summary-row">
            <span>المجموع الفرعي:</span>
            <span id="subtotalDisplay">0.00 ₪</span>
        </div>
        <div class="summary-row">
            <span>ضريبة القيمة المضافة (15%):</span>
            <span id="vatDisplay">0.00 ₪</span>
        </div>
        <div class="summary-row summary-total">
            <span>المجموع الكلي:</span>
            <span id="totalDisplay">0.00 ₪</span>
        </div>

        <?php if (!empty($cart)): ?>
            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">
            <form action="process_order.php" method="POST" onsubmit="return checkLoginBeforeSubmit(event)">
                <input type="hidden" name="selected_items" id="selectedItemsInput">

                <div class="checkout-form-group">
                    <label>الاسم بالكامل</label>
                    <input type="text" name="customer_name" required placeholder="أدخل اسم المستلم">
                </div>
                
                <div class="checkout-form-group">
                    <label>رقم هاتف للتواصل</label>
                    <input type="tel" name="customer_phone" required placeholder="مثال: 059XXXXXXX" style="direction: ltr; text-align: right;">
                </div>

                <div class="checkout-form-group">
                    <label>العنوان بالتفصيل</label>
                    <textarea name="customer_address" rows="2" required placeholder="المدينة، الشارع، علامات مميزة"></textarea>
                </div>
                <div class="checkout-form-group">
                    <label>طريقة الدفع</label>
                    <select name="payment_method" required>
                        <option value="الدفع عند الاستلام">الدفع عند الاستلام (Cash on Delivery)</option>
                        <option value="بطاقة ائتمان">بطاقة ائتمان</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit-order">إتمام الطلب وحفظه <i class="fa-solid fa-circle-check"></i></button>
            </form>
        <?php endif; ?>
        <a href="gallery.php" class="btn-continue-shopping">تابع عملية التسوق</a>
    </div>
</div>

<script>
// دالة حساب المجاميع المالية للمنتجات المحددة عبر التشيك بوكس تلقائياً
function calculateCartTotals() {
    let checkboxes = document.querySelectorAll('.item-checkbox');
    let subtotal = 0;
    let selectedKeys = [];

    checkboxes.forEach(cb => {
        if (cb.checked) {
            subtotal += parseFloat(cb.getAttribute('data-subtotal'));
            selectedKeys.push(cb.getAttribute('data-key'));
        }
    });

    let vat = subtotal * 0.15;
    let total = subtotal + vat;

    // تحديث الأرقام المعروضة على الشاشة فوراً
    document.getElementById('subtotalDisplay').innerText = subtotal.toFixed(2) + " ₪";
    document.getElementById('vatDisplay').innerText = vat.toFixed(2) + " ₪";
    document.getElementById('totalDisplay').innerText = total.toFixed(2) + " ₪";

    // تحديث قيم حقل الإرسال المخفي لإعلام ملف معالجة الطلبات بالمنتجات المختارة فقط
    let inputHidden = document.getElementById('selectedItemsInput');
    if(inputHidden) {
        inputHidden.value = JSON.stringify(selectedKeys);
    }
}

// دالة تشغيل / إيقاف تحديد كل التشيك بوكس كبسة واحدة
function toggleSelectAll(masterCheckbox) {
    let checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = masterCheckbox.checked;
    });
    calculateCartTotals();
}

// تشغيل دالة الحساب فور تحميل الصفحة تلقائياً
document.addEventListener("DOMContentLoaded", function() {
    calculateCartTotals();
});

function removeFromCart(key) {
    if(confirm('هل أنت متأكد من حذف هذا العنصر من السلة؟')) {
        let formData = new FormData();
        formData.append('action', 'remove_from_cart');
        formData.append('key', key);

        fetch('cart_action2.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('card-' + key).remove();
                location.reload(); 
            }
        });
    }
}

function checkLoginBeforeSubmit(e) {
    let isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    if(!isLoggedIn) {
        e.preventDefault();
        alert('عذراً! يرجى تسجيل الدخول أولاً لإتمام عملية الشراء وحفظ طلبك بنجاح.');
        window.location.href = 'login.php';
        return false;
    }
    
    // التحقق من أن المستخدم اختار منتجاً واحداً على الأقل قبل إرسال الفورم
    let checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
    if(checkedCount === 0) {
        e.preventDefault();
        alert('من فضلك قم بتحديد منتج واحد على الأقل من السلة لإتمام الطلب!');
        return false;
    }
    return true;
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>