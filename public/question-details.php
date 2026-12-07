<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: explore.php');
    exit;
}

$uid    = (int)($_SESSION['user_id'] ?? 0);
$isAdm  = (($_SESSION['role'] ?? '') === 'admin');
$msg    = '';

$stmt = $pdo->prepare("SELECT q.*, u.full_name FROM questions q JOIN users u ON q.user_id = u.id WHERE q.id = ? AND q.status = 'approved'");
$stmt->execute([$id]);
$question = $stmt->fetch();
if (!$question) {
    header('Location: explore.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireLogin('question-details.php?id=' . $id);

    if (isset($_POST['answer_body'])) {
        $body   = trim($_POST['answer_body']);
        $isAnon = isset($_POST['ans_anonymous']) ? 1 : 0;
        if ($body !== '') {
            $ins = $pdo->prepare("INSERT INTO answers (question_id, user_id, body, is_anonymous, likes_count, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
            $ins->execute([$id, $uid, $body, $isAnon]);
            $msg = 'Answer posted successfully!';
        }
    } elseif (isset($_POST['like_question'])) {
        try {
            $chk = $pdo->prepare("SELECT * FROM question_likes WHERE user_id = ? AND question_id = ?");
            $chk->execute([$uid, $id]);
            if (!$chk->fetch()) {
                $pdo->prepare("INSERT INTO question_likes (user_id, question_id) VALUES (?, ?)")->execute([$uid, $id]);
                $pdo->prepare("UPDATE questions SET likes_count = likes_count + 1 WHERE id = ?")->execute([$id]);
            }
        } catch (Throwable $e) {}
    } elseif (isset($_POST['accept_answer_id'])) {
        $ansId = (int)$_POST['accept_answer_id'];
        if ($uid === (int)$question['user_id'] || $isAdm) {
            $pdo->prepare("UPDATE answers SET is_accepted = 0 WHERE question_id = ?")->execute([$id]);
            $pdo->prepare("UPDATE answers SET is_accepted = 1 WHERE id = ? AND question_id = ?")->execute([$ansId, $id]);
            $msg = 'Marked as accepted solution!';
        }
    } elseif (isset($_POST['report_target_type'], $_POST['report_target_id'])) {
        $tType  = $_POST['report_target_type'] === 'answer' ? 'answer' : 'question';
        $tId    = (int)$_POST['report_target_id'];
        $reason = trim($_POST['report_reason'] ?? 'Inappropriate or spam content');
        if ($tId > 0) {
            $rep = $pdo->prepare("INSERT INTO content_reports (reporter_id, target_type, target_id, reason, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
            $rep->execute([$uid, $tType, $tId, $reason]);
            $msg = 'Report submitted to campus moderators.';
        }
    }

    // Refresh question counts
    $stmt->execute([$id]);
    $question = $stmt->fetch();
}

$ansStmt = $pdo->prepare("
    SELECT a.*, u.full_name
    FROM answers a
    JOIN users u ON a.user_id = u.id
    WHERE a.question_id = ?
    ORDER BY a.is_accepted DESC, a.likes_count DESC, a.created_at ASC
");
$ansStmt->execute([$id]);
$answers = $ansStmt->fetchAll();

$authorName = $question['is_anonymous'] ? 'Anonymous Student' : $question['full_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($question['title']) ?> | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 900px; margin: 35px auto; }
        .q-card, .ans-card { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 24px; margin-bottom: 20px; }
        .ans-card.accepted { border: 2px solid #22c55e; background: #f0fdf4; }
        .q-card h1 { font-size: 24px; color: #172b4d; margin-bottom: 10px; }
        .meta { font-size: 13px; color: #64748b; margin-bottom: 16px; }
        .badge { background: #edf3ff; color: #3569e8; padding: 4px 10px; border-radius: 20px; font-weight: 600; font-size: 12px; }
        .accepted-tag { background: #16a34a; color: #ffffff; padding: 4px 10px; border-radius: 20px; font-weight: 600; font-size: 12px; margin-left: 6px; }
        .body-text { font-size: 15px; color: #334155; line-height: 1.7; margin-bottom: 18px; }
        .btn-action { background: #edf3ff; color: #3569e8; border: none; padding: 8px 14px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px; }
        .btn-report { background: #fee2e2; color: #b91c1c; border: none; padding: 8px 14px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px; margin-left: 8px; }
        body.dark-mode .q-card, body.dark-mode .ans-card { background: #172235; border-color: #34445c; }
        body.dark-mode .ans-card.accepted { background: #132a24; border-color: #22c55e; }
        body.dark-mode .q-card h1 { color: #f1f5f9; }
        body.dark-mode .body-text { color: #cbd5e1; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <?php if ($msg): ?>
            <div style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:15px;font-weight:600;"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="q-card">
            <span class="badge"><?= htmlspecialchars($question['category']) ?></span>
            <h1 style="margin-top:10px;"><?= htmlspecialchars($question['title']) ?></h1>
            <div class="meta">Asked by <strong><?= htmlspecialchars($authorName) ?></strong> &bull; <?= htmlspecialchars($question['created_at']) ?></div>
            <div class="body-text"><?= nl2br(htmlspecialchars($question['details'])) ?></div>

            <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                <form method="POST" style="display:inline;">
                    <button type="submit" name="like_question" class="btn-action">👍 Like (<?= (int)$question['likes_count'] ?>)</button>
                </form>

                <?php if ($uid): ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Report this question to moderators?');">
                        <input type="hidden" name="report_target_type" value="question">
                        <input type="hidden" name="report_target_id" value="<?= $id ?>">
                        <input type="hidden" name="report_reason" value="Flagged by student for review">
                        <button type="submit" class="btn-report">🚩 Report</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <h2 style="margin:25px 0 15px;color:#172b4d;">Answers (<?= count($answers) ?>)</h2>
        <?php foreach ($answers as $ans):
            $ansAuthor = $ans['is_anonymous'] ? 'Anonymous Student' : $ans['full_name'];
            $isAcc = ((int)($ans['is_accepted'] ?? 0) === 1);
        ?>
            <div class="ans-card <?= $isAcc ? 'accepted' : '' ?>">
                <div class="meta">
                    Answered by <strong><?= htmlspecialchars($ansAuthor) ?></strong> &bull; <?= htmlspecialchars($ans['created_at']) ?>
                    <?php if ($isAcc): ?><span class="accepted-tag">✔ Verified Solution</span><?php endif; ?>
                </div>
                <div class="body-text"><?= nl2br(htmlspecialchars($ans['body'])) ?></div>

                <?php if ($uid): ?>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php if (($uid === (int)$question['user_id'] || $isAdm) && !$isAcc): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="accept_answer_id" value="<?= $ans['id'] ?>">
                                <button type="submit" class="btn-action">✔ Mark as Best Answer</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Report this answer?');">
                            <input type="hidden" name="report_target_type" value="answer">
                            <input type="hidden" name="report_target_id" value="<?= $ans['id'] ?>">
                            <input type="hidden" name="report_reason" value="Flagged answer for review">
                            <button type="submit" class="btn-report">🚩 Report</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php if ($uid): ?>
            <div class="q-card" style="margin-top:30px;">
                <h3 style="margin-bottom:12px;color:#172b4d;">Post Your Answer</h3>
                <form method="POST">
                    <textarea name="answer_body" rows="4" placeholder="Write a clear, helpful explanation..." style="width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:8px;margin-bottom:12px;" required></textarea>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
                        <input type="checkbox" id="ans_anonymous" name="ans_anonymous" value="1">
                        <label for="ans_anonymous" style="font-size:14px;color:#64748b;margin:0;">Answer anonymously</label>
                    </div>
                    <button type="submit" class="primary-btn" style="border:none;padding:11px 22px;cursor:pointer;">Submit Answer</button>
                </form>
            </div>
        <?php else: ?>
            <p style="margin-top:20px;"><a href="login.php?redirect=question-details.php?id=<?= $id ?>" style="color:#3569e8;font-weight:600;">Log in</a> to post an answer.</p>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>