<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function unifind_allowed_redirects(): array
{
    return [
        'found_item.php',
        'lost_item.php',
        'register_lost.php',
        'register_found.php',
        'accepted_items.php',
    ];
}

function unifind_sanitize_redirect(?string $target, string $default = '../index.php'): string
{
    $target = trim((string) $target);
    if ($target === '') {
        return $default;
    }

    $basename = basename(parse_url($target, PHP_URL_PATH) ?? '');
    if (in_array($basename, unifind_allowed_redirects(), true)) {
        return $basename;
    }

    return $default;
}

function unifind_require_login(string $targetPage, string $errorCode = 'login_required'): void
{
    $currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
    $isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

    if ($currentUserId > 0 || $isAdmin) {
        return;
    }

    $safeTarget = unifind_sanitize_redirect($targetPage, 'lost_item.php');
    $_SESSION['redirect_after_login'] = $safeTarget;

    $query = http_build_query([
        'redirect' => $safeTarget,
        'error'    => $errorCode,
    ]);

    header("Location: login.php?{$query}");
    exit();
}

function unifind_consume_login_redirect(?string $requestedTarget = null): string
{
    $target = $requestedTarget;
    if ($target === null || trim($target) === '') {
        $target = $_SESSION['redirect_after_login'] ?? '';
    }

    unset($_SESSION['redirect_after_login']);

    $safe = unifind_sanitize_redirect($target, '');
    if ($safe !== '') {
        return $safe;
    }

    $isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);
    return $isAdmin ? '../admin/dashboard.php' : '../index.php';
}
