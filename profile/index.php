<?php
require_once '../config/db.php';

// Foydalanuvchi tekshirish
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$user = getCurrentUser($pdo);

// Kategoriyalarni olish
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$incomeCategories = $pdo->query("SELECT * FROM income_categories ORDER BY name")->fetchAll();

// Statistikalarni hisoblash
$userId = $_SESSION['user_id'];

// ==================== XARAJAT STATISTIKASI ====================
// Bugungi xarajat
$stmtDaily = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total 
    FROM expenses 
    WHERE user_id = ? 
      AND created_at >= CURDATE() 
      AND created_at < CURDATE() + INTERVAL 1 DAY
");
$stmtDaily->execute([$userId]);
$dailyExpense = $stmtDaily->fetch()['total'];

// Haftalik xarajat (dushanbadan yakshanbagacha)
$stmtWeekly = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM expenses
    WHERE user_id = ?
      AND created_at >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
      AND created_at < DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
");
$stmtWeekly->execute([$userId]);
$weeklyExpense = $stmtWeekly->fetch()['total'];

// Oylik xarajat
$stmtMonthly = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM expenses
    WHERE user_id = ?
      AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
      AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
");
$stmtMonthly->execute([$userId]);
$monthlyExpense = $stmtMonthly->fetch()['total'];

// Yillik xarajat
$stmtYearly = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM expenses
    WHERE user_id = ?
      AND created_at >= DATE_FORMAT(CURDATE(), '%Y-01-01')
      AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-01-01'), INTERVAL 1 YEAR)
");
$stmtYearly->execute([$userId]);
$yearlyExpense = $stmtYearly->fetch()['total'];

// ==================== DAROMAD STATISTIKASI ====================
// Bugungi daromad
$stmtDailyIncome = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total 
    FROM incomes 
    WHERE user_id = ? 
      AND created_at >= CURDATE() 
      AND created_at < CURDATE() + INTERVAL 1 DAY
");
$stmtDailyIncome->execute([$userId]);
$dailyIncome = $stmtDailyIncome->fetch()['total'];

// Haftalik daromad
$stmtWeeklyIncome = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM incomes
    WHERE user_id = ?
      AND created_at >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
      AND created_at < DATE_ADD(DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY), INTERVAL 7 DAY)
");
$stmtWeeklyIncome->execute([$userId]);
$weeklyIncome = $stmtWeeklyIncome->fetch()['total'];

// Oylik daromad
$stmtMonthlyIncome = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM incomes
    WHERE user_id = ?
      AND created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
      AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
");
$stmtMonthlyIncome->execute([$userId]);
$monthlyIncome = $stmtMonthlyIncome->fetch()['total'];

