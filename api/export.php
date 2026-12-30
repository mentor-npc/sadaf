<?php
require_once '../config/db.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'expenses'; // expenses yoki incomes

// CSV header
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $type . '_' . date('Y-m-d') . '.csv"');

// UTF-8 BOM (Excel uchun)
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

if ($type === 'expenses') {
    // Xarajatlar eksporti
    fputcsv($output, ['Sana', 'Kategoriya', 'Summa (so\'m)', 'Izoh'], ';');
    
    $stmt = $pdo->prepare("
        SELECT e.created_at, c.name as category_name, e.amount, e.note 
        FROM expenses e 
        JOIN categories c ON e.category_id = c.id 
        WHERE e.user_id = ? 
        ORDER BY e.created_at DESC
    ");
    $stmt->execute([$userId]);
    
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            date('d.m.Y H:i', strtotime($row['created_at'])),
            $row['category_name'],
            number_format($row['amount'], 0, '', ''),
            $row['note'] ?: ''
        ], ';');
    }
} else {
    // Daromadlar eksporti
    fputcsv($output, ['Sana', 'Kategoriya', 'Summa (so\'m)', 'Izoh'], ';');
    
    $stmt = $pdo->prepare("
        SELECT i.created_at, c.name as category_name, i.amount, i.note 
        FROM incomes i 
        JOIN income_categories c ON i.category_id = c.id 
        WHERE i.user_id = ? 
        ORDER BY i.created_at DESC
    ");
    $stmt->execute([$userId]);
    
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            date('d.m.Y H:i', strtotime($row['created_at'])),
            $row['category_name'],
            number_format($row['amount'], 0, '', ''),
            $row['note'] ?: ''
        ], ';');
    }
}

fclose($output);
exit;
