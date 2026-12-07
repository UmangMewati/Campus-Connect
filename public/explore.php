<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$cat    = $_GET['cat'] ?? 'ALL';
$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT DISTINCT q.*, u.full_name,
           (SELECT COUNT(*) FROM answers a WHERE a.question_id = q.id) AS answer_count,
           (SELECT COUNT(*) FROM answers a WHERE a.question_id = q.id AND a.is_accepted = 1) AS has_accepted
    FROM questions q
    JOIN users u ON q.user_id = u.id
    LEFT JOIN answers ans ON ans.question_id = q.id
    WHERE q.status = 'approved'
";
$params = [];

if ($cat !== 'ALL') {
    $sql .= " AND q.category = ?";
    $params[] = $cat;
}
if ($search !== '') {
    $sql .= " AND (q.title LIKE ? OR q.details LIKE ? OR ans.body LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY q.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Questions | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 1000px; margin: 35px auto; }
        .filter-bar { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 20px; margin-bottom: 16px; display: flex; gap: 12px; flex-wrap: wrap; }
        .filter-bar input, .filter-bar select { padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        .filter-bar input { flex: 1; min-width: 220px; }
        .tag-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; }
        .tag-pill { background: #edf3ff; color: #3569e8; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; text-decoration: none; }
        .tag-pill.active, .tag-pill:hover { background: #3569e8; color: #ffffff; }
        .q-card { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 22px; margin-bottom: 16px; transition: 0.2s; }
        .q-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40,70,120,0.06); }
        .q-card h3 a { color: #172b4d; text-decoration: none; font-size: 18px; }
        .q-card h3 a:hover { color: #3569e8; }
        .badge { background: #edf3ff; color: #3569e8; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .solved-badge { background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-left: 6px; }
        body.dark-mode .filter-bar, body.dark-mode .q-card { background: #172235; border-color: #34445c; }
        body.dark-mode .filter-bar input, body.dark-mode .filter-bar select { background: #101827; color: #f1f5f9; border-color: #34445c; }
        body.dark-mode .q-card h3 a { color: #f1f5f9; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>Explore Questions &amp; Coding Problems</h1>
        <p style="color:#64748b;margin-bottom:20px;">Search doubts, exam concepts, and verified solutions across GGITS.</p>

        <form class="filter-bar" method="GET" action="explore.php">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search questions, algorithms, DBMS, PHP errors...">
            <select name="cat" onchange="this.form.submit()">
                <option value="ALL">All Categories</option>
                <?php foreach (['DSA', 'DBMS', 'OS', 'Web Development', 'General'] as $c): ?>
                    <option value="<?= $c ?>" <?= $cat === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="primary-btn" style="border:none;padding:10px 18px;cursor:pointer;">Search</button>
            <a href="ask-question.php" class="secondary-btn" style="padding:10px 16px;text-decoration:none;display:inline-flex;align-items:center;">+ Ask Question</a>
        </form>

        <div class="tag-row">
            <a href="explore.php" class="tag-pill <?= $cat === 'ALL' ? 'active' : '' ?>">#All</a>
            <?php foreach (['DSA', 'DBMS', 'OS', 'Web Development', 'General'] as $c): ?>
                <a href="explore.php?cat=<?= urlencode($c) ?>" class="tag-pill <?= $cat === $c ? 'active' : '' ?>">#<?= htmlspecialchars($c) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($questions)): ?>
            <?php foreach ($questions as $q):
                $author = $q['is_anonymous'] ? 'Anonymous Student' : $q['full_name'];
            ?>
                <div class="q-card">
                    <span class="badge"><?= htmlspecialchars($q['category']) ?></span>
                    <?php if ((int)$q['has_accepted'] > 0): ?>
                        <span class="solved-badge">✔ Solved</span>
                    <?php endif; ?>
                    <h3 style="margin-top:10px;"><a href="question-details.php?id=<?= $q['id'] ?>"><?= htmlspecialchars($q['title']) ?></a></h3>
                    <p style="font-size:14px;color:#64748b;margin-top:6px;"><?= htmlspecialchars(mb_strimwidth($q['details'], 0, 150, '...')) ?></p>
                    <p style="font-size:13px;color:#64748b;margin-top:10px;">
                        Asked by <strong><?= htmlspecialchars($author) ?></strong> &bull;
                        💬 <?= (int)$q['answer_count'] ?> Answers &bull;
                        👍 <?= (int)$q['likes_count'] ?> Likes
                    </p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="q-card"><p style="color:#64748b;">No matching questions found. Try another keyword or <a href="ask-question.php" style="color:#3569e8;">ask it now</a>!</p></div>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>