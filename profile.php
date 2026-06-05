<?php
session_start();
include 'db.php';

// حماية الصفحة: إذا حاول شخص غير مسجل دخول دخولها، يتم توجيهه لصفحة اللوجين
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// 1. جلب بيانات المستخدم الأساسية من جدول users
$user_query = "SELECT email FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_query);
$user_data = $user_result->fetch_assoc();
$email = $user_data['email'];

// 2. جلب طلبات هذا المستخدم فقط من جدول sofa_orders مرتبة من الأحدث للأقدم
$orders_query = "SELECT * FROM sofa_orders WHERE user_id = '$user_id' ORDER BY id DESC";
$orders_result = $conn->query($orders_query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حسابي الشخصي | إيوان</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-wrapper { max-width: 1100px; margin: 40px auto; padding: 20px; font-family: 'Cairo', sans-serif; }
        .user-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-right: 6px solid #cfa15a; margin-bottom: 30px; }
        .user-card h2 { margin: 0 0 10px 0; color: #333; }
        .user-card p { margin: 5px 0; color: #666; font-size: 1.1rem; }
        .orders-section h3 { color: #cfa15a; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .orders-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .orders-table th, .orders-table td { padding: 15px; text-align: right; border-bottom: 1px solid #eee; }
        .orders-table th { background: #cfa15a; color: #fff; font-weight: 600; }
        .orders-table tr:hover { background: #fdfaf6; }
        .no-orders { text-align: center; padding: 40px; background: #fff; border-radius: 8px; color: #888; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="profile-wrapper">
        <div class="user-card">
            <h2>أهلاً بك، <?php echo htmlspecialchars($username); ?> 👋</h2>
            <p><i class="fa-regular fa-envelope" style="margin-left: 8px;"></i> <b>البريد الإلكتروني:</b> <?php echo htmlspecialchars($email); ?></p>
            <p><i class="fa-solid fa-id-badge" style="margin-left: 8px;"></i> <b>رقم الحساب الرقمي الخاص بك:</b> #<?php echo $user_id; ?></p>
        </div>

        <div class="orders-section">
            <h3><i class="fa-solid fa-box-open" style="margin-left: 8px;"></i> تاريخ طلبات كنب المخصصة لك</h3>
            
            <?php if ($orders_result->num_rows > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>تاريخ الطلب</th>
                                <th>الموديل</th>
                                <th>اللون</th>
                                <th>الخشب</th>
                                <th>القماش</th>
                                <th>المقاعد</th>
                                <th>القياسات والملاحظات</th>
                                <th>طريقة الدفع</th>
                                <th>السعر الإجمالي</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $orders_result->fetch_assoc()): ?>
                                <tr style="color: #222; font-weight: 500;">
                                    <td><b>#<?php echo $row['id']; ?></b></td>
                                    <td style="color: #666; font-size: 0.9rem;">
                                        <?php echo date('Y-m-d', strtotime($row['created_at'])); ?>
                                    </td>
                                    <td><span style="color: #333; font-weight: bold;"><?php echo htmlspecialchars($row['model_name']); ?></span></td>
                                    <td><span style="background: #f0f0f0; padding: 3px 8px; border-radius: 4px; color: #111;"><?php echo htmlspecialchars($row['color_name']); ?></span></td>
                                    <td><span style="background: #fdfaf6; padding: 3px 8px; border-radius: 4px; color: #111;"><?php echo htmlspecialchars($row['wood_type']); ?></span></td>
                                    <td><span style="color: #333;"><?php echo htmlspecialchars($row['fabric_type']); ?></span></td>
                                    <td><?php echo $row['seats_count']; ?> مقاعد</td>
                                    <td style="max-width: 200px; color: #555; font-size: 0.9rem; font-weight: normal;">
                                        <?php echo htmlspecialchars($row['custom_measurements']); ?>
                                    </td>
                                    <td><span style="background: #eef7ed; color: green; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;"><?php echo htmlspecialchars($row['payment_method']); ?></span></td>
                                    <td style="color: #cfa15a; font-weight: bold;"><?php echo number_format($row['total_price'], 2); ?> ₪</td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 25px; background: #fffdf6; border: 1px solid #fbeed5; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px; color: #cfa15a;">
                    <i class="fa-solid fa-truck-fast" style="font-size: 1.5rem;"></i>
                    <p style="margin: 0; font-size: 1.1rem; font-weight: bold;">⚠️ تنويه مهم: سيتم توصيل وتجهيز طلبيتك خلال 15 يوماً عمل من تاريخ الطلب الموضح في الجدول أعلاه.</p>
                </div>

            <?php else: ?>
                <div class="no-orders">
                    <i class="fa-solid fa-couch" style="font-size: 3rem; color: #ccc; margin-bottom: 10px;"></i>
                    <p>لم تقم بتخصيص أو طلب أي كنبة حتى الآن. توجه لصفحة التصميم وابدأ طلبك الأول!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>