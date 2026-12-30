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
$incomeId = intval($_POST['id'] ?? 0);

if ($incomeId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Noto\'g\'ri ID']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM incomes WHERE id = ? AND user_id = ?");
    $stmt->execute([$incomeId, $userId]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Daromad o\'chirildi']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Daromad topilmadi']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Xatolik yuz berdi']);
}
