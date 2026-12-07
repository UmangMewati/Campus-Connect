<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pendingStudents = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE is_verified = 0")->fetchColumn();
$totalQuestions = (int)$pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 1000px; margin: 35px auto; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 25px; }
        .stat-card { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 22px; }
        .stat-card h2 { font-size: 32px; color: #3569e8; margin-top: 6px; }
        body.dark-mode .stat-card { background: #172235; border-color: #34445c; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>Admin Dashboard</h1>
        <p class="subtitle" style="color:#64748b;margin-bottom:20px;">Manage student registrations and content moderation.</p>

        <div class="stats">
            <div class="stat-card">
                <p style="color:#64748b;font-size:13px;">Total Students</p>
                <h2><?= $totalStudents ?></h2>
            </div>
            <div class="stat-card">
                <p style="color:#64748b;font-size:13px;">Pending Approvals</p>
                <h2><?= $pendingStudents ?></h2>
            </div>
            <div class="stat-card">
                <p style="color:#64748b;font-size:13px;">Total Questions</p>
                <h2><?= $totalQuestions ?></h2>
            </div>
        </div>

        <div style="display:flex;gap:15px;">
            <a href="admin-students.php" class="primary-btn" style="text-decoration:none;">Manage Student Approvals →</a>
            <a href="admin-moderation.php" class="secondary-btn" style="text-decoration:none;">Content Moderation →</a>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>