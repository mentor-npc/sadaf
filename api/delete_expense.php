<?php
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Avtorizatsiya talab qilinadi']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Noto\'g\'ri so\'rov']);
    exit;
}

$userId = $_SESSION['user_id'];
$expenseId = intval($_POST['id'] ?? 0);

if ($expenseId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Xarajat topilmadi']);
    exit;
}

try {
    // Faqat o'z xarajatini o'chirish mumkin
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->execute([$expenseId, $userId]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Xarajat o\'chirildi']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Xarajat topilmadi yoki o\'chirishga ruxsat yo\'q']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Xatolik yuz berdi']);
}
