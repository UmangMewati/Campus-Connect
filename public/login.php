<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$error = '';
$redirect = $_GET['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';
    $ip       = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE student_id = ? OR full_name = ? OR email = ?
        LIMIT 1
    ");
    $stmt->execute([$identity, $identity, strtolower($identity)]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if ((int)$user['is_verified'] !== 1) {
            $error = 'Your registration is still pending admin approval.';
            $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (?, ?, 0)")
                ->execute([$user['email'], $ip]);
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id']         = (int)$user['id'];
            $_SESSION['full_name']       = $user['full_name'];
            $_SESSION['student_id']      = $user['student_id'];
            $_SESSION['department']      = $user['department'];
            $_SESSION['graduation_year'] = $user['graduation_year'];
            $_SESSION['role']            = $user['role'];

            $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (?, ?, 1)")
                ->execute([$user['email'], $ip]);

            if ($redirect !== '' && !preg_match('/^https?:/i', $redirect)) {
                header('Location: ' . $redirect);
            } elseif ($user['role'] === 'admin') {
                header('Location: admin-dashboard.php');
            } else {
                header('Location: profile.php');
            }
            exit;
        }
    } else {
        $error = 'Invalid enrollment number / username or password.';
        $pdo->prepare("INSERT INTO login_attempts (email, ip_address, success) VALUES (?, ?, 0)")
            ->execute([$identity, $ip]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CampusConnect</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .container { width: 90%; max-width: 450px; margin: 60px auto; }
        .container h1 { text-align: center; color: #172b4d; font-size: 32px; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #64748b; margin-bottom: 25px; font-size: 14px; }
        .login-box { background: #ffffff; padding: 35px; border-radius: 16px; border: 1px solid #e5eaf3; box-shadow: 0 10px 30px rgba(40, 70, 120, 0.06); }
        .login-box h2 { margin-bottom: 8px; color: #172b4d; font-size: 22px; }
        .welcome { color: #64748b; font-size: 13px; margin-bottom: 20px; }
        .login-box label { display: block; margin: 17px 0 8px; font-size: 14px; color: #53627a; font-weight: 600; }
        .login-box input[type="text"], .login-box input[type="password"] { width: 100%; padding: 13px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px; color: #172b4d; background: #ffffff; }
        .login-box input:focus { border-color: #3569e8; }
        .remember { display: flex; justify-content: space-between; align-items: center; margin-top: 17px; font-size: 13px; }
        .remember label { display: flex; align-items: center; gap: 6px; margin: 0; font-weight: normal; }
        .remember a { color: #3569e8; }
        .login-submit-btn { width: 100%; padding: 14px; margin-top: 25px; background: #3569e8; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .login-submit-btn:hover { background: #2454c6; transform: translateY(-2px); }
        .register { text-align: center; margin-top: 22px; font-size: 14px; color: #64748b; }
        .register a { color: #3569e8; font-weight: bold; }
        .alert-err { background: #fee2e2; color: #b91c1c; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 600; }
        body.dark-mode .container h1, body.dark-mode .login-box h2 { color: #f1f5f9; }
        body.dark-mode .subtitle, body.dark-mode .welcome, body.dark-mode .register { color: #a9b7ca; }
        body.dark-mode .login-box { background: #172235; border-color: #34445c; }
        body.dark-mode .login-box label { color: #cbd5e1; }
        body.dark-mode .login-box input[type="text"], body.dark-mode .login-box input[type="password"] { background: #101827; color: #f1f5f9; border-color: #34445c; }
        body.dark-mode .remember a, body.dark-mode .register a { color: #7da5ff; }
        @media (max-width: 450px) { .container { margin: 35px auto; } .login-box { padding: 22px; } }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="container">

        <h1>Login</h1>

        <p class="subtitle">
            Login to your CampusConnect student account.
        </p>

        <div class="login-box">

            <h2>Welcome Back!</h2>

            <p class="welcome">
                Please enter your login details.
            </p>

            <?php if ($error): ?>
                <div class="alert-err"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

                <label for="username">
                    Enrollment Number or Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="identity"
                    placeholder="Enter enrollment number or username"
                    required
                >

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <div class="remember">

                    <label>
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    <a href="contact.php">Forgot Password?</a>

                </div>

                <button type="submit" class="login-submit-btn">
                    Login
                </button>

            </form>

            <div class="register">
                Don't have an account?
                <a href="register.php">Register Now</a>
            </div>

        </div>

    </main>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

</body>

</html>