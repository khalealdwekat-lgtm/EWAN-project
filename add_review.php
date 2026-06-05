<?php 
include 'header.php'; // افترضت أن لديك هيدر
include 'db.php'; 

// معالجة البيانات عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    $rating = (int)$_POST['rating'];
    
    $sql = "INSERT INTO reviews (customer_name, review_text, rating, is_approved) VALUES ('$name', '$review', '$rating', 0)";
    if(mysqli_query($conn, $sql)) {
        echo "<h2 style='text-align:center; margin-top:50px; color:#bfa15f;'>شكراً لرأيك! سنعرضه بعد مراجعة الإدارة.</h2>";
    }
}
?>

<div style="max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #eee; border-radius: 15px;">
    <h2 style="text-align:center;">قيم تجربتك معنا</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="اسمك الكريم" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;">
        
        <textarea name="review" placeholder="اكتب رأيك هنا..." required style="width:100%; height:100px; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px;"></textarea>
        
        <label>التقييم:</label>
        <select name="rating" style="width:100%; padding:10px; margin-bottom:15px;">
            <option value="5">★★★★★ (ممتاز)</option>
            <option value="4">★★★★ (جيد جداً)</option>
            <option value="3">★★★ (متوسط)</option>
            <option value="2">★★ (ضعيف)</option>
            <option value="1">★ (سيء)</option>
        </select>
        
        <button type="submit" style="width:100%; padding:10px; background:#bfa15f; color:white; border:none; border-radius:5px; cursor:pointer;">إرسال التقييم</button>
    </form>
</div>

<?php include 'footer.php'; ?>ر