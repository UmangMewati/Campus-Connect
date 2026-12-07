<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('chats.php');

$uid = (int)$_SESSION['user_id'];
$peerId = (int)($_GET['peer'] ?? 0);

// Fetch only accepted connections
$peerStmt = $pdo->prepare("
    SELECT u.id, u.full_name, u.department
    FROM connections c
    JOIN users u ON (u.id = IF(c.sender_id = ?, c.receiver_id, c.sender_id))
    WHERE (c.sender_id = ? OR c.receiver_id = ?) AND c.status = 'accepted'
");
$peerStmt->execute([$uid, $uid, $uid]);
$peers = $peerStmt->fetchAll();

$allowedIds = array_map(fn($p) => (int)$p['id'], $peers);
$activePeer = null;
if ($peerId > 0 && in_array($peerId, $allowedIds, true)) {
    foreach ($peers as $p) {
        if ((int)$p['id'] === $peerId) {
            $activePeer = $p;
            break;
        }
    }
}

// Handle sending a new message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $activePeer) {
    $text = trim($_POST['message_text'] ?? '');
    $attPath = null;

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        if ($_FILES['attachment']['size'] <= 10 * 1024 * 1024) {
            $fname = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $_FILES['attachment']['name']);
            $dir = __DIR__ . '/../uploads/chat_files/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $dir . $fname)) {
                $attPath = $fname;
            }
        }
    }

    if ($text !== '' || $attPath !== null) {
        $ins = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text, attachment_path, created_at) VALUES (?, ?, ?, ?, NOW())");
        $ins->execute([$uid, $peerId, $text, $attPath]);
    }
    header('Location: chats.php?peer=' . $peerId);
    exit;
}

$messages = [];
if ($activePeer) {
    $msgStmt = $pdo->prepare("
        SELECT * FROM messages
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY created_at ASC
    ");
    $msgStmt->execute([$uid, $peerId, $peerId, $uid]);
    $messages = $msgStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Chats | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .chat-wrap { width: 92%; max-width: 1100px; margin: 35px auto; display: grid; grid-template-columns: 280px 1fr; background: #ffffff; border: 1px solid #e5eaf3; border-radius: 16px; min-height: 540px; overflow: hidden; }
        .sidebar { border-right: 1px solid #e5eaf3; background: #f8faff; padding: 18px; }
        .peer-link { display: block; padding: 12px; border-radius: 8px; color: #172b4d; text-decoration: none; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        .peer-link:hover, .peer-link.active { background: #edf3ff; color: #3569e8; }
        .main-chat { display: flex; flex-direction: column; }
        .messages { flex: 1; padding: 22px; background: #ffffff; display: flex; flex-direction: column; gap: 12px; overflow-y: auto; max-height: 430px; }
        .bubble { max-width: 72%; padding: 12px 16px; border-radius: 14px; font-size: 14px; line-height: 1.5; }
        .bubble.in { align-self: flex-start; background: #f1f5f9; color: #172b4d; }
        .bubble.out { align-self: flex-end; background: #3569e8; color: #ffffff; }
        .bubble small { display: block; font-size: 10px; opacity: 0.75; margin-top: 4px; }
        body.dark-mode .chat-wrap, body.dark-mode .messages { background: #172235; border-color: #34445c; }
        body.dark-mode .sidebar { background: #101827; border-color: #34445c; }
        body.dark-mode .peer-link, body.dark-mode h3 { color: #f1f5f9; }
        body.dark-mode .bubble.in { background: #253652; color: #f1f5f9; }
        @media (max-width: 768px) { .chat-wrap { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="chat-wrap">
        <aside class="sidebar">
            <h3 style="font-size:13px;color:#64748b;margin-bottom:14px;">ACCEPTED CONNECTIONS</h3>
            <?php if (!empty($peers)): ?>
                <?php foreach ($peers as $p): ?>
                    <a href="chats.php?peer=<?= $p['id'] ?>" class="peer-link <?= $peerId === (int)$p['id'] ? 'active' : '' ?>">
                        @<?= htmlspecialchars($p['full_name']) ?>
                        <span style="display:block;font-size:11px;font-weight:normal;color:#64748b;"><?= htmlspecialchars($p['department']) ?></span>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-size:13px;color:#64748b;">No accepted connections yet. <a href="connections.php" style="color:#3569e8;">Find peers →</a></p>
            <?php endif; ?>
        </aside>

        <section class="main-chat">
            <div style="padding:18px 22px;border-bottom:1px solid #e5eaf3;">
                <h3><?= $activePeer ? '@' . htmlspecialchars($activePeer['full_name']) : 'Select a connected peer to chat' ?></h3>
            </div>

            <div class="messages" id="msgBox">
                <?php if ($activePeer): ?>
                    <?php if (empty($messages)): ?>
                        <p style="color:#64748b;font-size:14px;">Say hello to @<?= htmlspecialchars($activePeer['full_name']) ?>!</p>
                    <?php endif; ?>
                    <?php foreach ($messages as $m):
                        $isMe = ((int)$m['sender_id'] === $uid);
                    ?>
                        <div class="bubble <?= $isMe ? 'out' : 'in' ?>">
                            <?php if ($m['message_text'] !== ''): ?>
                                <div><?= nl2br(htmlspecialchars($m['message_text'])) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($m['attachment_path'])): ?>
                                <div style="margin-top:6px;">
                                    <a href="../uploads/chat_files/<?= htmlspecialchars($m['attachment_path']) ?>" download style="color:inherit;text-decoration:underline;font-size:12px;">📎 Download Attachment</a>
                                </div>
                            <?php endif; ?>
                            <small><?= htmlspecialchars($m['created_at']) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:#64748b;font-size:14px;">Only accepted connections appear here. Choose a classmate from the left list.</p>
                <?php endif; ?>
            </div>

            <?php if ($activePeer): ?>
                <form method="POST" enctype="multipart/form-data" style="padding:16px;border-top:1px solid #e5eaf3;display:flex;gap:10px;align-items:center;">
                    <label style="background:#edf3ff;color:#3569e8;padding:10px 12px;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600;">
                        📎
                        <input type="file" name="attachment" hidden>
                    </label>
                    <input type="text" name="message_text" placeholder="Type a message..." style="flex:1;padding:11px;border:1px solid #cbd5e1;border-radius:8px;outline:none;">
                    <button type="submit" class="primary-btn" style="border:none;padding:11px 20px;cursor:pointer;">Send</button>
                </form>
            <?php endif; ?>
        </section>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
    <script>
        const box = document.getElementById("msgBox");
        if (box) box.scrollTop = box.scrollHeight;
    </script>
</body>
</html>