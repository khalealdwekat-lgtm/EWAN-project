// --- 1. تعريف العناصر العامة للموقع ---
const cartSidebar = document.getElementById('cart-sidebar');
const searchOverlay = document.getElementById('search-overlay');
const closeSidebarBtn = document.getElementById('close-sidebar');

// --- 2. وظائف نافذة البحث ---
function toggleSearch() {
    let overlay = document.getElementById('search-overlay');
    if (overlay) {
        if (overlay.style.display === 'flex') {
            overlay.style.display = 'none';
        } else {
            overlay.style.display = 'flex'; // لضمان عمل التوسيط الفليكس
        }
    }
}

// --- 3. وظائف التحكم بالسلة الجانبية (Sidebar) ---
function openCart() {
    if (cartSidebar) cartSidebar.classList.add('active');
}
function closeCart() {
    if (cartSidebar) cartSidebar.classList.remove('active');
}
function toggleCart() {
    if (cartSidebar) cartSidebar.classList.toggle('active');
}

// --- 4. وظيفة العين السحرية لإظهار وإخفاء كلمة المرور ---
document.addEventListener('DOMContentLoaded', () => {
    const eyeBtn = document.querySelector('#toggleLoginPassword');
    const passInput = document.querySelector('#loginPassword');

    if (eyeBtn && passInput) {
        eyeBtn.onclick = function() {
            const isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            this.classList.toggle('fa-eye-slash');
        };
    }

    // ربط أيقونات الهيدر بالحركات
    const cartIcon = document.getElementById('cart-icon');
    if (cartIcon) cartIcon.onclick = openCart;
    if (closeSidebarBtn) closeSidebarBtn.onclick = closeCart;
});


