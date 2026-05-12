<?php
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاها - فروشگاه Avineh</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    .page-container {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .page-title {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4af37;
    }
    
    .page-title h1 {
        font-size: 36px;
        color: #2b023bff;
        margin-bottom: 10px;
    }
    
    .page-title p {
        font-size: 18px;
        color: #333;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }
    
    .product-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
    }
    .product-image {
        height: 200px;
        overflow: hidden;
        position: relative;
    }
    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gold-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #d4af37;
        color: white;
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 600;
    }
    .product-info {
        padding: 20px;
    }
    .product-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
        height: 50px;
        overflow: hidden;
    }
    .product-price {
        font-size: 22px;
        font-weight: 700;
        color: #d4af37;
        margin-bottom: 15px;
    }
    .product-actions {
        display: flex;
        gap: 10px;
    }
    .btn-add-to-cart, .btn-view-details {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        text-decoration: none;
        font-size: 14px;
    }
    .btn-add-to-cart {
        background-color: #1a001a;
        color: white;
    }
    .btn-view-details {
        background-color: #1a001a;
        color: white;
    }
    .btn-add-to-cart:hover {
        background-color: #1a001a;
    }
    .btn-view-details:hover {
        background-color: #1a001a;
    }
    .navigation-buttons {
        text-align: center;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .back-to-home {
        display: inline-block;
        padding: 10px 30px;
        background-color: #1a001a;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 500;
    }
    .back-to-home:hover {
        background-color: #1a001a;
    }
    </style>
</head>
<body>
    <header style="background: #1a001a; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px; display: flex; justify-content: space-between; align-items: center;">
            <a href="../index.php" style="text-decoration: none;">
                <h1 style="color: #d4af37; margin: 0;">Avineh</h1>
                <p style="color: #666; margin: 0; font-size: 14px;">فروشگاه جواهرات و زیورآلات</p>
            </a>
            
            <nav>
                <a href="../categories/jewelry.php" style="margin-left: 15px; text-decoration: none; color: #666; font-weight: 500;">زیورآلات</a>
                <a href="../categories/gold.php" style="margin-left: 15px; text-decoration: none; color: #666; font-weight: 500;">طلاها</a>
                <a href="../categories/silver.php" style="margin-left: 15px; text-decoration: none; color: #666; font-weight: 500;">نقره‌جات</a>
                <a href="../cart.php" style="margin-left: 15px; text-decoration: none; color: #666; font-weight: 500;">سبد خرید</a>
                <a href="../login.php" style="margin-left: 15px; text-decoration: none; background-color: #b9b100; color: white; padding: 8px 15px; border-radius: 5px;">خروج</a>
            </nav>
        </div>
    </header>

    <div class="page-container">
        <div class="page-title">
            <h1>طلاها</h1>
            <p>طلاهای 18 و 24 عیار با طراحی‌های مدرن و کلاسیک</p>
        </div>

        <div class="products-grid">
            <?php 
            $gold_images = ['6.jpeg', '7.jpeg', '8.jpeg', '9.jpeg', '10.jpeg'];
            $gold_names = [
                'گردنبند طلای 24 عیار',
                'گردنبند طلا عروس',
                'گردنبند طلای ساده',
                'سرویس طلای کامل',
                '  گردنبند ترنج'
            ];
            $gold_prices = [8500000, 12500000, 3200000, 25000000, 1800000];
            $gold_descriptions = [
                'گردنبند طلای خالص 24 عیار با طراحی ساده',
                'گردنبند طلای عروس با طراحی مدرن',
                'گردنبند طلای 18 عیار ساده',
                'سرویس کامل طلا شامل گوشواره و گردنبند',
                'گردنبند با قابلیت حک اسم'
            ];
            
            for($i = 0; $i < 5; $i++): 
            ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="../images/products/<?php echo $gold_images[$i]; ?>" 
                         alt="<?php echo $gold_names[$i]; ?>">
                    <span class="gold-badge">طلای خالص</span>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo $gold_names[$i]; ?></h3>
                    <div class="product-price"><?php echo number_format($gold_prices[$i]); ?> تومان</div>
                    <p style="color: #666; font-size: 14px; margin-bottom: 15px; height: 40px;"><?php echo $gold_descriptions[$i]; ?></p>
                    <div class="product-actions">
                        <button class="btn-add-to-cart" onclick="addToCart(<?php echo $i + 6; ?>)">
                            <i class="fas fa-cart-plus"></i> افزودن به سبد
                        </button>
                        <a href="../product_details.php?id=<?php echo $i + 6; ?>" class="btn-view-details">
                            <i class="fas fa-info-circle"></i> جزئیات
                        </a>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>

        <div class="navigation-buttons">
            <a href="../index.php" class="back-to-home">
                <i class="fas fa-home"></i> بازگشت به صفحه اصلی
            </a>
        </div>
    </div>
    <footer style="background-color: #1a001a; color: white; padding: 30px 0; margin-top: 50px;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px; text-align: center;">
            <p>© 2024 کلیه حقوق برای فروشگاه Avineh محفوظ است.</p>
            <p>شماره تماس: 09224657707 | ایمیل: arina.jafari7707@gmail.com</p>
        </div>
    </footer>

    <script>
    function addToCart(productId) {
        alert('محصول ' + productId + ' به سبد خرید اضافه شد (این یک پیام نمونه است)');
    }
    </script>
</body>
</html>