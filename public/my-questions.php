<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('my-questions.php');

$uid = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM questions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Questions | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 900px; margin: 35px auto; }
        .q-item { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 12px; padding: 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }
        .q-item h3 a { color: #172b4d; text-decoration: none; }
        .q-item h3 a:hover { color: #3569e8; }
        .badge { background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        body.dark-mode .q-item { background: #172235; border-color: #34445c; }
        body.dark-mode .q-item h3 a { color: #f1f5f9; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>My Questions</h1>
        <p class="subtitle" style="color:#64748b;margin-bottom:20px;">Manage the doubts and academic threads you have posted.</p>

        <?php if (!empty($questions)): ?>
            <?php foreach ($questions as $q): ?>
                <div class="q-item">
                    <div>
                        <h3><a href="question-details.php?id=<?= $q['id'] ?>"><?= htmlspecialchars($q['title']) ?></a></h3>
                        <p style="font-size:13px;color:#64748b;margin-top:4px;">Category: <?= htmlspecialchars($q['category']) ?> &bull; <?= htmlspecialchars($q['created_at']) ?></p>
                    </div>
                    <span class="badge"><?= strtoupper($q['status']) ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="q-item"><p style="color:#64748b;">You haven't asked any questions yet. <a href="ask-question.php" style="color:#3569e8;">Ask your first question →</a></p></div>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>