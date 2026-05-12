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
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'محصول از سبد خرید حذف شد'
    ]);
} else {
    header('HTTP/1.0 403 Forbidden');
    echo 'دسترسی غیرمجاز';
}
?>