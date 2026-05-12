<?php
// test_cart_simple.php
session_start();

echo '<h2>آزمایش ساده سبد خرید</h2>';
echo '<p>Session ID: ' . session_id() . '</p>';

// ایجاد سبد خرید اگر وجود ندارد
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    echo '<p style="color:green">سبد خرید ایجاد شد</p>';
} else {
    echo '<p style="color:blue">سبد خرید از قبل وجود داشت</p>';
}

// اضافه کردن یک محصول تست
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    
    $_SESSION['cart'][] = [
        'id' => $product_id,
        'name' => 'محصول تست ' . $product_id,
        'price' => 100000,
        'quantity' => 1
    ];
    
    echo '<p style="color:green">✓ محصول ' . $product_id . ' اضافه شد</p>';
}

// نمایش محتوای سبد خرید
echo '<h3>محتوای سبد خرید:</h3>';
echo '<pre>';
print_r($_SESSION['cart']);
echo '</pre>';

// تعداد محصولات
echo '<p>تعداد محصولات: ' . count($_SESSION['cart']) . '</p>';

// لینک‌های تست
echo '<hr>';
echo '<h3>لینک‌های تست:</h3>';
echo '<p><a href="test_cart_simple.php?add=1">اضافه کردن محصول 1</a></p>';
echo '<p><a href="test_cart_simple.php?add=2">اضافه کردن محصول 2</a></p>';
echo '<p><a href="test_cart_simple.php">بارگذاری مجدد</a></p>';
echo '<p><a href="test_cart_simple.php?clear=1">پاک کردن سبد</a></p>';

// پاک کردن سبد
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header('Location: test_cart_simple.php');
    exit();
}
?>