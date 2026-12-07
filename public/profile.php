<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('profile.php');

$uid = (int)$_SESSION['user_id'];
$saveMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName   = trim($_POST['newName'] ?? '');
    $newBranch = trim($_POST['newBranch'] ?? '');
    $newYear   = trim($_POST['newYear'] ?? '');
    $newBio    = trim($_POST['newBio'] ?? '');
    $newSkills = trim($_POST['newSkills'] ?? '');

    $yearMap = [
        '1st Year' => 2030,
        '2nd Year' => 2029,
        '3rd Year' => 2028,
        '4th Year' => 2027,
    ];
    $gradYear = $yearMap[$newYear] ?? 2027;

    if ($newName !== '') {
        try {
            $upd = $pdo->prepare("
                UPDATE users
                SET full_name = ?, department = ?, graduation_year = ?, bio = ?, skills = ?
                WHERE id = ?
            ");
            $upd->execute([$newName, $newBranch, $gradYear, $newBio, $newSkills, $uid]);
        } catch (Throwable $e) {
            $upd = $pdo->prepare("
                UPDATE users
                SET full_name = ?, department = ?, graduation_year = ?
                WHERE id = ?
            ");
            $upd->execute([$newName, $newBranch, $gradYear, $uid]);
        }
        $_SESSION['full_name'] = $newName;
        $_SESSION['department'] = $newBranch;
        $_SESSION['graduation_year'] = $gradYear;
        $saveMsg = 'Profile updated successfully!';
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$uid]);
$profile = $stmt->fetch();

$qCountStmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE user_id = ?");
$qCountStmt->execute([$uid]);
$qAsked = (int)$qCountStmt->fetchColumn();

$aCountStmt = $pdo->prepare("SELECT COUNT(*) FROM answers WHERE user_id = ?");
$aCountStmt->execute([$uid]);
$aShared = (int)$aCountStmt->fetchColumn();

$connCount = 0;
try {
    $cStmt = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE (sender_id = ? OR receiver_id = ?) AND status = 'accepted'");
    $cStmt->execute([$uid, $uid]);
    $connCount = (int)$cStmt->fetchColumn();
} catch (Throwable $e) {
    $connCount = 0;
}

$yearReverse = [2030 => '1st Year', 2029 => '2nd Year', 2028 => '3rd Year', 2027 => '4th Year'];
$yearDisplay = $yearReverse[(int)($profile['graduation_year'] ?? 2027)] ?? ('Class of ' . ($profile['graduation_year'] ?? '2027'));
$bioText     = !empty($profile['bio']) ? $profile['bio'] : 'Hello! I am a student interested in technology, programming and learning new skills.';
$skillsRaw   = !empty($profile['skills']) ? $profile['skills'] : 'HTML, CSS, Java, Web Development';
$skillsArr   = array_filter(array_map('trim', explode(',', $skillsRaw)));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | CampusConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .main-container { width: 92%; max-width: 1150px; margin: 35px auto; display: grid; grid-template-columns: 230px 1fr; gap: 25px; }
        .sidebar { background: #ffffff; padding: 22px 15px; border-radius: 14px; border: 1px solid #e5eaf3; height: max-content; }
        .sidebar h3 { font-size: 12px; letter-spacing: 1px; color: #64748b; margin-bottom: 18px; padding-left: 10px; }
        .sidebar a { display: block; padding: 12px 12px; margin-bottom: 5px; color: #53627a; border-radius: 8px; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.selected { background: #edf3ff; color: #3569e8; font-weight: 600; }
        .content h1 { font-size: 29px; color: #172b4d; margin-bottom: 8px; }
        .subtitle { color: #64748b; font-size: 14px; margin-bottom: 25px; }
        .profile-header { background: #e9f0ff; padding: 28px; border-radius: 16px; display: flex; align-items: center; gap: 22px; flex-wrap: wrap; margin-bottom: 25px; }
        .profile-img { width: 90px; height: 90px; border-radius: 50%; background: #3569e8; color: white; display: flex; align-items: center; justify-content: center; font-size: 35px; font-weight: bold; }
        .profile-info { flex: 1; }
        .profile-info h2 { font-size: 22px; color: #172b4d; margin-bottom: 6px; }
        .profile-info p { color: #64748b; font-size: 14px; margin-top: 5px; }
        .edit-btn { background: #3569e8; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .edit-btn:hover { background: #2454c6; }
        .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #ffffff; border: 1px solid #e5eaf3; padding: 24px; border-radius: 14px; }
        .card h2 { font-size: 19px; margin-bottom: 16px; color: #172b4d; }
        .card p { color: #64748b; font-size: 14px; line-height: 1.8; }
        .detail { margin-bottom: 12px; font-size: 14px; color: #64748b; }
        .detail strong { color: #172b4d; }
        .skill { display: inline-block; background: #edf3ff; color: #3569e8; padding: 8px 13px; margin: 5px 3px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .activity-item { padding: 12px 0; border-bottom: 1px solid #e5eaf3; font-size: 14px; color: #64748b; }
        .activity-item:last-child { border-bottom: none; }
        .edit-section { background: #ffffff; padding: 24px; border-radius: 14px; margin-top: 22px; border: 1px solid #e5eaf3; }
        .edit-section h2 { margin-bottom: 15px; color: #172b4d; }
        .edit-section label { display: block; margin: 13px 0 7px; font-size: 14px; color: #53627a; font-weight: 600; }
        .edit-section input, .edit-section textarea, .edit-section select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #172b4d; background: #ffffff; }
        .save-btn { background: #3569e8; color: white; padding: 12px 22px; border: none; border-radius: 8px; margin-top: 18px; font-size: 14px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .save-btn:hover { background: #2454c6; }
        [hidden] { display: none !important; }
        body.dark-mode .sidebar, body.dark-mode .card, body.dark-mode .edit-section { background: #172235; border-color: #34445c; }
        body.dark-mode .sidebar a { color: #cbd5e1; }
        body.dark-mode .sidebar a:hover, body.dark-mode .sidebar a.selected { background: #253652; color: #7da5ff; }
        body.dark-mode .content h1, body.dark-mode .profile-info h2, body.dark-mode .card h2, body.dark-mode .detail strong, body.dark-mode .edit-section h2 { color: #f1f5f9; }
        body.dark-mode .subtitle, body.dark-mode .profile-info p, body.dark-mode .card p, body.dark-mode .detail, body.dark-mode .activity-item { color: #a9b7ca; }
        body.dark-mode .profile-header { background: #253652; }
        body.dark-mode .skill { background: #253652; color: #8db0ff; }
        body.dark-mode .activity-item { border-bottom-color: #34445c; }
        body.dark-mode .edit-section label { color: #cbd5e1; }
        body.dark-mode .edit-section input, body.dark-mode .edit-section textarea, body.dark-mode .edit-section select { background: #101827; color: #f1f5f9; border-color: #34445c; }
        @media (max-width: 800px) { .main-container { grid-template-columns: 1fr; } .sidebar { display: grid; grid-template-columns: 1fr 1fr; } .sidebar h3 { grid-column: 1 / -1; } }
        @media (max-width: 550px) { .cards { grid-template-columns: 1fr; } .profile-header { padding: 20px; } .edit-btn { width: 100%; } }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="main-container">

        <aside class="sidebar">

            <h3>STUDENT MENU</h3>

            <a href="index.php">Dashboard</a>
            <a href="profile.php" class="selected">My Profile</a>
            <a href="ask-question.php">Ask a Question</a>
            <a href="my-questions.php">My Questions</a>
            <a href="resources.php">Notes &amp; Resources</a>
            <a href="connections.php">Connections</a>
            <a href="chats.php">Personal Chats</a>
            <a href="logout.php">Log Out</a>

        </aside>

        <main class="content">

            <h1>Student Profile</h1>

            <p class="subtitle">
                Manage your student information and public profile.
            </p>

            <?php if ($saveMsg): ?>
                <div style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:18px;font-weight:600;">
                    <?= htmlspecialchars($saveMsg) ?>
                </div>
            <?php endif; ?>

            <section class="profile-header">

                <div class="profile-img" id="avatar">
                    <?= htmlspecialchars(strtoupper(substr($profile['full_name'], 0, 1))) ?>
                </div>

                <div class="profile-info">

                    <h2 id="displayName"><?= htmlspecialchars($profile['full_name']) ?></h2>

                    <p id="displayBranch"><?= htmlspecialchars($profile['department']) ?></p>

                    <p id="displayYear"><?= htmlspecialchars($yearDisplay) ?> Student</p>

                </div>

                <button class="edit-btn" onclick="toggleEdit()">
                    Edit Profile
                </button>

            </section>

            <div class="cards">

                <section class="card">

                    <h2>About Me</h2>

                    <p id="displayBio"><?= htmlspecialchars($bioText) ?></p>

                </section>

                <section class="card">

                    <h2>Academic Information</h2>

                    <div class="detail">
                        <strong>Branch:</strong>
                        <span id="branchDetail"><?= htmlspecialchars($profile['department']) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Academic Year:</strong>
                        <span id="yearDetail"><?= htmlspecialchars($yearDisplay) ?></span>
                    </div>

                    <div class="detail">
                        <strong>Enrollment:</strong>
                        <span id="enrollmentDetail"><?= htmlspecialchars($profile['student_id']) ?></span>
                    </div>

                </section>

                <section class="card">

                    <h2>Skills &amp; Interests</h2>

                    <div id="skillsDisplay">
                        <?php foreach ($skillsArr as $sk): ?>
                            <span class="skill"><?= htmlspecialchars($sk) ?></span>
                        <?php endforeach; ?>
                    </div>

                </section>

                <section class="card">

                    <h2>My Activity</h2>

                    <div class="activity-item">
                        Questions Asked: <strong><?= str_pad((string)$qAsked, 2, '0', STR_PAD_LEFT) ?></strong>
                    </div>

                    <div class="activity-item">
                        Answers Shared: <strong><?= str_pad((string)$aShared, 2, '0', STR_PAD_LEFT) ?></strong>
                    </div>

                    <div class="activity-item">
                        Connections: <strong><?= str_pad((string)$connCount, 2, '0', STR_PAD_LEFT) ?></strong>
                    </div>

                </section>

            </div>

            <form class="edit-section" id="editSection" method="POST" action="profile.php" hidden>

                <h2>Edit Your Profile</h2>

                <label>Username</label>
                <input type="text" id="newName" name="newName"
                       value="<?= htmlspecialchars($profile['full_name']) ?>"
                       placeholder="Enter username" required>

                <label>Branch</label>
                <select id="newBranch" name="newBranch">
                    <?php foreach (['CSE', 'IT', 'ECE', 'Mechanical', 'Civil'] as $b): ?>
                        <option value="<?= $b ?>" <?= $profile['department'] === $b ? 'selected' : '' ?>><?= $b ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Academic Year</label>
                <select id="newYear" name="newYear">
                    <?php foreach (['1st Year', '2nd Year', '3rd Year', '4th Year'] as $y): ?>
                        <option value="<?= $y ?>" <?= $yearDisplay === $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endforeach; ?>
                </select>

                <label>About Me</label>
                <textarea id="newBio" name="newBio" rows="3"
                    placeholder="Write something about yourself"><?= htmlspecialchars($bioText) ?></textarea>

                <label>Skills &amp; Interests</label>
                <input type="text" id="newSkills" name="newSkills"
                    value="<?= htmlspecialchars($skillsRaw) ?>"
                    placeholder="HTML, CSS, Java">

                <button type="submit" class="save-btn">
                    Save Changes
                </button>

            </form>

        </main>

    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

    <script>
        function toggleEdit() {
            const section = document.getElementById("editSection");
            section.hidden = !section.hidden;
        }
    </script>

</body>

</html>