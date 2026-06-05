<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // ملف الربط بقاعدة البيانات الخاص بك
include 'header.php';
$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = mysqli_real_escape_string($conn, trim($_POST['user_name']));
    $email   = mysqli_real_escape_string($conn, trim($_POST['user_email']));
    $phone   = mysqli_real_escape_string($conn, trim($_POST['user_phone']));
    $notes   = mysqli_real_escape_string($conn, trim($_POST['notes']));
    
    // 📁 معالجة رفع الملف الحقيقي (صورة أو فيديو)
    if (isset($_FILES['design_file']) && $_FILES['design_file']['error'] == 0) {
        $file_name        = $_FILES['design_file']['name'];
        $file_tmp         = $_FILES['design_file']['tmp_name'];
        $file_ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // الامتدادات المسموحة (صور وفيديوهات)
        $allowed_extensions = array("jpg", "jpeg", "png", "webp", "mp4", "mov");
        
        if (in_array($file_ext, $allowed_extensions)) {
            // توليد اسم فريد للملف منعاً للتكرار
            $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_dir    = 'uploads/';
            $dest_path     = $upload_dir . $new_file_name;
            
            // نقل الملف للمجلد الحقيقي
            if (move_uploaded_file($file_tmp, $dest_path)) {
                // إدخال البيانات الحقيقية في الجدول
                $query = "INSERT INTO custom_orders (user_name, user_email, user_phone, notes, file_path) 
                          VALUES ('$name', '$email', '$phone', '$notes', '$dest_path')";
                
                if (mysqli_query($conn, $query)) {
                    $success_msg = "تم إرسال تصميمك بنجاح! سيقوم النجار بمراجعته والتواصل معك فوراً.";
                } else {
                    $error_msg = "حدث خطأ أثناء حفظ البيانات في السيرفر.";
                }
            } else {
                $error_msg = "فشل رفع الملف إلى السيرفر، تأكد من صلاحيات المجلد.";
            }
        } else {
            $error_msg = "نوع الملف غير مدعوم! يرجى رفع صورة (JPG, PNG) أو فيديو (MP4).";
        }
    } else {
        $error_msg = "يرجى اختيار صورة أو فيديو التصميم أولاً.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صمّم على ذوقك | معرض إيوان</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #fcfbfa;
            margin: 0; padding: 0;
            color: #1e293b;
        }
        .main-container {
            display: flex;
            flex-direction: row;
            max-width: 1100px;
            margin: 50px auto;
            background: #ffffff;
            border: 1px solid rgba(197, 160, 89, 0.3);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(163, 127, 61, 0.08);
            overflow: hidden;
        }
        /* الجهة اليمنى: الفورم والمعلومات */
        .form-side {
            flex: 1.3;
            padding: 40px;
        }
        .form-side h2 {
            color: #bfa15f;
            margin-top: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        .form-side p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        /* الجهة اليسرى: كود حل مشكلة الفيديو الطولي */
        .video-side {
            flex: 0.8;
            background: #fbfaf7;
            border-right: 1px solid rgba(197, 160, 89, 0.15);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }
        .vertical-video-wrapper {
            width: 100%;
            max-width: 280px; /* تحديد عرض مناسب للفيديو الطولي لجعل مظهر الصفة فخماً */
            aspect-ratio: 9 / 16; /* إجبار المتصفح على عرض أبعاد الجوال */
            border: 3px solid #bfa15f;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(191, 161, 95, 0.25);
            overflow: hidden;
            background: #000;
        }
        video {
            width: 100%;
            height: 100%;
            object-fit: cover; /* لضمان عدم تمطط الفيديو وتشويهه */
        }
        /* التنسيقات الداخلية للحقول */
        .input-box {
            margin-bottom: 20px;
        }
        .input-box label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #334155;
            font-size: 0.9rem;
        }
        .input-field {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.95rem;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }
        .input-field:focus {
            border-color: #bfa15f;
            box-shadow: 0 0 8px rgba(191, 161, 95, 0.2);
        }
        textarea.input-field {
            resize: vertical;
            min-height: 100px;
        }
        /* ستايل حقل رفع الملفات الاحترافي */
        .file-upload-wrapper {
            position: relative;
            border: 2px dashed #bfa15f;
            background: #fdfcf9;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }
        .file-upload-wrapper:hover {
            background: #f5f1e6;
        }
        .file-upload-wrapper i {
            font-size: 2rem;
            color: #bfa15f;
            margin-bottom: 10px;
        }
        .file-upload-wrapper input[type="file"] {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        .submit-btn {
            background: linear-gradient(135deg, #bfa15f, #a37f3d);
            color: #fff;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 12px;
            font-family: 'Cairo', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(191, 161, 95, 0.2);
            transition: 0.3s;
            margin-top: 10px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(191, 161, 95, 0.35);
        }
        .alert {
            padding: 12px; border-radius: 10px; font-size: 0.9rem; margin-bottom: 20px; font-weight: 600; text-align: right;
        }
        .alert-danger { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; }
        .alert-success { background-color: #f0fdf4; color: #15803d; border: 1px solid #86efac; }

        @media (max-width: 768px) {
            .main-container { flex-direction: column; margin: 20px; }
            .video-side { border-right: none; border-top: 1px solid rgba(197, 160, 89, 0.15); }
        }
    </style>
</head>
<body>

    <div class="main-container">
        
        <div class="form-side">
            <h2>صمّم كنبك على ذوقك 🛋️</h2>
            <p>هل لديك تصميم معين لنجار تود تنفيذه؟ حمّل صورة أو فيديو التصميم، واكتب لنا التعديلات والمقاسات المطلوبة، وسيقوم فريقنا بتفصيلها لك بجودة تدوم.</p>
            
            <?php if(!empty($error_msg)): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
            <?php endif; ?>
            <?php if(!empty($success_msg)): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
            <?php endif; ?>

            <form action="custom_order.php" method="POST" enctype="multipart/form-data">
                
                <div class="input-box">
                    <label>الاسم الكامل</label>
                    <input type="text" name="user_name" class="input-field" placeholder="أدخل اسمك الكريم" required>
                </div>

                <div class="input-box">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="user_email" class="input-field" placeholder="name@example.com" required>
                </div>

                <div class="input-box">
                    <label>رقم الجوال / الواتساب</label>
                    <input type="tel" name="user_phone" class="input-field" placeholder="059xxxxxxx" required>
                </div>

                <div class="input-box">
                    <label>التعديلات والمواصفات المطلوبة</label>
                    <textarea name="notes" class="input-field" placeholder="اكتب هنا المقاسات، نوع القماش، لون الخشب، أو أي تغييرات تريدها على التصميم..." required></textarea>
                </div>

                <div class="input-box">
                    <label>ارفَع صورة أو فيديو التصميم</label>
                    <div class="file-upload-wrapper">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <p style="margin: 5px 0; font-weight: 600; color: #bfa15f;">اضغط هنا لاختيار الملف</p>
                        <span style="font-size: 0.8rem; color: #707f94;">يدعم الصور والفيديوهات (JPG, PNG, MP4)</span>
                        <input type="file" name="design_file" id="fileInput" required>
                    </div>
                    <div id="file-name-display" style="margin-top: 8px; font-size: 0.85rem; color: #15803d; font-weight: bold; text-align: right;"></div>
                </div>

                <button type="submit" class="submit-btn">إرسال الطلب للنجار الآن</button>
            </form>
        </div>

        <div class="video-side">
            <h3 style="color: #1e293b; margin: 0 0 10px 0; font-size: 1.1rem; font-weight: 600;">📐 كيف تفصّل معنا؟</h3>
            <p style="color: #64748b; font-size: 0.85rem; text-align: center; margin-bottom: 20px; line-height: 1.5;">شاهد هذا الدليل السريع لمعرفة طريقة أخذ المقاسات الصحيحة وإرسالها لورشاتنا.</p>
            
            <div class="vertical-video-wrapper">
                <video controls>
                    <source src="videos/intro.mp4" type="video/mp4">
                    متصفحك لا يدعم تشغيل الفيديو.
                </video>
            </div>
        </div>

    </div>

    <script>
        // كود بسيط لعرض اسم الملف الحقيقي الذي اختاره الزبون لإبهار الدكتور تفاعلياً
        document.getElementById('fileInput').onchange = function () {
            const displayName = document.getElementById('file-name-display');
            if(this.files.length > 0) {
                displayName.innerHTML = "<i class='fas fa-file-signature'></i> الملف الجاهز للرفع: " + this.files[0].name;
            }
        };
    </script>
    <?php include 'footer.php'; ?>
</body>
</html>