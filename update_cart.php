<?php
require_once 'includes/config.php';

// فقط برای درخواست‌های AJAX
if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
   strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    
    if(!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'لطفاً ابتدا وارد شوید']);
        exit();
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $product_id = intval($data['product_id']);
    $quantity = intval($data['quantity']);
    $user_id = $_SESSION['user_id'];
    
    // اعتبارسنجی
    if($quantity < 1 || $quantity > 10) {
        echo json_encode(['success' => false, 'message' => 'تعداد نامعتبر است']);
        exit();
    }
    
    // بررسی موجودی
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if(!$product || $product['stock'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'موجودی کافی نیست']);
        exit();
    }
    
    // به‌روزرسانی
    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$quantity, $user_id, $product_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'سبد خرید به‌روزرسانی شد'
    ]);
} else {
    header('HTTP/1.0 403 Forbidden');
    echo 'دسترسی غیرمجاز';
}
?>