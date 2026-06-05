<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// التأكد من تهيئة السلة والمفضلة في الجلسة لضمان عملها للزوار والأعضاء
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
if (!isset($_SESSION['wishlist'])) { $_SESSION['wishlist'] = []; }

// دالة ذكية لحساب إجمالي عدد القطع الفعلي في السلة لتحديث العداد فوراً
function getCartCount() {
    $total = 0;
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['quantity'];
        }
    }
    return $total;
}

// -------------------------------------------------------------
// أولاً: استقبال طلبات الـ GET (الروابط المباشرة وكبسات الـ fetch من المعرض)
// -------------------------------------------------------------

// أ) كبسة السلة المباشرة من المعرض للمنتجات الجاهزة
if (isset($_GET['action']) && $_GET['action'] == 'add_standard') {
    $product_id = intval($_GET['id'] ?? 0);
    if ($product_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($product = $res->fetch_assoc()) {
            $cart_key = 'std_' . $product_id;
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += 1;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'type' => 'standard',
                    'id' => $product_id,
                    'name' => $product['name'],
                    'price' => floatval($product['price']),
                    'image' => $product['main_image'],
                    'quantity' => 1,
                    'custom_data' => null
                ];
            }
        }
    }
    
    // 🚀 التعديل السحري: إذا كان الطلب مبعوث بالخلفية عبر fetch/AJAX رجّع له العداد فوراً بدون توجيه ميت
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' || isset($_GET['ajax'])) {
        echo json_encode(['status' => 'success', 'cart_count' => getCartCount()]);
        exit;
    }
    
    // إذا كان دخول مباشر من رابط عادي وجهه للسلة
    header("Location: cart.php"); 
    exit;
}

// ب) كبسة القلب (المفضلة) المباشرة من صفحة المعرض
if (isset($_GET['action']) && $_GET['action'] == 'add_to_wishlist_get') {
    if (!isset($_SESSION['user_id'])) {
        // إذا كان الطلب عبر fetch والزبون مش مسجل، نبعت رد يخليه يوجهه بالـ JS
        if (isset($_GET['ajax'])) {
            echo json_encode(['status' => 'login_required', 'redirect' => 'login.php']);
            exit;
        }
        header("Location: login.php"); 
        exit;
    }
    $product_id = intval($_GET['id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows == 0) {
        $stmt_ins = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
        $stmt_ins->bind_param("ii", $user_id, $product_id);
        $stmt_ins->execute();
    }

    if (isset($_GET['ajax'])) {
        echo json_encode(['status' => 'success']);
        exit;
    }
    header("Location: favorites-list.php"); 
    exit;
}


// -------------------------------------------------------------
// ثانياً: استقبال طلبات الـ POST (الخاصة بالـ AJAX والجافا سكريبت)
// -------------------------------------------------------------
$action = $_POST['action'] ?? '';

// 1. إضافة منتج عادي عبر الـ POST
if ($action == 'add_to_cart_standard') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty = intval($_POST['quantity'] ?? 1);

    if ($product_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($product = $res->fetch_assoc()) {
            $cart_key = 'std_' . $product_id;
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'type' => 'standard',
                    'id' => $product_id,
                    'name' => $product['name'],
                    'price' => floatval($product['price']),
                    'image' => $product['main_image'],
                    'quantity' => $qty,
                    'custom_data' => null
                ];
            }
            echo json_encode(['status' => 'success', 'cart_count' => getCartCount()]);
            exit;
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'المنتج غير موجود']);
    exit;
}

// 2. إضافة منتج مخصص (Customizer) إلى السلة
if ($action == 'add_to_cart_custom') {
    $model_name = $_POST['model_name'] ?? 'مودرن';
    $color_name = $_POST['color_name'] ?? 'بيج';
    $wood_type  = $_POST['wood_type'] ?? 'زان';
    $fabric_type= $_POST['fabric_type'] ?? 'مخمل';
    $foam_type  = $_POST['foam_type'] ?? 'ضغط 40';
    $filling_type = $_POST['filling_type'] ?? 'ريش ناعم';
    $seats_count = intval($_POST['seats_count'] ?? 3);
    $total_price = floatval($_POST['total_price'] ?? 2000);
    $custom_measurements = $_POST['custom_measurements'] ?? '';
    $image = $_POST['image'] ?? 'images/cust.jpg';

    $cart_key = 'cust_' . md5($model_name . $color_name . $wood_type . $fabric_type . $custom_measurements);

    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$cart_key] = [
            'type' => 'custom',
            'name' => 'كنب مخصص - ' . $model_name,
            'price' => $total_price,
            'image' => $image,
            'quantity' => 1,
            'custom_data' => [
                'model_name' => $model_name,
                'color_name' => $color_name,
                'wood_type' => $wood_type,
                'fabric_type' => $fabric_type,
                'foam_type' => $foam_type,
                'filling_type' => $filling_type,
                'seats_count' => $seats_count,
                'custom_measurements' => $custom_measurements
            ]
        ];
    }
    echo json_encode(['status' => 'success', 'cart_count' => getCartCount()]);
    exit;
}

// 3. حذف عنصر من السلة
if ($action == 'remove_from_cart') {
    $key = $_POST['key'] ?? '';
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        echo json_encode(['status' => 'success', 'cart_count' => getCartCount()]);
        exit;
    }
    echo json_encode(['status' => 'error']);
    exit;
}

// 4. إضافة منتج للمفضلة عبر الـ POST
if ($action == 'add_to_wishlist') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'login_required']);
        exit;
    }
    
    $product_id = intval($_POST['product_id'] ?? 0);
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'exists']);
        exit;
    }

    $stmt_ins = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
    $stmt_ins->bind_param("ii", $user_id, $product_id);
    if ($stmt_ins->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

// 5. حذف منتج من المفضلة
if ($action == 'remove_from_wishlist') {
    if (!isset($_SESSION['user_id'])) { echo json_encode(['status' => 'login_required']); exit; }
    
    $fav_id = intval($_POST['fav_id'] ?? 0);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("DELETE FROM favorites WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $fav_id, $user_id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
?>