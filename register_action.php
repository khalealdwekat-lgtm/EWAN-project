<?php
session_start();
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    // تشفير كلمة المرور (ضروري جداً للأمان)
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // التحقق إذا كان الإيميل موجود مسبقاً
    $checkEmail = "SELECT email FROM users WHERE email = '$email'";
    $res = $conn->query($checkEmail);
    
    if ($res->num_rows > 0) {
        die("البريد الإلكتروني مسجل مسبقاً!");
    }

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        echo "خطأ في التسجيل: " . $conn->error;
    }
}
?>