<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $item_id = $_GET['id'];
    $type = isset($_GET['type']) ? $_GET['type'] : 'db';

    if ($type == 'guest' || strpos($item_id, 'temp_') === 0) {
        // حذف من سلة الزائر (السيشن)
        if (isset($_SESSION['guest_cart']) && !empty($_SESSION['guest_cart'])) {
            foreach ($_SESSION['guest_cart'] as $key => $item) {
                if ($item['id'] == $item_id) {
                    unset($_SESSION['guest_cart'][$key]);
                    break;
                }
            }
            $_SESSION['guest_cart'] = array_values($_SESSION['guest_cart']);
        }
        echo "<script>alert('🗑️ تم إزالة القطعة من السلة المؤقتة'); window.location.href='cart.php';</script>";
        exit();

    } else {
        // حذف من سلة المسجل (الداتا بيز)
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $item_id_db = mysqli_real_escape_string($conn, $item_id);
            
            $delete_query = "DELETE FROM `cart` WHERE id = '$item_id_db' AND user_id = '$user_id'";
            mysqli_query($conn, $delete_query);
        }
        echo "<script>alert('🗑️ تم حذف المنتج من سلة تسوقك'); window.location.href='cart.php';</script>";
        exit();
    }
}

header("Location: cart.php");
exit();
?>