<?php
require_once 'includes/config.php';

// اگر کاربر قبلاً لاگین کرده باشد، به صفحه اصلی هدایت شود
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

// پردازش فرم ورود
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    // اعتبارسنجی
    if(empty($username) || empty($password)) {
        $error = 'لطفاً نام کاربری و رمز عبور را وارد کنید';
    } else {
        // بررسی وجود کاربر
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])) {
            // ایجاد session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            
            $_SESSION['message'] = 'خوش آمدید ' . $user['username'];
            $_SESSION['message_type'] = 'success';
            
            // هدایت به صفحه اصلی
            header('Location: index.php');
            exit();
        } else {
            $error = 'نام کاربری یا رمز عبور اشتباه است';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2 class="form-title">ورود به حساب کاربری</h2>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">نام کاربری یا ایمیل:</label>
            <input type="text" id="username" name="username" class="form-control" 
                   value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="password">رمز عبور:</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt"></i> ورود
            </button>
        </div>
        
        <div class="form-links">
            <a href="forgot_password.php">رمز عبور خود را فراموش کرده‌اید؟</a> |
            <a href="register.php">حساب کاربری ندارید؟ ثبت‌نام کنید</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>