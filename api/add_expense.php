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
$amount = floatval($_POST['amount'] ?? 0);
$categoryId = intval($_POST['category_id'] ?? 0);
$note = trim($_POST['note'] ?? '');

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Summani kiriting']);
    exit;
}

if ($categoryId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Kategoriyani tanlang']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, category_id, amount, note) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $categoryId, $amount, $note]);
    
    echo json_encode(['success' => true, 'message' => 'Xarajat qo\'shildi', 'id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Xatolik yuz berdi']);
}
