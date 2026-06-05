<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<div style="max-width: 800px; margin: 50px auto; padding: 30px; direction: rtl; font-family: 'Cairo', sans-serif;">
    <h1 style="text-align: center; color: #1e293b; margin-bottom: 40px;">مركز المساعدة - الأسئلة الشائعة</h1>

    <div style="margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
        <button onclick="this.nextElementSibling.style.display = (this.nextElementSibling.style.display === 'block' ? 'none' : 'block')" style="width: 100%; padding: 15px; background: #f8fafc; border: none; text-align: right; font-weight: bold; cursor: pointer; color: #bfa15f;">كيف يمكنني تتبع طلبي؟</button>
        <div style="display: none; padding: 15px; background: #fff; color: #666; border-top: 1px solid #e2e8f0;">
            يمكنك تتبع طلبك من خلال الدخول إلى حسابك، ثم الذهاب إلى قائمة "طلباتي"، حيث يظهر لك حالة الطلب ورقم التتبع الخاص بشركة الشحن.
        </div>
    </div>

    <div style="margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
        <button onclick="this.nextElementSibling.style.display = (this.nextElementSibling.style.display === 'block' ? 'none' : 'block')" style="width: 100%; padding: 15px; background: #f8fafc; border: none; text-align: right; font-weight: bold; cursor: pointer; color: #bfa15f;">ما هي طرق الدفع المتاحة؟</button>
        <div style="display: none; padding: 15px; background: #fff; color: #666; border-top: 1px solid #e2e8f0;">
            نوفر عدة طرق للدفع منها: التحويل البنكي، البطاقات الائتمانية (مدى، فيزا، ماستركارد)، وخدمات التقسيط المتاحة حسب العروض الحالية.
        </div>
    </div>

    <div style="margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
        <button onclick="this.nextElementSibling.style.display = (this.nextElementSibling.style.display === 'block' ? 'none' : 'block')" style="width: 100%; padding: 15px; background: #f8fafc; border: none; text-align: right; font-weight: bold; cursor: pointer; color: #bfa15f;">هل يمكنني تعديل طلبي بعد تأكيده؟</button>
        <div style="display: none; padding: 15px; background: #fff; color: #666; border-top: 1px solid #e2e8f0;">
            يمكنك تعديل الطلب خلال 24 ساعة من تاريخ تأكيده عن طريق التواصل معنا فوراً عبر الواتساب أو رقم خدمة العملاء.
        </div>
    </div>

    <div style="margin-top: 50px; text-align: center; background: #f1f5f9; padding: 20px; border-radius: 10px;">
        <h3>لا تزال بحاجة للمساعدة؟</h3>
        <p>فريقنا في ايوان للأثاث جاهز لخدمتك على مدار الساعة.</p>
        <a href="https://wa.me/970599000000" style="background: #25d366; color: white; padding: 10px 25px; border-radius: 5px; text-decoration: none; display: inline-block;">تواصل معنا عبر الواتساب</a>
    </div>
</div>

<?php include 'footer.php'; ?>