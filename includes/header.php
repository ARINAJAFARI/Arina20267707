<?php
// اگر کاربر لاگین کرده باشد
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فروشگاه Avineh - جواهرات و زیورآلات</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- نوار هدر -->
    <header class="header">
        <div class="container">
            <!-- لوگو -->
            <div class="logo">
                <a href="index.php">
                    <h1>Avineh</h1>
                    <p>فروشگاه جواهرات و زیورآلات</p>
                </a>
            </div>
            <!-- منوی ناوبری -->
            <nav class="navbar">
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> صفحه اصلی</a></li>
                    <li class="dropdown">
                        <a href="#"><i class="fas fa-gem"></i> دسته‌بندی‌ها <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-content">
                            <a href="categories/jewelry.php">بدلیجات</a>
                            <a href="categories/gold.php">طلاها</a>
                            <a href="categories/silver.php">نقره‌جات</a>
                        </div>
                    </li>
                    <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> سبد خرید</a></li>  
                    <!-- بخش کاربر -->
                    <li class="user-section">
                        <?php if($is_logged_in): ?>
                            <span class="welcome">خوش آمدید، <?php echo $username; ?></span>
                            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> ورود</a>
                        <?php else: ?>
                            <a href="login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> ورود</a>
                            <a href="register.php" class="register-btn">ثبت‌نام</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <!-- پیام‌های سیستم -->
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
            <?php 
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
            ?>
        </div>
    <?php endif; ?>
    <main class="container">