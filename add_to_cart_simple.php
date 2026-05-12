<?php
// add_to_cart_simple.php
session_start();

// اطلاعات محصولات
$products = [
    1 => ['name' => 'گردنبند مروارید طبیعی', 'price' => 850000],
    2 => ['name' => 'دستبند نقره با سنگ آبی', 'price' => 450000],
    3 => ['name' => 'گوشواره طلای سفید الماس‌نما', 'price' => 320000],
    4 => ['name' => 'انگشتر الماس طبیعی', 'price' => 1200000],
    5 => ['name' => 'پابند نقره دست‌ساز', 'price' => 280000],
    6 => ['name' => 'دستبند طلای 24 عیار', 'price' => 8500000],
    7 => ['name' => 'گردنبند طلا عروس', 'price' => 12500000],
    8 => ['name' => 'انگشتر طلای ساده', 'price' => 3200000],
    9 => ['name' => 'سرویس طلای کامل', 'price' => 25000000],
    10 => ['name' => 'پلاک طلا اسم‌نویس', 'price' => 1800000],
    11 => ['name' => 'ست نقره کامل', 'price' => 1950000],
    12 => ['name' => 'دستبند نقره مردانه', 'price' => 850000],
    13 => ['name' => 'گوشواره نقره گل‌برگ', 'price' => 420000],
    14 => ['name' => 'انگشتر نقره عقیق', 'price' => 680000],
    15 => ['name' => 'آویز نقره ماه', 'price' => 350000]
];

// ایجاد سبد خرید
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// پردازش اضافه کردن
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if (isset($products[$id])) {
        // بررسی آیا محصول قبلاً اضافه شده
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        // اگر محصول جدید است
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $id,
                'name' => $products[$id]['name'],
                'price' => $products[$id]['price'],
                'quantity' => 1
            ];
        }
        
        // پیام موفقیت
        $_SESSION['message'] = 'محصول "' . $products[$id]['name'] . '" به سبد خرید اضافه شد';
        $_SESSION['message_type'] = 'success';
    }
}

// هدایت به صفحه قبلی
if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('Location: cart.php');
}
exit();
?>