 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function unifind_is_logged_in(): bool
{
    return isset($_SESSION['user_id'])
        || isset($_SESSION['admin_id'])
        || (($_SESSION['role'] ?? '') === 'admin');
}

function unifind_sanitize_redirect(string $target, string $fallback = '/index.php'): string
{
    $target = trim($target);
    if ($target === '') {
        return $fallback;
    }

    // Allow only relative paths starting with a single '/' (blocks protocol-relative //evil.com and external URLs)
    if ($target[0] !== '/' || (isset($target[1]) && ($target[1] === '/' || $target[1] === '\\'))) {
        return $fallback;
    }

    if (preg_match('/[\r\n]/', $target)) {
        return $fallback;
    }

    return $target;
}

function unifind_require_login(string $errorCode = 'login_required', string $defaultRedirect = ''): void
{
    if (unifind_is_logged_in()) {
        return;
    }

    $rawRequest = $defaultRedirect !== '' ? $defaultRedirect : (string) ($_SERVER['REQUEST_URI'] ?? '/index.php');
    $safeTarget = urlencode(unifind_sanitize_redirect($rawRequest, '/index.php'));
    $code       = urlencode($errorCode);

    header('Location: /pages/login.php?error=' . $code . '&redirect=' . $safeTarget);
    exit();
}
