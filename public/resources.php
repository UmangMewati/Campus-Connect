<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$uploadMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    requireLogin('resources.php');
    $title   = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $branch  = trim($_POST['branch'] ?? 'CSE');
    $sem     = trim($_POST['semester'] ?? '1st Sem');
    $rType   = trim($_POST['resource_type'] ?? 'Notes');
    $file    = $_FILES['pdf_file'];

    if ($title !== '' && $file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['size'] <= 10 * 1024 * 1024 && $ext === 'pdf') {
            $filename  = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file['name']);
            $targetDir = __DIR__ . '/../uploads/notes/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            move_uploaded_file($file['tmp_name'], $targetDir . $filename);

            $pdo->prepare("
                INSERT INTO notes (title, subject, branch, semester, resource_type, file_path, user_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ")->execute([$title, $subject, $branch, $sem, $rType, $filename, (int)$_SESSION['user_id']]);
            $uploadMsg = 'Resource uploaded successfully!';
        } else {
            $uploadMsg = 'Error: File must be a PDF under 10MB.';
        }
    }
}

$filterType   = $_GET['type'] ?? 'ALL';
$filterBranch = $_GET['branch'] ?? 'ALL';
$search       = trim($_GET['q'] ?? '');

$sql = "SELECT n.*, u.full_name FROM notes n JOIN users u ON n.user_id = u.id WHERE 1=1";
$params = [];

if ($filterType !== 'ALL') {
    $sql .= " AND n.resource_type = ?";
    $params[] = $filterType;
}
if ($filterBranch !== 'ALL') {
    $sql .= " AND n.branch = ?";
    $params[] = $filterBranch;
}
if ($search !== '') {
    $sql .= " AND (n.title LIKE ? OR n.subject LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY n.created_at DESC";

$notes = [];
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $notes = $stmt->fetchAll();
} catch (Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes, PYQs &amp; Resources | CampusConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main-container { width: 92%; max-width: 1000px; margin: 35px auto; }
        .upload-box, .filter-bar, .note-card { background: #ffffff; border: 1px solid #e5eaf3; border-radius: 14px; padding: 22px; margin-bottom: 20px; }
        .filter-bar { display: flex; gap: 12px; flex-wrap: wrap; }
        .filter-bar input, .filter-bar select { padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; }
        .filter-bar input { flex: 1; min-width: 200px; }
        .note-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .note-card h3 { color: #172b4d; margin: 8px 0 6px; font-size: 18px; }
        .type-badge { background: #edf3ff; color: #3569e8; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        body.dark-mode .upload-box, body.dark-mode .filter-bar, body.dark-mode .note-card { background: #172235; border-color: #34445c; }
        body.dark-mode .note-card h3 { color: #f1f5f9; }
        body.dark-mode .filter-bar input, body.dark-mode .filter-bar select, body.dark-mode .upload-box input, body.dark-mode .upload-box select { background: #101827; color: #f1f5f9; border-color: #34445c; }
        @media (max-width: 750px) { .note-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
    <main class="main-container">
        <h1>Notes, PYQs &amp; Study Resources</h1>
        <p style="color:#64748b;margin-bottom:20px;">Download previous year question papers, lab manuals, and semester notes.</p>

        <?php if ($uploadMsg): ?>
            <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:15px;font-weight:600;"><?= htmlspecialchars($uploadMsg) ?></div>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <div class="upload-box">
                <h3 style="margin-bottom:12px;color:#172b4d;">Upload Study Material (PDF, Max 10MB)</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                        <input type="text" name="title" placeholder="Title (e.g., DBMS RGPV 2025 PYQ)" required style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                        <input type="text" name="subject" placeholder="Subject (e.g., DBMS, DSA, OS)" required style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:12px;margin-bottom:12px;">
                        <select name="resource_type" style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                            <option value="Notes">Lecture Notes</option>
                            <option value="PYQ">Previous Year Paper (PYQ)</option>
                            <option value="Lab Manual">Lab Manual</option>
                            <option value="Assignment">Assignment</option>
                        </select>
                        <select name="branch" style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                            <option>CSE</option><option>IT</option><option>ECE</option><option>Mechanical</option><option>Civil</option>
                        </select>
                        <select name="semester" style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                            <option>1st Sem</option><option>2nd Sem</option><option>3rd Sem</option><option>4th Sem</option><option>5th Sem</option><option>6th Sem</option><option>7th Sem</option><option>8th Sem</option>
                        </select>
                    </div>
                    <input type="file" name="pdf_file" accept=".pdf" required style="margin-bottom:12px;">
                    <button type="submit" class="primary-btn" style="border:none;padding:10px 20px;cursor:pointer;">Upload PDF</button>
                </form>
            </div>
        <?php endif; ?>

        <form class="filter-bar" method="GET" action="resources.php">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by subject or title...">
            <select name="type" onchange="this.form.submit()">
                <option value="ALL">All Types</option>
                <?php foreach (['Notes', 'PYQ', 'Lab Manual', 'Assignment'] as $t): ?>
                    <option value="<?= $t ?>" <?= $filterType === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
            <select name="branch" onchange="this.form.submit()">
                <option value="ALL">All Branches</option>
                <?php foreach (['CSE', 'IT', 'ECE', 'Mechanical', 'Civil'] as $b): ?>
                    <option value="<?= $b ?>" <?= $filterBranch === $b ? 'selected' : '' ?>><?= $b ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="primary-btn" style="border:none;padding:10px 18px;cursor:pointer;">Filter</button>
        </form>

        <div class="note-grid">
            <?php if (!empty($notes)): ?>
                <?php foreach ($notes as $n): ?>
                    <div class="note-card">
                        <span class="type-badge"><?= htmlspecialchars($n['resource_type'] ?? 'Notes') ?></span>
                        <h3><?= htmlspecialchars($n['title']) ?></h3>
                        <p style="font-size:13px;color:#64748b;margin-bottom:12px;">
                            Subject: <strong><?= htmlspecialchars($n['subject']) ?></strong> &bull;
                            <?= htmlspecialchars($n['branch']) ?> (<?= htmlspecialchars($n['semester']) ?>) &bull;
                            By @<?= htmlspecialchars($n['full_name']) ?>
                        </p>
                        <a href="../uploads/notes/<?= htmlspecialchars($n['file_path']) ?>" download class="primary-btn" style="padding:8px 16px;font-size:13px;text-decoration:none;display:inline-block;">Download PDF</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="note-card"><p style="color:#64748b;">No matching PDFs found. Upload the first resource above!</p></div>
            <?php endif; ?>
        </div>
    </main>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>