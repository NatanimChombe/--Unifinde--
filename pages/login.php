<?php
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$redirectTarget = unifind_sanitize_redirect($_GET['redirect'] ?? $_POST['redirect'] ?? ($_SESSION['redirect_after_login'] ?? ''), '');
if ($redirectTarget !== '') {
    $_SESSION['redirect_after_login'] = $redirectTarget;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT id, fname, mname, lname, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int) $user['id'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'] ?? 'user';
            $_SESSION['fullname'] = trim($user['fname'] . ' ' . $user['mname'] . ' ' . $user['lname']);

            if (($_SESSION['role'] ?? '') === 'admin') {
                $_SESSION['admin_id'] = (int) $user['id'];
            }

            $destination = unifind_consume_login_redirect($_POST['redirect'] ?? null);
            header("Location: {$destination}");
            exit();
        }

        $error = 'Invalid email or password.';
    }
}

$noticeError = $_GET['error'] ?? '';
$noticeText = '';
if ($noticeError === 'login_required_found') {
    $noticeText = 'Please log in to view and manage Found Items.';
} elseif ($noticeError === 'login_required_lost') {
    $noticeText = 'Please log in to register a Lost Item.';
} elseif ($noticeError === 'login_required') {
    $noticeText = 'Please log in to continue.';
}

$is_page = true;
include '../includes/header.php';
?>

<style>
    .login-box { max-width: 440px; margin: 48px auto; padding: 30px; background: #fff; border: 1.5px solid #cbd5e1; border-top: 4px solid #0B2545; border-radius: 10px; }
    .login-box h2 { margin: 0 0 14px; color: #0B2545; text-align: center; }
    .login-field { margin-bottom: 16px; }
    .login-field label { display: block; margin-bottom: 6px; font-weight: 600; color: #0B2545; }
    .login-field input { width: 100%; padding: 10px 12px; border: 1.5px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
    .login-btn { width: 100%; padding: 11px; background: #F97316; color: #fff; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
    .login-alert { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; background: #fee2e2; color: #991b1b; font-weight: 500; }
    .login-notice { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; background: #eff6ff; color: #1e3a8a; font-weight: 500; }
</style>

<main class="login-box">
    <h2>Login to UniFind</h2>

    <?php if ($noticeText !== '' && $error === ''): ?>
        <div class="login-notice"><?php echo htmlspecialchars($noticeText, ENT_QUOTES); ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="login-alert"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php<?php echo $redirectTarget !== '' ? '?redirect=' . urlencode($redirectTarget) : ''; ?>">
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirectTarget, ENT_QUOTES); ?>">

        <div class="login-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="login-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="login-btn">Login</button>
    </form>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
