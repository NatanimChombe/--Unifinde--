 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../includes/db.php';

$redirectTarget = unifind_sanitize_redirect(
    (string) ($_POST['redirect'] ?? $_GET['redirect'] ?? '/index.php'),
    '/index.php'
);

// If already logged in, go directly to the requested destination
if (unifind_is_logged_in()) {
    header('Location: ' . $redirectTarget);
    exit();
}

$errorCode = trim((string) ($_GET['error'] ?? ''));
$errorMessages = array(
    'access_denied'        => 'Administrator privileges are required to view that page.',
    'login_required'       => 'Please sign in to continue.',
    'login_required_found' => 'Please sign in first to register or view found items.',
    'login_required_lost'  => 'Please sign in first to register a lost item.',
    'invalid_credentials'  => 'Invalid email or password.',
    'db'                   => 'Unable to sign in right now. Please try again.',
);

$errorMessage = $errorCode !== '' ? ($errorMessages[$errorCode] ?? 'Please sign in to continue.') : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['identifier'] ?? $_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errorMessage = 'Please enter both your email and password.';
    } else {
        try {
            if (!isset($pdo) || !($pdo instanceof PDO)) {
                throw new RuntimeException('Database connection ($pdo) is not initialized.');
            }

            $stmt = $pdo->prepare('SELECT id, fname, mname, lname, email, password, role FROM users WHERE email = ? LIMIT 1');
            $stmt->execute(array($email));
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $storedHash = (string) ($user['password'] ?? '');
                $validPass  = ($storedHash !== '' && (password_verify($password, $storedHash) || hash_equals($storedHash, $password)));

                if ($validPass) {
                    session_regenerate_id(true);
                    $role     = strtolower(trim((string) ($user['role'] ?? 'user')));
                    $fullName = trim((string) (($user['fname'] ?? '') . ' ' . ($user['mname'] ?? '') . ' ' . ($user['lname'] ?? '')));

                    $_SESSION['user_id']  = (int) $user['id'];
                    $_SESSION['fullname'] = $fullName;
                    $_SESSION['email']    = (string) ($user['email'] ?? '');
                    $_SESSION['role']     = $role;

                    if ($role === 'admin') {
                        $_SESSION['admin_id']   = (int) $user['id'];
                        $_SESSION['admin_name'] = $fullName !== '' ? $fullName : 'Administrator';
                    }

                    // Always return to the exact page that required login
                    header('Location: ' . $redirectTarget);
                    exit();
                }
            }

            $errorMessage = $errorMessages['invalid_credentials'];
        } catch (Throwable $e) {
            error_log('Login error: ' . $e->getMessage());
            $errorMessage = $errorMessages['db'];
        }
    }
}

$registerUrl = '/pages/register.php?redirect=' . urlencode($redirectTarget);
$is_page     = true;
include __DIR__ . '/../includes/header.php';
?>

<style>
    .login-wrap { max-width: 440px; margin: 36px auto; background: #fff; border: 1.5px solid #cbd5e1; border-top: 4px solid #0B2545; border-radius: 10px; padding: 28px; }
    .login-wrap h2 { margin: 0 0 6px; color: #0B2545; text-align: center; }
    .login-wrap p.sub { margin: 0 0 20px; color: #64748b; text-align: center; font-size: 0.92rem; }
    .login-alert { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 11px 14px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; font-size: 0.9rem; }
    .login-field { margin-bottom: 14px; }
    .login-field label { display: block; font-weight: 600; color: #0B2545; margin-bottom: 6px; font-size: 0.9rem; }
    .login-field input { width: 100%; padding: 11px 13px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box; background: #f8fafc; }
    .login-actions { display: flex; flex-direction: column; gap: 10px; margin-top: 18px; }
    .btn-login-submit { width: 100%; background: #ff6600; color: #fff; border: none; border-radius: 8px; padding: 12px; font-size: 0.98rem; font-weight: 700; cursor: pointer; }
    .btn-login-submit:hover { background: #e65c00; }
    .register-box { margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0; text-align: center; }
    .register-box span { display: block; color: #475569; font-size: 0.9rem; margin-bottom: 10px; }
    .btn-register-link { display: inline-block; width: 100%; box-sizing: border-box; background: #0B2545; color: #fff; text-decoration: none; padding: 11px 14px; border-radius: 8px; font-weight: 700; font-size: 0.94rem; }
    .btn-register-link:hover { background: #143a66; }
</style>

<main class="login-wrap">
    <h2>Sign In to UniFind</h2>
    <p class="sub">Access your account to report and manage campus items.</p>

    <?php if ($errorMessage !== ''): ?>
        <div class="login-alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form action="/pages/login.php?redirect=<?php echo htmlspecialchars(urlencode($redirectTarget), ENT_QUOTES, 'UTF-8'); ?>" method="POST">
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirectTarget, ENT_QUOTES, 'UTF-8'); ?>">

        <div class="login-field">
            <label for="identifier">Email</label>
            <input type="email" id="identifier" name="identifier" required autocomplete="email">
        </div>

        <div class="login-field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <div class="login-actions">
            <button type="submit" class="btn-login-submit">Login</button>
        </div>
    </form>

    <div class="register-box">
        <span>Don't have an account yet?</span>
        <a href="<?php echo htmlspecialchars($registerUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn-register-link">Register</a>
    </div>
</main>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
