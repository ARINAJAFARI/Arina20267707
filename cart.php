<?php
// cart.php - نسخه نهایی
session_start();

// ایجاد سبد خرید اگر وجود ندارد
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// حذف محصول
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['message'] = 'محصول حذف شد';
            $_SESSION['message_type'] = 'success';
            break;
        }
    }
    
    $_SESSION['cart'] = array_values($_SESSION['cart']); // بازسازی اندیس
    header('Location: cart.php');
    exit();
}

// خالی کردن سبد
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    $_SESSION['message'] = 'سبد خرید خالی شد';
    $_SESSION['message_type'] = 'success';
    header('Location: cart.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سبد خرید - Avineh</title>
    <style>
    body {
        font-family: 'Vazirmatn', sans-serif;
        margin: 0;
        padding: 20px;
        background: #f5f5f5;
    }
    
    .container {
        max-width: 1000px;
        margin: auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    h1 {
        color: #333;
        text-align: center;
        border-bottom: 3px solid #d4af37;
        padding-bottom: 10px;
    }
    
    .message {
        padding: 15px;
        margin: 20px 0;
        border-radius: 5px;
        text-align: center;
    }
    
    .success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .empty-cart {
        text-align: center;
        padding: 40px;
        color: #666;
    }
    
    .empty-cart i {
        font-size: 60px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .cart-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    
    .cart-table th {
        background: #2c3e50;
        color: white;
        padding: 15px;
        text-align: center;
    }
    
    .cart-table td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }
    
    .cart-table tr:hover {
        background: #f9f9f9;
    }
    
    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .product-info img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #eee;
    }
    
    .actions {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 30px;
    }
    
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        font-weight: 500;
    }
    
    .btn-continue {
        background: #3498db;
        color: white;
    }
    
    .btn-clear {
        background: #e74c3c;
        color: white;
    }
    
    .btn-checkout {
        background: #27ae60;
        color: white;
    }
    
    .btn-remove {
        background: #e74c3c;
        color: white;
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 3px;
        text-decoration: none;
    }
    
    .total {
        text-align: right;
        font-size: 20px;
        font-weight: bold;
        color: #d4af37;
        margin: 20px 0;
        padding: 10px;
        border-top: 2px solid #eee;
    }
    
   
    .cart-count {
        background: #d4af37;
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 12px;
        margin-right: 5px;
    }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>


    
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> سبد خرید شما</h1>
        
        <?php if(isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <?php 
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if(empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>سبد خرید شما خالی است</h2>
                <p>هنوز هیچ محصولی به سبد خرید خود اضافه نکرده‌اید.</p>
                <a href="index.php" class="btn btn-continue">
                    <i class="fas fa-store"></i> مشاهده محصولات
                </a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>قیمت</th>
                        <th>تعداد</th>
                        <th>جمع</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach($_SESSION['cart'] as $item): 
                        $item_total = $item['price'] * $item['quantity'];
                        $total += $item_total;
                    ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="images/products/j<?php echo min($item['id'], 5); ?>.jpg" 
                                     alt="<?php echo $item['name']; ?>">
                                <div>
                                    <strong><?php echo $item['name']; ?></strong><br>
                                    <small>کد: <?php echo $item['id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?php echo number_format($item['price']); ?> تومان</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><strong><?php echo number_format($item_total); ?> تومان</strong></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                               class="btn-remove"
                               onclick="return confirm('حذف شود؟')">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                جمع کل: <?php echo number_format($total); ?> تومان
            </div>
            
            <div class="actions">
                <a href="index.php" class="btn btn-continue">
                    <i class="fas fa-arrow-left"></i> ادامه خرید
                </a>
                <a href="cart.php?clear=1" class="btn btn-clear"
                   onclick="return confirm('کل سبد خرید خالی شود؟')">
                    <i class="fas fa-trash-alt"></i> خالی کردن سبد
                </a>
                <a href="checkout.php" class="btn btn-checkout">
                    <i class="fas fa-credit-card"></i> پرداخت
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
    // نمایش تعداد محصولات در عنوان تب مرورگر
    document.title = "سبد خرید (" + <?php echo count($_SESSION['cart']); ?> + ") - Avineh";
    </script>
</body>
</html>