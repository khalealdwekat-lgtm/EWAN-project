<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<div style="max-width: 800px; margin: 50px auto; padding: 20px; direction: rtl; font-family: 'Cairo', sans-serif;">
    <?php 
    $type = isset($_GET['type']) ? $_GET['type'] : 'support';
    if ($type == 'companies'): ?>
        <h1>معاملات الشركات</h1>
        <p>نقدم حلول تأثيث متكاملة للفنادق، المكاتب، والمطاعم. نسعد بشراكتكم.</p>
    <?php else: ?>
        <h1>طلب صيانة</h1>
        <p>فريقنا الفني جاهز لصيانة منتجاتكم. يرجى تزويدنا بالتفاصيل.</p>
    <?php endif; ?>

    <form action="send_request.php" method="POST" style="margin-top: 30px;">
        <input type="hidden" name="service_type" value="<?php echo $type; ?>">
        <input type="text" name="name" placeholder="الاسم " required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <input type="tel" name="phone" placeholder="رقم الهاتف" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <textarea name="message" placeholder="تفاصيل طلبك" rows="5" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
        <button type="submit" style="background: #bfa15f; color: white; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer;">إرسال الطلب</button>
    </form>
</div>
<?php include 'footer.php'; ?>