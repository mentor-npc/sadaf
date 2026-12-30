<?php
// SADAF - Database Configuration
// OpenServer uchun sozlangan

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'sadaf';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Bazaga ulanib bo\'lmadi');
}

// Session boshlash
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Foydalanuvchi tekshirish funksiyasi
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Foydalanuvchi ma'lumotlarini olish
function getCurrentUser($pdo) {
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
?>