// Yillik daromad
$stmtYearlyIncome = $pdo->prepare("
    SELECT COALESCE(SUM(amount),0) as total
    FROM incomes
    WHERE user_id = ?
      AND created_at >= DATE_FORMAT(CURDATE(), '%Y-01-01')
      AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-01-01'), INTERVAL 1 YEAR)
");
$stmtYearlyIncome->execute([$userId]);
$yearlyIncome = $stmtYearlyIncome->fetch()['total'];

// ==================== BALANS ====================
$monthlyBalance = $monthlyIncome - $monthlyExpense;

// ==================== CHART DATA ====================
// Kategoriya bo'yicha xarajatlar (Pie chart)
$stmtCategoryExpenses = $pdo->prepare("
    SELECT c.name, c.color, COALESCE(SUM(e.amount),0) as total
    FROM categories c
    LEFT JOIN expenses e ON c.id = e.category_id AND e.user_id = ? AND e.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01') AND e.created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
    GROUP BY c.id
    HAVING total > 0
    ORDER BY total DESC
");
$stmtCategoryExpenses->execute([$userId]);
$categoryExpenses = $stmtCategoryExpenses->fetchAll();

// So'nggi 6 oy statistikasi (Line chart)
$stmtMonthlyTrend = $pdo->prepare("
    SELECT DATE_FORMAT(created_at,'%Y-%m') as month, DATE_FORMAT(created_at,'%b') as month_name, SUM(amount) as total
    FROM expenses
    WHERE user_id = ? AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at,'%Y-%m')
    ORDER BY month ASC
");
$stmtMonthlyTrend->execute([$userId]);
$expenseTrend = $stmtMonthlyTrend->fetchAll();

$stmtIncomeTrend = $pdo->prepare("
    SELECT DATE_FORMAT(created_at,'%Y-%m') as month, DATE_FORMAT(created_at,'%b') as month_name, SUM(amount) as total
    FROM incomes
    WHERE user_id = ? AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at,'%Y-%m')
    ORDER BY month ASC
");
$stmtIncomeTrend->execute([$userId]);
$incomeTrend = $stmtIncomeTrend->fetchAll();

// So'nggi 20 ta xarajat va daromad
$stmtExpenses = $pdo->prepare("
    SELECT e.*, c.name as category_name, c.icon as category_icon, c.color as category_color
    FROM expenses e
    JOIN categories c ON e.category_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.created_at DESC
    LIMIT 20
");
$stmtExpenses->execute([$userId]);
$expenses = $stmtExpenses->fetchAll();

$stmtIncomes = $pdo->prepare("
    SELECT i.*, c.name as category_name, c.icon as category_icon, c.color as category_color
    FROM incomes i
    JOIN income_categories c ON i.category_id = c.id
    WHERE i.user_id = ?
    ORDER BY i.created_at DESC
    LIMIT 20
");
$stmtIncomes->execute([$userId]);
$incomes = $stmtIncomes->fetchAll();

// Chart uchun JSON
$chartCategoryLabels = json_encode(array_column($categoryExpenses,'name'));
$chartCategoryData = json_encode(array_map('floatval',array_column($categoryExpenses,'total')));
$chartCategoryColors = json_encode(array_column($categoryExpenses,'color'));

$chartMonths = json_encode(array_column($expenseTrend,'month_name'));
$chartExpenseData = json_encode(array_map('floatval',array_column($expenseTrend,'total')));
$chartIncomeData = json_encode(array_map('floatval',array_column($incomeTrend,'total')));
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - SADAF</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alohida profile.css faylini ulash -->
    <link rel="stylesheet" href="../assets/css/profile.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <span class="sidebar-logo-text">SADAF</span>
            </div>
        </div>
        
        <div class="sidebar-user">
            <div class="user-info">
                <div class="user-avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <div class="user-details">
                    <h3><?= htmlspecialchars($user['name']) ?></h3>
                    <p>@<?= htmlspecialchars($user['login']) ?></p>
                </div>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <a href="index.php" class="nav-item active">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            <a href="../index.html" class="nav-item">
                <i class="fas fa-home"></i>
                <span>Bosh sahifa</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <a href="../auth/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Chiqish</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div>
                <button class="mobile-menu-btn" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Xush kelibsiz, <?= htmlspecialchars($user['name']) ?>!</h1>
            </div>
            <div class="header-actions">
                <button class="btn btn-secondary" onclick="openModal()">
                    <i class="fas fa-user-edit"></i> Profilni tahrirlash
                </button>
                <button class="theme-toggle-btn" id="themeToggle">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>
            </div>
        </div>

        <!-- Balance Cards -->
        <div class="balance-grid">
            <div class="balance-card income">
                <div class="balance-icon">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
                <div class="balance-info">
                    <h3>Oylik daromad</h3>
                    <div class="balance-amount">+<?= number_format($monthlyIncome, 0, '', ' ') ?> so'm</div>
                </div>
            </div>
            <div class="balance-card expense">
                <div class="balance-icon">
                    <i class="fas fa-arrow-trend-down"></i>
                </div>
                <div class="balance-info">
                    <h3>Oylik xarajat</h3>
                    <div class="balance-amount">-<?= number_format($monthlyExpense, 0, '', ' ') ?> so'm</div>
                </div>
            </div>
            <div class="balance-card balance">
                <div class="balance-icon">
                    <i class="fas fa-scale-balanced"></i>
                </div>
                <div class="balance-info">
                    <h3>Oylik balans</h3>
                    <div class="balance-amount"><?= $monthlyBalance >= 0 ? '+' : '' ?><?= number_format($monthlyBalance, 0, '', ' ') ?> so'm</div>
                </div>
            </div>
        </div>

        <!-- Chart.js diagrammalar qo'shildi -->
        <!-- Charts Section -->
        <div class="charts-grid">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-chart-pie"></i> Kategoriya bo'yicha xarajatlar</h2>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <?php if (empty($categoryExpenses)): ?>
                        <div class="empty-state" style="padding: 20px;">
                            <p>Ma'lumot yo'q</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><i class="fas fa-chart-line"></i> 6 oylik trend</h2>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid - Xarajatlar -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Bugungi xarajat</span>
                    <div class="stat-icon orange">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($dailyExpense, 0, '', ' ') ?> <span>so'm</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Haftalik xarajat</span>
                    <div class="stat-icon purple">
                        <i class="fas fa-calendar-week"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($weeklyExpense, 0, '', ' ') ?> <span>so'm</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Oylik xarajat</span>
                    <div class="stat-icon cyan">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($monthlyExpense, 0, '', ' ') ?> <span>so'm</span></div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Yillik xarajat</span>
                    <div class="stat-icon green">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-value"><?= number_format($yearlyExpense, 0, '', ' ') ?> <span>so'm</span></div>
            </div>
        </div>

        <!-- Add Income Form -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><i class="fas fa-plus-circle" style="color: var(--success);"></i> Daromad qo'shish</h2>
            </div>
            <div class="card-body">
                <form id="incomeForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="incomeAmount">Summa (so'm)</label>
                            <input type="number" id="incomeAmount" name="amount" class="form-input" placeholder="1 000 000" required min="1">
                        </div>
                        <div class="form-group">
                            <label for="incomeCategory">Kategoriya</label>
                            <select id="incomeCategory" name="category_id" class="form-select" required>
                                <option value="">Tanlang...</option>
                                <?php foreach ($incomeCategories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="incomeNote">Izoh</label>
                            <input type="text" id="incomeNote" name="note" class="form-input" placeholder="Masalan: Yanvar oyi maoshi">
                        </div>
                    </div>
                    <button type="submit" class="btn-add" style="background: linear-gradient(135deg, #22c55e, #16a34a);">
                        <i class="fas fa-plus"></i> Daromad qo'shish
                    </button>
                </form>
            </div>
        </div>

        <!-- Add Expense Form -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><i class="fas fa-minus-circle" style="color: var(--danger);"></i> Xarajat qo'shish</h2>
            </div>
            <div class="card-body">
                <form id="expenseForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Summa (so'm)</label>
                            <input type="number" id="amount" name="amount" class="form-input" placeholder="500 000" required min="1">
                        </div>
                        <div class="form-group">
                            <label for="category">Kategoriya</label>
                            <select id="category" name="category_id" class="form-select" required>
                                <option value="">Tanlang...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="note">Izoh</label>
                            <input type="text" id="note" name="note" class="form-input" placeholder="Masalan: Oziq-ovqat xarajati">
                        </div>
                    </div>
                    <button type="submit" class="btn-add">
                        <i class="fas fa-plus"></i> Xarajat qo'shish
                    </button>
                </form>
            </div>
        </div>

        <!-- Incomes Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><i class="fas fa-arrow-up" style="color: var(--success);"></i> Daromadlar tarixi</h2>
                <a href="../api/export.php?type=incomes" class="btn btn-secondary">
                    <i class="fas fa-download"></i> CSV
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($incomes)): ?>
                    <div class="empty-state">
                        <i class="fas fa-coins"></i>
                        <h3>Daromadlar yo'q</h3>
                        <p>Yuqoridagi forma orqali birinchi daromadingizni qo'shing</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Sana</th>
                                    <th>Kategoriya</th>
                                    <th>Summa</th>
                                    <th>Izoh</th>
                                    <th>Amal</th>
                                </tr>
                            </thead>
                            <tbody id="incomesList">
                                <?php foreach ($incomes as $income): ?>
                                    <tr data-id="<?= $income['id'] ?>">
                                        <td><?= date('d.m.Y H:i', strtotime($income['created_at'])) ?></td>
                                        <td>
                                            <span class="category-badge" style="background: <?= $income['category_color'] ?>20; color: <?= $income['category_color'] ?>">
                                                <i class="fas <?= $income['category_icon'] ?>"></i>
                                                <?= htmlspecialchars($income['category_name']) ?>
                                            </span>
                                        </td>
                                        <td class="amount-income">+<?= number_format($income['amount'], 0, '', ' ') ?> so'm</td>
                                        <td class="note-text"><?= htmlspecialchars($income['note'] ?: '-') ?></td>
                                        <td>
                                            <button class="btn-delete" onclick="deleteIncome(<?= $income['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Expenses Table -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><i class="fas fa-arrow-down" style="color: var(--danger);"></i> Xarajatlar tarixi</h2>
                <a href="../api/export.php?type=expenses" class="btn btn-secondary">
                    <i class="fas fa-download"></i> CSV
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($expenses)): ?>
                    <div class="empty-state">
                        <i class="fas fa-receipt"></i>
                        <h3>Xarajatlar yo'q</h3>
                        <p>Yuqoridagi forma orqali birinchi xarajatingizni qo'shing</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Sana</th>
                                    <th>Kategoriya</th>
                                    <th>Summa</th>
                                    <th>Izoh</th>
                                    <th>Amal</th>
                                </tr>
                            </thead>
                            <tbody id="expensesList">
                                <?php foreach ($expenses as $expense): ?>
                                    <tr data-id="<?= $expense['id'] ?>">
                                        <td><?= date('d.m.Y H:i', strtotime($expense['created_at'])) ?></td>
                                        <td>
                                            <span class="category-badge" style="background: <?= $expense['category_color'] ?>20; color: <?= $expense['category_color'] ?>">
                                                <i class="fas <?= $expense['category_icon'] ?>"></i>
                                                <?= htmlspecialchars($expense['category_name']) ?>
                                            </span>
                                        </td>
                                        <td class="amount-expense">-<?= number_format($expense['amount'], 0, '', ' ') ?> so'm</td>
                                        <td class="note-text"><?= htmlspecialchars($expense['note'] ?: '-') ?></td>
                                        <td>
                                            <button class="btn-delete" onclick="deleteExpense(<?= $expense['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Profile Edit Modal -->
    <div class="modal-overlay" id="profileModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Profilni tahrirlash</h2>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="profileForm">
                    <div class="form-group">
                        <label>Login (o'zgartirib bo'lmaydi)</label>
                        <input type="text" class="form-input" value="<?= htmlspecialchars($user['login']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="editName">Ism</label>
                        <input type="text" id="editName" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="editPhone">Telefon raqami</label>
                        <input type="text" id="editPhone" name="phone" class="form-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+998 90 123 45 67">
                    </div>
                    <div class="form-group">
                        <label for="editPassword">Yangi parol (ixtiyoriy)</label>
                        <input type="password" id="editPassword" name="password" class="form-input" placeholder="Yangi parol kiriting">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Bekor qilish</button>
                <button type="submit" form="profileForm" class="btn btn-primary">Saqlash</button>
            </div>
        </div>
    </div>

    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        let isDark = true;
        
        themeToggle.addEventListener('click', () => {
            isDark = !isDark;
            document.body.classList.toggle('light-mode');
            themeIcon.className = isDark ? 'fas fa-moon' : 'fas fa-sun';
        });

        // Mobile Menu
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            mobileOverlay.classList.toggle('active');
        });
        
        mobileOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            mobileOverlay.classList.remove('active');
        });

        // Modal Functions
        function openModal() {
            document.getElementById('profileModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('profileModal').classList.remove('active');
        }

        // Chart.js - Kategoriya bo'yicha xarajatlar (Doughnut)
        const categoryLabels = <?= $chartCategoryLabels ?>;
        const categoryData = <?= $chartCategoryData ?>;
        const categoryColors = <?= $chartCategoryColors ?>;
        
        if (categoryData.length > 0) {
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryData,
                        backgroundColor: categoryColors,
                        borderColor: '#1e293b',
                        borderWidth: 3,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                color: '#94a3b8',
                                padding: 15,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + new Intl.NumberFormat('uz-UZ').format(context.raw) + " so'm";
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }

        // Chart.js - 6 oylik trend (Line)
        const trendMonths = <?= $chartMonths ?>;
        const expenseData = <?= $chartExpenseData ?>;
        const incomeData = <?= $chartIncomeData ?>;
        
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendMonths.length > 0 ? trendMonths : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Daromad',
                        data: incomeData.length > 0 ? incomeData : [0, 0, 0, 0, 0, 0],
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#22c55e',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    },
                    {
                        label: 'Xarajat',
                        data: expenseData.length > 0 ? expenseData : [0, 0, 0, 0, 0, 0],
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#ef4444',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#94a3b8',
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + new Intl.NumberFormat('uz-UZ').format(context.raw) + " so'm";
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { color: '#94a3b8' }
                    },
                    y: {
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { 
                            color: '#94a3b8',
                            callback: function(value) {
                                return new Intl.NumberFormat('uz-UZ', { notation: 'compact' }).format(value);
                            }
                        }
                    }
                }
            }
        });

        // Form Submissions
        document.getElementById('expenseForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('../api/add_expense.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Xatolik yuz berdi');
                }
            } catch (error) {
                alert('Server bilan bog\'lanishda xatolik');
            }
        });

        document.getElementById('incomeForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('../api/add_income.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Xatolik yuz berdi');
                }
            } catch (error) {
                alert('Server bilan bog\'lanishda xatolik');
            }
        });

        document.getElementById('profileForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('../api/update_profile.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Xatolik yuz berdi');
                }
            } catch (error) {
                alert('Server bilan bog\'lanishda xatolik');
            }
        });

        // Delete Functions
        async function deleteExpense(id) {
            if (!confirm("Haqiqatan ham o'chirmoqchimisiz?")) return;
            
            try {
                const response = await fetch('../api/delete_expense.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id
                });
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Xatolik yuz berdi');
                }
            } catch (error) {
                alert('Server bilan bog\'lanishda xatolik');
            }
        }

        async function deleteIncome(id) {
            if (!confirm("Haqiqatan ham o'chirmoqchimisiz?")) return;
            
            try {
                const response = await fetch('../api/delete_income.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id
                });
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Xatolik yuz berdi');
                }
            } catch (error) {
                alert('Server bilan bog\'lanishda xatolik');
            }
        }
    </script>
</body>
</html>
