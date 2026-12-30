<?php
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($name) || empty($login) || empty($password)) {
        $error = 'Barcha majburiy maydonlarni to\'ldiring';
    } elseif (strlen($password) < 6) {
        $error = 'Parol kamida 6 ta belgidan iborat bo\'lishi kerak';
    } else {
        // Login mavjudligini tekshirish
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        
        if ($stmt->fetch()) {
            $error = 'Bu login allaqachon band';
        } else {
            // Foydalanuvchini yaratish
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (login, password, name, phone) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$login, $hashedPassword, $name, $phone])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                header('Location: ../profile/index.php');
                exit;
            } else {
                $error = 'Ro\'yxatdan o\'tishda xatolik yuz berdi';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ro'yxatdan O'tish - SADAF</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alohida auth.css faylini ulash -->
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
    <div class="auth-wrapper panel-active" id="authWrapper">
        <!-- Register Form -->
        <div class="auth-form-box register-form-box">
            <form action="register.php" method="POST">
                <h1>Ro'yxatdan O'tish</h1>
                <span>Yangi hisob yaratish</span>
                <?php if ($error): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <input type="text" name="name" class="auth-input" placeholder="To'liq ismingiz" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <input type="text" name="login" class="auth-input" placeholder="Login (username)" required value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
                <input type="tel" name="phone" class="auth-input" placeholder="Telefon raqami" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                <input type="password" name="password" class="auth-input" placeholder="Parol (kamida 6 belgi)" required>
                <button type="submit" class="auth-btn">Ro'yxatdan O'tish</button>
                <div class="mobile-switch">
                    <p>Hisobingiz bormi?</p>
                    <button type="button" id="mobileLoginBtn">Kirish</button>
                </div>
            </form>
        </div>

        <!-- Login Form -->
        <div class="auth-form-box login-form-box">
            <form action="login.php" method="POST">
                <h1>Xush Kelibsiz!</h1>
                <span>Hisobingizga kirish</span>
                <input type="text" name="login" class="auth-input" placeholder="Login" required>
                <input type="password" name="password" class="auth-input" placeholder="Parol" required>
                <button type="submit" class="auth-btn">Kirish</button>
                <div class="mobile-switch">
                    <p>Hisobingiz yo'qmi?</p>
                    <button type="button" id="mobileRegisterBtn">Ro'yxatdan O'tish</button>
                </div>
            </form>
        </div>

        <!-- Slide Panel -->
        <div class="slide-panel-wrapper">
            <div class="slide-panel">
                <div class="panel-content panel-content-left">
                    <h1>Xush Kelibsiz!</h1>
                    <p>SADAF tizimiga qaytganingizdan xursandmiz. Hisobingizga kirib, moliyangizni boshqarishda davom eting.</p>
                    <button type="button" class="transparent-btn" id="loginBtn">Kirish</button>
                </div>
                <div class="panel-content panel-content-right">
                    <h1>Salom, Do'st!</h1>
                    <p>Yangi hisobingizni yarating va moliyaviy erkinlikka birinchi qadamni qo'ying.</p>
                    <button type="button" class="transparent-btn" id="registerBtn">Ro'yxatdan O'tish</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const registerBtn = document.getElementById('registerBtn');
        const loginBtn = document.getElementById('loginBtn');
        const mobileRegisterBtn = document.getElementById('mobileRegisterBtn');
        const mobileLoginBtn = document.getElementById('mobileLoginBtn');
        const authWrapper = document.getElementById('authWrapper');

        registerBtn?.addEventListener('click', () => authWrapper.classList.add('panel-active'));
        loginBtn?.addEventListener('click', () => authWrapper.classList.remove('panel-active'));
        mobileRegisterBtn?.addEventListener('click', () => authWrapper.classList.add('panel-active'));
        mobileLoginBtn?.addEventListener('click', () => authWrapper.classList.remove('panel-active'));
    </script>
</body>
</html>
