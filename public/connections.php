<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('connections.php');

$uid = (int)$_SESSION['user_id'];
$search = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = (int)($_POST['target_id'] ?? 0);
    $action   = $_POST['action'] ?? '';

    if ($targetId > 0 && $targetId !== $uid) {
        if ($action === 'send') {
            $stmt = $pdo->prepare("INSERT IGNORE INTO connections (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
            $stmt->execute([$uid, $targetId]);
        } elseif ($action === 'accept') {
            $stmt = $pdo->prepare("UPDATE connections SET status = 'accepted' WHERE sender_id = ? AND receiver_id = ?");
            $stmt->execute([$targetId, $uid]);
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("DELETE FROM connections WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
            $stmt->execute([$targetId, $uid, $uid, $targetId]);
        }
    }
    header('Location: connections.php' . ($search !== '' ? '?q=' . urlencode($search) : ''));
    exit;
}

// Fetch incoming pending requests
$inStmt = $pdo->prepare("
    SELECT u.id, u.full_name, u.department, u.graduation_year
    FROM connections c
    JOIN users u ON c.sender_id = u.id
    WHERE c.receiver_id = ? AND c.status = 'pending'
");
$inStmt->execute([$uid]);
$incomingRequests = $inStmt->fetchAll();

// Fetch all verified peers and their connection status
$sql = "SELECT id, full_name, department, graduation_year FROM users WHERE id != ? AND is_verified = 1";
$params = [$uid];
if ($search !== '') {
    $sql .= " AND (full_name LIKE ? OR department LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$stStmt = $pdo->prepare($sql);
$stStmt->execute($params);
$students = $stStmt->fetchAll();

$connStmt = $pdo->prepare("SELECT sender_id, receiver_id, status FROM connections WHERE sender_id = ? OR receiver_id = ?");
$connStmt->execute([$uid, $uid]);
$statusMap = [];
foreach ($connStmt->fetchAll() as $row) {
    $other = ((int)$row['sender_id'] === $uid) ? (int)$row['receiver_id'] : (int)$row['sender_id'];
    if ($row['status'] === 'accepted') {
        $statusMap[$other] = 'accepted';
    } elseif ((int)$row['sender_id'] === $uid) {
        $statusMap[$other] = 'sent';
    } else {
        $statusMap[$other] = 'incoming';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connections | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .connections-page { width: 90%; max-width: 1200px; margin: 35px auto; display: grid; grid-template-columns: 220px 1fr; gap: 30px; align-items: start; }
        .student-sidebar { background: white; border: 1px solid #e5eaf3; border-radius: 15px; padding: 20px; }
        .student-sidebar h3 { color: #172b4d; font-size: 14px; margin-bottom: 15px; text-transform: uppercase; }
        .student-sidebar a { display: block; text-decoration: none; color: #64748b; padding: 11px 12px; border-radius: 8px; margin-bottom: 5px; font-size: 14px; }
        .student-sidebar a:hover, .student-sidebar .sidebar-active { background: #eaf0ff; color: #3569e8; font-weight: bold; }
        .search-section, .students-section { background: white; padding: 24px; border-radius: 15px; border: 1px solid #e5eaf3; margin-bottom: 24px; }
        .search-box { display: flex; gap: 10px; margin-top: 14px; }
        .search-box input { flex: 1; padding: 12px 15px; border: 1px solid #dbe3ef; border-radius: 8px; outline: none; }
        .search-box button { background: #3569e8; color: white; border: none; padding: 12px 22px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .student-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 16px; }
        .student-card { border: 1px solid #e5eaf3; border-radius: 12px; padding: 18px; display: flex; align-items: center; gap: 13px; background: #fff; }
        .student-avatar { width: 45px; height: 45px; min-width: 45px; border-radius: 50%; background: #eaf0ff; color: #3569e8; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; }
        .student-info { flex: 1; min-width: 0; }
        .student-info h3 { font-size: 15px; color: #172b4d; margin-bottom: 4px; }
        .student-info p { font-size: 12px; color: #64748b; }
        .connect-btn { background: #3569e8; color: white; border: none; text-decoration: none; padding: 9px 14px; border-radius: 7px; font-size: 13px; font-weight: bold; cursor: pointer; }
        .btn-muted { background: #edf3ff; color: #3569e8; border: none; padding: 9px 14px; border-radius: 7px; font-size: 13px; font-weight: bold; }
        .btn-reject { background: #fee2e2; color: #b91c1c; border: none; padding: 9px 12px; border-radius: 7px; font-size: 13px; font-weight: bold; cursor: pointer; }
        body.dark-mode .student-sidebar, body.dark-mode .search-section, body.dark-mode .students-section, body.dark-mode .student-card { background: #172235; border-color: #34445c; }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode h3 { color: #f1f5f9; }
        body.dark-mode .search-box input { background: #101827; color: #f1f5f9; border-color: #34445c; }
        @media (max-width: 900px) { .connections-page { grid-template-columns: 1fr; } .student-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="connections-page">
        <aside class="student-sidebar">
            <h3>Student Menu</h3>
            <a href="profile.php">My Profile</a>
            <a href="ask-question.php">Ask a Question</a>
            <a href="my-questions.php">My Questions</a>
            <a href="resources.php">Notes &amp; Resources</a>
            <a href="connections.php" class="sidebar-active">Connections</a>
            <a href="chats.php">Personal Chats</a>
            <a href="logout.php">Log Out</a>
        </aside>

        <main>
            <div style="margin-bottom:22px;">
                <h1>Student Connections</h1>
                <p style="color:#64748b;font-size:14px;">Send requests, accept classmates, and start private chats.</p>
            </div>

            <?php if (!empty($incomingRequests)): ?>
                <section class="students-section">
                    <h2>Incoming Requests (<?= count($incomingRequests) ?>)</h2>
                    <div class="student-grid">
                        <?php foreach ($incomingRequests as $req): ?>
                            <div class="student-card">
                                <div class="student-avatar"><?= htmlspecialchars(strtoupper(substr($req['full_name'], 0, 1))) ?></div>
                                <div class="student-info">
                                    <h3>@<?= htmlspecialchars($req['full_name']) ?></h3>
                                    <p><?= htmlspecialchars($req['department']) ?> &bull; Class of <?= htmlspecialchars($req['graduation_year']) ?></p>
                                </div>
                                <form method="POST" style="display:flex;gap:6px;">
                                    <input type="hidden" name="target_id" value="<?= $req['id'] ?>">
                                    <button type="submit" name="action" value="accept" class="connect-btn">Accept</button>
                                    <button type="submit" name="action" value="reject" class="btn-reject">Reject</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="search-section">
                <h2>Find Students</h2>
                <form class="search-box" method="GET" action="connections.php">
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by username or branch...">
                    <button type="submit">Search</button>
                </form>
            </section>

            <section class="students-section">
                <h2>GGITS Student Directory</h2>
                <div class="student-grid">
                    <?php foreach ($students as $st):
                        $sid = (int)$st['id'];
                        $stStatus = $statusMap[$sid] ?? 'none';
                    ?>
                        <div class="student-card">
                            <div class="student-avatar"><?= htmlspecialchars(strtoupper(substr($st['full_name'], 0, 1))) ?></div>
                            <div class="student-info">
                                <h3>@<?= htmlspecialchars($st['full_name']) ?></h3>
                                <p><?= htmlspecialchars($st['department']) ?> &bull; Class of <?= htmlspecialchars($st['graduation_year']) ?></p>
                            </div>
                            <?php if ($stStatus === 'accepted'): ?>
                                <a href="chats.php?peer=<?= $sid ?>" class="connect-btn">Message</a>
                            <?php elseif ($stStatus === 'sent'): ?>
                                <span class="btn-muted">Requested</span>
                            <?php elseif ($stStatus === 'incoming'): ?>
                                <form method="POST">
                                    <input type="hidden" name="target_id" value="<?= $sid ?>">
                                    <button type="submit" name="action" value="accept" class="connect-btn">Accept</button>
                                </form>
                            <?php else: ?>
                                <form method="POST">
                                    <input type="hidden" name="target_id" value="<?= $sid ?>">
                                    <button type="submit" name="action" value="send" class="connect-btn">Connect</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>