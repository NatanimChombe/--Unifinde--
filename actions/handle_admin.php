 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';

// 1. Admin authentication
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /pages/login.php?error=access_denied');
    exit();
}

// 2. Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Admin/dashboard.php?error=invalid_method');
    exit();
}

$action   = trim((string) ($_POST['action'] ?? ''));
$itemType = strtolower(trim((string) ($_POST['item_type'] ?? '')));
$id       = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($action !== 'delete_item' || $id <= 0) {
    header('Location: /Admin/dashboard.php?error=invalid_request');
    exit();
}

$tableMap = array(
    'lost'     => 'lost_items',
    'found'    => 'found_items',
    'accepted' => 'accepted_items',
);

if (!isset($tableMap[$itemType])) {
    header('Location: /Admin/dashboard.php?error=invalid_type');
    exit();
}

$table = $tableMap[$itemType];

try {
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('Database connection ($pdo) is not initialized.');
    }

    // Fetch existing row so we can safely remove its uploaded photo if present
    $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE id = ? LIMIT 1");
    $stmt->execute(array($id));
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        header('Location: /Admin/dashboard.php?error=not_found');
        exit();
    }

    $photoRaw = trim((string) (
        $item['item_photo']
        ?? $item['lost_photo']
        ?? $item['found_photo']
        ?? $item['photo']
        ?? ''
    ));

    // Delete database record
    $del = $pdo->prepare("DELETE FROM `{$table}` WHERE id = ?");
    $del->execute(array($id));

    // Safely delete the image file only if it lives inside /uploads/
    if ($photoRaw !== '') {
        $uploadsRoot = realpath(__DIR__ . '/../uploads');
        $candidate   = realpath(__DIR__ . '/../' . ltrim($photoRaw, '/\\'));
        if (
            $uploadsRoot !== false &&
            $candidate !== false &&
            strpos($candidate, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 &&
            is_file($candidate)
        ) {
            @unlink($candidate);
        }
    }

    header('Location: /Admin/dashboard.php?deleted=1');
    exit();
} catch (Throwable $e) {
    error_log('handle_admin delete error: ' . $e->getMessage());
    header('Location: /Admin/dashboard.php?error=db');
    exit();
}
