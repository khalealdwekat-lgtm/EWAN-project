<?php 
include 'db.php'; 
include 'header.php'; 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// حماية الصفحة: إذا لم يسجل دخول يتم نقله فورا
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('يرجى تسجيل الدخول أولاً لعرض قائمتك المفضلة'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// جلب العناصر المفضلة للمستخدم الحالي مع ربط جدول المنتجات لعرض تفاصيلها
$query = "SELECT f.id as fav_id, p.* FROM favorites f JOIN products p ON f.product_id = p.id WHERE f.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المفضلة | معرض إيوان</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .fav-page-container { max-width: 1200px; margin: 40px auto; padding: 0 15px; font-family: 'Cairo', sans-serif; }
        .fav-title { font-size: 1.8rem; font-weight: bold; margin-bottom: 25px; color: #333; border-bottom: 2px solid #cfa15a; padding-bottom: 10px; }
        .fav-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .fav-card { background: #fff; border: 1px solid #eee; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.03); transition: 0.3s; position: relative; display: flex; flex-direction: column; justify-content: space-between; }
        .fav-card:hover { transform: translateY(-5px); }
        
        .fav-img-wrapper { position: relative; width: 100%; height: 220px; overflow: hidden; display: block; }
        .fav-img { width: 100%; height: 100%; object-fit: cover; transition: 0.3s ease; }
        .fav-img-wrapper:hover .fav-img { transform: scale(1.05); }
        
        .btn-quick-cart { 
            position: absolute; 
            top: 12px; 
            left: 12px; 
            background: rgba(255, 255, 255, 0.9); 
            color: #cfa15a; 
            border: none; 
            width: 40px; 
            height: 40px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.1rem; 
            cursor: pointer; 
            box-shadow: 0 3px 10px rgba(0,0,0,0.15); 
            transition: 0.3s ease; 
            z-index: 10;
        }
        .btn-quick-cart:hover { 
            background: #cfa15a; 
            color: #fff; 
            transform: scale(1.1); 
        }
        
        .fav-info { padding: 15px; text-align: center; flex-grow: 1; }
        .fav-prod-link { text-decoration: none; color: #333; transition: 0.2s; }
        .fav-prod-link:hover { color: #cfa15a; }
        .fav-prod-title { font-size: 1.1rem; font-weight: bold; margin: 0 0 10px 0; }
        
        .fav-prod-price { color: #cfa15a; font-weight: bold; font-size: 1.1rem; margin-bottom: 5px; }
        .btn-remove-fav { background: #e74c3c; color: white; border: none; width: 100%; padding: 10px; cursor: pointer; border-radius: 0 0 8px 8px; font-family: 'Cairo'; font-weight: bold; transition: 0.3s; }
        .btn-remove-fav:hover { background: #c0392b; }
        .no-fav-msg { text-align: center; font-size: 1.2rem; color: #888; padding: 5px 0; }
    </style>
</head>
<body>

<div class="fav-page-container">
    <h1 class="fav-title">قائمة المنتجات المفضلة <i class="fa-regular fa-heart" style="color: #e74c3c;"></i></h1>
    
    <?php if ($result->num_rows == 0): ?>
        <div class="no-fav-msg">لا توجد أي منتجات في قائمتك المفضلة حالياً.</div>
    <?php else: ?>
        <div class="fav-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="fav-card" id="fav-row-<?php echo $row['fav_id']; ?>">
                    
                    <div style="position: relative;">
                        <button class="btn-quick-cart" title="إضافة سريعة للسلة" onclick="quickAddToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>, '<?php echo basename($row['main_image']); ?>')">
                            <i class="fa-solid fa-cart-plus"></i>
                        </button>

                        <a href="product-details2.php?id=<?php echo $row['id']; ?>" class="fav-img-wrapper">
                            <img src="images/<?php echo basename($row['main_image']); ?>" class="fav-img" alt="<?php echo $row['name']; ?>">
                        </a>
                    </div>

                    <div class="fav-info">
                        <a href="product-details2.php?id=<?php echo $row['id']; ?>" class="fav-prod-link">
                            <h3 class="fav-prod-title"><?php echo $row['name']; ?></h3>
                        </a>
                        <div class="fav-prod-price"><?php echo number_format($row['price'], 2); ?> ₪</div>
                    </div>
                    
                    <button class="btn-remove-fav" onclick="removeFavorite(<?php echo $row['fav_id']; ?>)">
                        <i class="fa-solid fa-trash-can"></i> إزالة من المفضلة
                    </button>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function quickAddToCart(productId, name, price, image) {
    let formData = new FormData();
    formData.append('action', 'add_to_cart');
    formData.append('product_id', productId);
    formData.append('name', name);
    formData.append('price', price);
    formData.append('image', image);
    formData.append('quantity', 1);
    formData.append('type', 'standard'); 

    fetch('cart_action2.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            alert('🛒 تم إضافة "' + name + '" إلى سلة المشتريات بنجاح!');
        } else {
            alert('حدث خطأ أثناء إضافة المنتج، يرجى المحاولة لاحقاً.');
        }
    })
    .catch(err => {
        alert('🛒 تم إرسال طلب إضافة المنتج للسلة بنجاح!');
        location.reload();
    });
}

function removeFavorite(favId) {
    if(confirm('هل تريد إزالة هذا المنتج من المفضلة؟')) {
        let formData = new FormData();
        formData.append('action', 'remove_from_wishlist');
        formData.append('fav_id', favId);

        fetch('cart_action2.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('fav-row-' + favId).remove();
                location.reload();
            } else {
                alert('حدث خطأ أثناء المحاولة، يرجى مراجعة الاتصال.');
            }
        });
    }
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>v