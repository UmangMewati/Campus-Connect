<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repId  = (int)($_POST['report_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($repId > 0) {
        $rStmt = $pdo->prepare("SELECT * FROM content_reports WHERE id = ?");
        $rStmt->execute([$repId]);
        $rep = $rStmt->fetch();

        if ($rep) {
            if ($action === 'dismiss') {
                $pdo->prepare("UPDATE content_reports SET status = 'dismissed' WHERE id = ?")->execute([$repId]);
            } elseif ($action === 'remove') {
                if ($rep['target_type'] === 'question') {
                    $pdo->prepare("UPDATE questions SET status = 'hidden' WHERE id = ?")->execute([$rep['target_id']]);
                } else {
                    $pdo->prepare("DELETE FROM answers WHERE id = ?")->execute([$rep['target_id']]);
                }
                $pdo->prepare("UPDATE content_reports SET status = 'removed' WHERE id = ?")->execute([$repId]);
            }
        }
    }
    header('Location: admin-moderation.php');
    exit;
}

$reports = $pdo->query("
    SELECT r.*, rep_u.full_name AS reporter_name
    FROM content_reports r
    JOIN users rep_u ON r.reporter_id = rep_u.id
    WHERE r.status = 'pending'
    ORDER BY r.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Moderation | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 1000px; margin: 35px auto; }
        .card { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 22px; margin-bottom: 16px; }
        .badge { background: #fee2e2; color: #b91c1c; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        body.dark-mode .card { background: #172235; border-color: #34445c; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>Content Moderation Queue</h1>
        <p style="color:#64748b;margin-bottom:20px;">Inspect flagged questions and answers (with real author identity) and take action.</p>

        <?php if (!empty($reports)): ?>
            <?php foreach ($reports as $r):
                $excerpt = 'Content removed';
                $trueAuthor = 'Unknown';
                if ($r['target_type'] === 'question') {
                    $q = $pdo->prepare("SELECT q.title, q.details, u.full_name, u.student_id FROM questions q JOIN users u ON q.user_id = u.id WHERE q.id = ?");
                    $q->execute([$r['target_id']]);
                    if ($row = $q->fetch()) {
                        $excerpt = $row['title'] . ' — ' . $row['details'];
                        $trueAuthor = $row['full_name'] . ' (' . $row['student_id'] . ')';
                    }
                } else {
                    $a = $pdo->prepare("SELECT a.body, u.full_name, u.student_id FROM answers a JOIN users u ON a.user_id = u.id WHERE a.id = ?");
                    $a->execute([$r['target_id']]);
                    if ($row = $a->fetch()) {
                        $excerpt = $row['body'];
                        $trueAuthor = $row['full_name'] . ' (' . $row['student_id'] . ')';
                    }
                }
            ?>
                <div class="card">
                    <span class="badge"><?= strtoupper(htmlspecialchars($r['target_type'])) ?> REPORT</span>
                    <p style="font-size:13px;color:#64748b;margin-top:10px;">
                        Reported by <strong><?= htmlspecialchars($r['reporter_name']) ?></strong> &bull;
                        True Author: <strong><?= htmlspecialchars($trueAuthor) ?></strong>
                    </p>
                    <p style="margin:10px 0;font-weight:600;color:#172b4d;">Reason: <?= htmlspecialchars($r['reason']) ?></p>
                    <p style="background:#f8faff;padding:12px;border-radius:8px;font-size:14px;color:#334155;margin-bottom:14px;">
                        "<?= htmlspecialchars(mb_strimwidth($excerpt, 0, 260, '...')) ?>"
                    </p>
                    <form method="POST" style="display:flex;gap:10px;">
                        <input type="hidden" name="report_id" value="<?= $r['id'] ?>">
                        <button type="submit" name="action" value="dismiss" class="secondary-btn" style="border:none;padding:9px 16px;cursor:pointer;">Dismiss Report</button>
                        <button type="submit" name="action" value="remove" style="background:#dc2626;color:#fff;border:none;padding:9px 16px;border-radius:8px;font-weight:600;cursor:pointer;">Remove Content</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card"><p style="color:#64748b;">All clear! No pending content reports.</p></div>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>