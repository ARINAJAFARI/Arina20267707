<?php
// add_to_cart.php - نسخه بسیار ساده
session_start();

echo '<pre>';
echo 'Session ID: ' . session_id() . "\n";
echo 'محصول درخواستی: ' . (isset($_GET['id']) ? $_GET['id'] : 'ندارد') . "\n";

// مقداردهی اولیه
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    echo "سبد خرید ایجاد شد\n";
}

// اضافه کردن محصول
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    // اطلاعات محصول
    $product = [
        'id' => $product_id,
        'name' => 'محصول شماره ' . $product_id,
        'price' => $product_id * 100000,
        'quantity' => 1,
        'image' => 'product' . $product_id . '.jpg'
    ];
    
    // اضافه به سبد
    $_SESSION['cart'][] = $product;
    
    echo "✓ محصول اضافه شد: " . $product['name'] . "\n";
}

// نمایش سبد خرید
echo "\nسبد خرید:\n";
print_r($_SESSION['cart']);

// لینک برگشت
echo "\n\n<a href='javascript:history.back()'>بازگشت</a>";
echo ' | <a href="cart.php">مشاهده سبد خرید</a>';
echo ' | <a href="add_to_cart.php?id=' . rand(1,5) . '">اضافه کردن یک محصول تصادفی</a>';

echo '</pre>';
?>