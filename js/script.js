// تابع برای افزودن به سبد خرید
function addToCart(productId) {
    if(!isLoggedIn()) {
        showMessage('لطفاً ابتدا وارد حساب کاربری خود شوید', 'warning');
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1500);
        return;
    }
    
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showMessage(data.message, 'success');
            updateCartCount();
        } else {
            showMessage(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('خطا در ارتباط با سرور', 'error');
    });
}

// بررسی لاگین بودن کاربر
function isLoggedIn() {
    // این تابع باید بر اساس کوکی یا وضعیت session بررسی شود
    // برای سادگی، فرض می‌کنیم یک متغیر global وجود دارد
    return typeof window.isUserLoggedIn !== 'undefined' && window.isUserLoggedIn;
}

// نمایش پیام
function showMessage(message, type = 'info') {
    // ایجاد المان پیام
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type}`;
    messageDiv.textContent = message;
    
    // اضافه کردن به صفحه
    document.body.insertBefore(messageDiv, document.body.firstChild);
    
    // حذف خودکار بعد از 5 ثانیه
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// به‌روزرسانی تعداد آیتم‌های سبد خرید
function updateCartCount() {
    fetch('get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const cartCount = document.getElementById('cart-count');
                if(cartCount) {
                    cartCount.textContent = data.count;
                }
            }
        });
}

// مدیریت تعداد در سبد خرید
function updateQuantity(productId, change) {
    const quantityInput = document.getElementById(`quantity-${productId}`);
    let newQuantity = parseInt(quantityInput.value) + change;
    
    if(newQuantity < 1) newQuantity = 1;
    if(newQuantity > 10) newQuantity = 10;
    
    quantityInput.value = newQuantity;
    
    // ارسال به سرور برای به‌روزرسانی
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateCartTotal();
        }
    });
}

// به‌روزرسانی جمع کل سبد خرید
function updateCartTotal() {
    // محاسبه مجدد قیمت‌ها
    let total = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
        const price = parseFloat(item.dataset.price);
        const quantity = parseInt(item.querySelector('.quantity-input').value);
        const itemTotal = price * quantity;
        item.querySelector('.item-total').textContent = 
            itemTotal.toLocaleString('fa-IR') + ' تومان';
        total += itemTotal;
    });
    
    // به‌روزرسانی جمع کل
    document.getElementById('cart-total').textContent = 
        total.toLocaleString('fa-IR') + ' تومان';
}

// حذف آیتم از سبد خرید
function removeFromCart(productId) {
    if(!confirm('آیا از حذف این محصول از سبد خرید اطمینان دارید؟')) {
        return;
    }
    
    fetch('remove_from_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // حذف ردیف از جدول
            const itemRow = document.getElementById(`cart-item-${productId}`);
            if(itemRow) {
                itemRow.remove();
            }
            updateCartTotal();
            updateCartCount();
            showMessage(data.message, 'success');
        } else {
            showMessage(data.message, 'error');
        }
    });
}

// بارگذاری اولیه
document.addEventListener('DOMContentLoaded', function() {
    // به‌روزرسانی تعداد سبد خرید
    updateCartCount();
    
    // افزودن رویداد به دکمه‌های افزودن به سبد خرید
    document.querySelectorAll('.btn-add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            addToCart(productId);
        });
    });
    
    // مدیریت رویدادهای صفحه سبد خرید
    if(document.querySelector('.cart-table')) {
        updateCartTotal();
    }
});