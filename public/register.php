<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollment = strtoupper(trim($_POST['enrollment'] ?? ''));
    $email      = strtolower(trim($_POST['email'] ?? ''));
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $branch     = trim($_POST['branch'] ?? '');
    $yearLabel  = trim($_POST['year'] ?? '');

    $yearMap = [
        '1st Year' => 2030,
        '2nd Year' => 2029,
        '3rd Year' => 2028,
        '4th Year' => 2027,
    ];
    $gradYear = $yearMap[$yearLabel] ?? 2027;

    if ($enrollment === '' || $email === '' || $username === '' || $password === '' || $branch === '' || $yearLabel === '') {
        $error = 'Please fill in all registration fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid college email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE student_id = ? OR email = ? OR full_name = ? LIMIT 1");
        $check->execute([$enrollment, $email, $username]);
        if ($check->fetch()) {
            $error = 'An account with this enrollment number, email, or username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_ARGON2ID);
            $stmt = $pdo->prepare("
                INSERT INTO users (full_name, student_id, email, password_hash, department, graduation_year, role, is_verified)
                VALUES (?, ?, ?, ?, ?, ?, 'student', 0)
            ");
            $stmt->execute([$username, $enrollment, $email, $hash, $branch, $gradYear]);
            $success = 'Registration submitted! Your account is awaiting admin approval before login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | CampusConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .container { width: 90%; max-width: 850px; margin: 45px auto; }
        .container h1 { font-size: 32px; color: #172b4d; margin-bottom: 10px; }
        .subtitle { color: #64748b; margin-bottom: 25px; font-size: 15px; }
        .form-box { background: #ffffff; max-width: 550px; margin: auto; padding: 32px; border: 1px solid #e5eaf3; border-radius: 16px; box-shadow: 0 10px 30px rgba(40, 70, 120, 0.06); }
        .form-box h2 { font-size: 21px; color: #172b4d; margin-bottom: 22px; }
        .form-box label { display: block; margin: 14px 0 7px; font-size: 14px; color: #53627a; font-weight: 600; }
        .form-box input, .form-box select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px; color: #172b4d; background: #ffffff; }
        .form-box input:focus, .form-box select:focus { border-color: #3569e8; }
        .row { display: flex; gap: 15px; }
        .row div { flex: 1; }
        .form-box button { width: 100%; padding: 14px; margin-top: 25px; background: #3569e8; color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .form-box button:hover { background: #2454c6; transform: translateY(-2px); }
        .login-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .login-link a { color: #3569e8; font-weight: 600; }
        .alert-box { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 600; }
        .alert-err { background: #fee2e2; color: #b91c1c; }
        .alert-ok { background: #dcfce7; color: #166534; }
        body.dark-mode .container h1, body.dark-mode .form-box h2 { color: #f1f5f9; }
        body.dark-mode .subtitle, body.dark-mode .login-link { color: #a9b7ca; }
        body.dark-mode .form-box { background: #172235; border-color: #34445c; }
        body.dark-mode .form-box label { color: #cbd5e1; }
        body.dark-mode .form-box input, body.dark-mode .form-box select { background: #101827; color: #f1f5f9; border-color: #34445c; }
        body.dark-mode .login-link a { color: #7da5ff; }
        @media (max-width: 600px) { .row { flex-direction: column; gap: 0; } .form-box { padding: 22px; } }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="container">

        <h1>Registration</h1>

        <p class="subtitle">
            Create your student account to join CampusConnect.
        </p>

        <div class="form-box">

            <h2>Create your student account</h2>

            <?php if ($error): ?>
                <div class="alert-box alert-err"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-box alert-ok"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="register.php" method="POST">

                <label>Enrollment Number</label>
                <input type="text"
                       name="enrollment"
                       placeholder="Enter enrollment number"
                       required>

                <label>College Email</label>
                <input type="email"
                       name="email"
                       placeholder="Enter college email"
                       required>

                <label>Unique Username</label>
                <input type="text"
                       name="username"
                       placeholder="Choose username"
                       required>

                <label>Password</label>
                <input type="password"
                       name="password"
                       placeholder="Create password"
                       minlength="8"
                       required>

                <div class="row">

                    <div>
                        <label>Branch</label>
                        <select name="branch" required>
                            <option value="">Select Branch</option>
                            <option>CSE</option>
                            <option>IT</option>
                            <option>ECE</option>
                            <option>Mechanical</option>
                            <option>Civil</option>
                        </select>
                    </div>

                    <div>
                        <label>Academic Year</label>
                        <select name="year" required>
                            <option value="">Select Year</option>
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                        </select>
                    </div>

                </div>

                <button type="submit">
                    Submit for Approval
                </button>

            </form>

            <div class="login-link">
                Already registered?
                <a href="login.php">Log in</a>
            </div>

        </div>
    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

</body>

</html>