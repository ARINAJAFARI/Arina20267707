<?php
// checkout.php
session_start();

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// محاسبه جمع کل
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// پردازش فرم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    
    // در اینجا معمولاً سفارش در دیتابیس ذخیره می‌شود
    // برای نمونه، فقط یک پیام نمایش می‌دهیم
    
    // شماره سفارش تصادفی
    $order_number = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
    
    // ذخیره اطلاعات سفارش (در یک سیستم واقعی در دیتابیس ذخیره می‌شود)
    $_SESSION['last_order'] = [
        'order_number' => $order_number,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'total' => $total,
        'items' => $_SESSION['cart'],
        'date' => date('Y-m-d H:i:s')
    ];
    
    // خالی کردن سبد خرید
    $_SESSION['cart'] = [];
    
    // ریدایرکت به صفحه تأیید
    header('Location: order_success.php?order=' . $order_number);
    exit();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تکمیل سفارش - Avineh</title>
    <style>
    .checkout-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 15px;
    }
    
    .checkout-title {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 40px;
    }
    
    .checkout-form {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }
    
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }
    
    .order-summary {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #ddd;
    }
    
    .order-total {
        font-size: 20px;
        font-weight: 700;
        color: #d4af37;
        text-align: center;
        margin-top: 20px;
    }
    
    .btn-submit {
        width: 100%;
        padding: 15px;
        background-color: #2ecc71;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 20px;
    }
    
    .btn-submit:hover {
        background-color: #27ae60;
    }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h1 class="checkout-title">تکمیل سفارش</h1>
        
        <div class="order-summary">
            <h3>خلاصه سفارش شما:</h3>
            <?php foreach($_SESSION['cart'] as $item): ?>
            <div class="order-item">
                <span><?php echo $item['name']; ?> × <?php echo $item['quantity']; ?></span>
                <span><?php echo number_format($item['price'] * $item['quantity']); ?> تومان</span>
            </div>
            <?php endforeach; ?>
            <div class="order-total">جمع کل: <?php echo number_format($total); ?> تومان</div>
        </div>
        
        <form method="POST" action="" class="checkout-form">
            <div class="form-group">
                <label for="name">نام کامل:</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email">ایمیل:</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="phone">تلفن همراه:</label>
                <input type="tel" id="phone" name="phone" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="address">آدرس تحویل:</label>
                <textarea id="address" name="address" class="form-control" rows="4" required></textarea>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-check-circle"></i> تأیید و ثبت سفارش
            </button>
        </form>
    </div>
</body>
</html>