<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if (isset($_GET['approve'])) {
    $uid = (int)$_GET['approve'];
    $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?")->execute([$uid]);
    header('Location: admin-students.php');
    exit;
}
if (isset($_GET['reject'])) {
    $uid = (int)$_GET['reject'];
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$uid]);
    header('Location: admin-students.php');
    exit;
}

$students = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Approvals | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 1000px; margin: 35px auto; }
        table { width: 100%; border-collapse: collapse; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e5eaf3; }
        th, td { padding: 14px 18px; border-bottom: 1px solid #e5eaf3; text-align: left; font-size: 14px; }
        th { background: #f8faff; color: #53627a; }
        body.dark-mode table { background: #172235; border-color: #34445c; }
        body.dark-mode th { background: #101827; color: #cbd5e1; }
        body.dark-mode td { color: #f1f5f9; border-bottom-color: #34445c; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>Student Approvals</h1>
        <p class="subtitle" style="color:#64748b;margin-bottom:20px;">Approve or reject pending student registrations.</p>

        <table>
            <thead>
                <tr>
                    <th>Enrollment</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['student_id']) ?></strong></td>
                        <td><?= htmlspecialchars($s['full_name']) ?></td>
                        <td><?= htmlspecialchars($s['email']) ?></td>
                        <td><?= htmlspecialchars($s['department']) ?></td>
                        <td><?= $s['is_verified'] ? '<span style="color:#166534;font-weight:600;">Approved</span>' : '<span style="color:#b91c1c;font-weight:600;">Pending</span>' ?></td>
                        <td>
                            <?php if (!$s['is_verified']): ?>
                                <a href="admin-students.php?approve=<?= $s['id'] ?>" style="color:#166534;font-weight:600;margin-right:10px;">Approve</a>
                            <?php endif; ?>
                            <?php if ($s['role'] !== 'admin'): ?>
                                <a href="admin-students.php?reject=<?= $s['id'] ?>" style="color:#b91c1c;font-weight:600;">Remove</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>