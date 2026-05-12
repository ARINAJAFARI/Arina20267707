<?php
require_once 'includes/config.php';

// اگر کاربر قبلاً لاگین کرده باشد
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$errors = [];
$success = '';

// پردازش فرم ثبت‌نام
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = sanitize($_POST['phone']);
    
    // اعتبارسنجی
    if(empty($username)) $errors[] = 'نام کاربری الزامی است';
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ایمیل معتبر الزامی است';
    if(empty($password)) $errors[] = 'رمز عبور الزامی است';
    if($password !== $confirm_password) $errors[] = 'رمز عبور و تکرار آن یکسان نیستند';
    if(strlen($password) < 6) $errors[] = 'رمز عبور باید حداقل 6 کاراکتر باشد';
    
    // بررسی تکراری نبودن نام کاربری و ایمیل
    if(empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if($stmt->rowCount() > 0) {
            $errors[] = 'نام کاربری یا ایمیل قبلاً ثبت شده است';
        }
    }
    
    // ثبت کاربر در صورت عدم وجود خطا
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, phone) VALUES (?, ?, ?, ?)");
        
        if($stmt->execute([$username, $email, $hashed_password, $phone])) {
            $success = 'ثبت‌نام با موفقیت انجام شد. اکنون می‌توانید وارد شوید.';
            
            // پاک کردن فرم
            $_POST = [];
        } else {
            $errors[] = 'خطا در ثبت‌نام. لطفاً مجدداً تلاش کنید.';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2 class="form-title">ایجاد حساب کاربری</h2>
    
    <?php if(!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">نام کاربری:</label>
            <input type="text" id="username" name="username" class="form-control" 
                   value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="email">ایمیل:</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="phone">تلفن همراه (اختیاری):</label>
            <input type="tel" id="phone" name="phone" class="form-control" 
                   value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">رمز عبور:</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">تکرار رمز عبور:</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> ثبت‌نام
            </button>
        </div>
        
        <div class="form-links">
            <a href="login.php">قبلاً ثبت‌نام کرده‌اید؟ وارد شوید</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>