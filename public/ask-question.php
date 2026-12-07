<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('ask-question.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? 'General');
    $details     = trim($_POST['details'] ?? '');
    $isAnonymous = isset($_POST['is_anonymous']) ? 1 : 0;
    $uid         = (int)$_SESSION['user_id'];

    if ($title === '' || $details === '') {
        $error = 'Please fill in both the question title and details.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO questions (user_id, title, category, details, is_anonymous, likes_count, status, created_at)
            VALUES (?, ?, ?, ?, ?, 0, 'approved', NOW())
        ");
        $stmt->execute([$uid, $title, $category, $details, $isAnonymous]);
        $success = 'Question posted successfully!';
        header('Refresh: 1.5; URL=explore.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask a Question | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 900px; margin: 35px auto; }
        .form-card { background: #ffffff; padding: 32px; border-radius: 16px; border: 1px solid #e5eaf3; box-shadow: 0 10px 30px rgba(40,70,120,0.06); }
        .form-card h1 { font-size: 26px; color: #172b4d; margin-bottom: 8px; }
        .subtitle { color: #64748b; font-size: 14px; margin-bottom: 24px; }
        label { display: block; margin: 16px 0 8px; font-size: 14px; color: #53627a; font-weight: 600; }
        input[type="text"], select, textarea { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; background: #ffffff; color: #172b4d; }
        input:focus, select:focus, textarea:focus { border-color: #3569e8; }
        .anon-group { display: flex; align-items: center; gap: 8px; margin-top: 18px; font-size: 14px; color: #53627a; }
        .submit-btn { background: #3569e8; color: white; border: none; padding: 14px 24px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 24px; }
        .submit-btn:hover { background: #2454c6; }
        body.dark-mode .form-card { background: #172235; border-color: #34445c; }
        body.dark-mode .form-card h1 { color: #f1f5f9; }
        body.dark-mode .subtitle, body.dark-mode label, body.dark-mode .anon-group { color: #a9b7ca; }
        body.dark-mode input, body.dark-mode select, body.dark-mode textarea { background: #101827; color: #f1f5f9; border-color: #34445c; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <div class="form-card">
            <h1>Ask a Question</h1>
            <p class="subtitle">Get answers to your academic doubts from GGITS peers and seniors.</p>

            <?php if ($error): ?><div style="background:#fee2e2;color:#b91c1c;padding:12px;border-radius:8px;margin-bottom:15px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:15px;"><?= htmlspecialchars($success) ?></div><?php endif; ?>

            <form method="POST" action="ask-question.php">
                <label>Question Title</label>
                <input type="text" name="title" placeholder="e.g., How does normalization work in DBMS?" required>

                <label>Category / Subject</label>
                <select name="category" required>
                    <option value="DSA">Data Structures &amp; Algorithms</option>
                    <option value="DBMS">Database Management Systems</option>
                    <option value="OS">Operating Systems</option>
                    <option value="Web Development">Web Development</option>
                    <option value="General">General Academic</option>
                </select>

                <label>Detailed Explanation</label>
                <textarea name="details" rows="5" placeholder="Describe your doubt in detail..." required></textarea>

                <div class="anon-group">
                    <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1">
                    <label for="is_anonymous" style="margin:0;font-weight:normal;">Post anonymously (hide my username from public view)</label>
                </div>

                <button type="submit" class="submit-btn">Post Question</button>
            </form>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>