<?php
session_start();
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // تنظيف البيانات المدخلة للأمان
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // البحث عن المستخدم
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // التأكد من كلمة المرور المشفرة
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            header("Location: login.php?error=wrong_password");
        }
    } else {
        header("Location: login.php?error=user_not_found");
    }
}
?>