<?php
// order_success.php
session_start();

if (!isset($_SESSION['last_order'])) {
    header('Location: index.php');
    exit();
}

$order = $_SESSION['last_order'];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سفارش با موفقیت ثبت شد - Avineh</title>
    <style>
    .success-container {
        max-width: 600px;
        margin: 100px auto;
        padding: 40px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
    }
    
    .success-icon {
        font-size: 80px;
        color: #2ecc71;
        margin-bottom: 20px;
    }
    
    .success-title {
        color: #2c3e50;
        margin-bottom: 20px;
    }
    
    .order-details {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        margin: 30px 0;
        text-align: right;
    }
    
    .order-detail {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #ddd;
    }
    
    .btn-home {
        display: inline-block;
        padding: 12px 30px;
        background-color: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 600;
        margin-top: 20px;
    }
    
    .btn-home:hover {
        background-color: #2980b9;
    }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="success-title">سفارش شما با موفقیت ثبت شد!</h1>
        <p>از خرید شما سپاسگزاریم. سفارش شما در حال پردازش است.</p>
        
        <div class="order-details">
            <div class="order-detail">
                <strong>شماره سفارش:</strong> <?php echo $order['order_number']; ?>
            </div>
            <div class="order-detail">
                <strong>نام:</strong> <?php echo $order['name']; ?>
            </div>
            <div class="order-detail">
                <strong>ایمیل:</strong> <?php echo $order['email']; ?>
            </div>
            <div class="order-detail">
                <strong>تلفن:</strong> <?php echo $order['phone']; ?>
            </div>
            <div class="order-detail">
                <strong>مبلغ کل:</strong> <?php echo number_format($order['total']); ?> تومان
            </div>
            <div class="order-detail">
                <strong>تاریخ سفارش:</strong> <?php echo $order['date']; ?>
            </div>
        </div>
        
        <p>پیام تأیید به ایمیل شما ارسال خواهد شد.</p>
        
        <a href="index.php" class="btn-home">
            <i class="fas fa-home"></i> بازگشت به صفحه اصلی
        </a>
    </div>
</body>
</html>