<?php
require_once 'includes/config.php';

$message = '';
$message_type = '';

// پردازش فرم بازیابی
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'لطفاً یک ایمیل معتبر وارد کنید';
        $message_type = 'error';
    } else {
        // بررسی وجود ایمیل در سیستم
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user) {
            // در یک سیستم واقعی، اینجا یک ایمیل بازیابی ارسال می‌شود
            // برای نمونه، فقط یک پیام نمایش می‌دهیم
            $message = 'دستورالعمل بازیابی رمز عبور به ایمیل شما ارسال شد.';
            $message_type = 'success';
        } else {
            $message = 'ایمیل وارد شده در سیستم ثبت نشده است.';
            $message_type = 'error';
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container">
    <h2 class="form-title">بازیابی رمز عبور</h2>
    
    <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="email">ایمیل خود را وارد کنید:</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" 
                   required>
            <small class="form-text">دستورالعمل بازیابی رمز عبور به این ایمیل ارسال خواهد شد.</small>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn-submit">
                <i class="fas fa-key"></i> ارسال لینک بازیابی
            </button>
        </div>
        
        <div class="form-links">
            <a href="login.php">بازگشت به صفحه ورود</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>