<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$count = 0;
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $count = $result['count'];
}

echo json_encode([
    'success' => true,
    'count' => $count
]);
?>