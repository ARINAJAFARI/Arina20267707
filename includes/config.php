<?php
// config.php در includes/
session_start();
// تنظیمات دیتابیس
define('DB_HOST', 'localhost');
define('DB_NAME', 'avineh');
define('DB_USER', 'root');
define('DB_PASS', '');
// اتصال به دیتابیس
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("خطا در اتصال به دیتابیس: " . $e->getMessage());
}
// تابع برای پاکسازی ورودی‌ها
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
// مقداردهی اولیه سبد خرید در session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
// اطلاعات محصولات (با دیتابیس واقعی جایگزین شود)
$products = [
    1 => ['id' => 1, 'name' => 'گردنبند مروارید طبیعی', 'price' => 850000, 'image' => 'j1.jpg', 'category' => 'زیورآلات'],
    2 => ['id' => 2, 'name' => 'گردنبند نقره با سنگ آبی', 'price' => 450000, 'image' => 'j2.jpg', 'category' => 'زیورآلات'],
    3 => ['id' => 3, 'name' => 'گردنبند طلای سفید الماس‌نما', 'price' => 320000, 'image' => 'j3.jpg', 'category' => 'زیورآلات'],
    4 => ['id' => 4, 'name' => 'گردنبند الماس طبیعی', 'price' => 1200000, 'image' => 'j4.jpg', 'category' => 'زیورآلات'],
    5 => ['id' => 5, 'name' => 'گردنبند نقره دست‌ساز', 'price' => 280000, 'image' => 'j5.jpg', 'category' => 'زیورآلات'],
    6 => ['id' => 6, 'name' => 'گردنبند طلای 24 عیار', 'price' => 8500000, 'image' => 'g1.jpg', 'category' => 'طلاها'],
    7 => ['id' => 7, 'name' => 'گردنبند طلا عروس', 'price' => 12500000, 'image' => 'g2.jpg', 'category' => 'طلاها'],
    8 => ['id' => 8, 'name' => 'گردنبند طلای ساده', 'price' => 3200000, 'image' => 'g3.jpg', 'category' => 'طلاها'],
    9 => ['id' => 9, 'name' => 'گردنبند طلای کامل', 'price' => 25000000, 'image' => 'g4.jpg', 'category' => 'طلاها'],
    10 => ['id' => 10, 'name' => 'پلاک طلا اسم‌نویس', 'price' => 1800000, 'image' => 'g5.jpg', 'category' => 'طلاها'],
    11 => ['id' => 11, 'name' => 'ست نقره کامل', 'price' => 1950000, 'image' => 's1.jpg', 'category' => 'نقره‌جات'],
    12 => ['id' => 12, 'name' => 'گردنبند نقره مردانه', 'price' => 850000, 'image' => 's2.jpg', 'category' => 'نقره‌جات'],
    13 => ['id' => 13, 'name' => 'گردنبند نقره گل‌برگ', 'price' => 420000, 'image' => 's3.jpg', 'category' => 'نقره‌جات'],
    14 => ['id' => 14, 'name' => 'گردنبند نقره عقیق', 'price' => 680000, 'image' => 's4.jpg', 'category' => 'نقره‌جات'],
    15 => ['id' => 15, 'name' => 'گردنبند نقره ماه', 'price' => 350000, 'image' => 's5.jpg', 'category' => 'نقره‌جات']
];
?>