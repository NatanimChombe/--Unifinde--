
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db.php';

// Verify admin access
if (
    !isset($_SESSION['admin_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../admin/login.php");
    exit();
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../admin/dashboard.php");
    exit();
}

$action    = $_POST['action'] ?? '';
$item_type = $_POST['item_type'] ?? '';
$item_id   = (int) ($_POST['id'] ?? 0);

// Only these tables can be deleted through this handler
$allowed_tables = [
    'lost'  => 'lost_items',
    'found' => 'found_items'
];

if (
    $action !== 'delete_item' ||
    !isset($allowed_tables[$item_type]) ||
    $item_id <= 0
) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$table = $allowed_tables[$item_type];

try {
    $stmt = $pdo->prepare(
        "SELECT item_photo FROM {$table} WHERE id = ?"
    );
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $del = $pdo->prepare(
            "DELETE FROM {$table} WHERE id = ?"
        );
        $del->execute([$item_id]);

        // Remove associated photo after successful deletion
        if (!empty($item['item_photo'])) {
            $photo_path = '../' . ltrim($item['item_photo'], '/');

            if (is_file($photo_path)) {
                unlink($photo_path);
            }
        }
    }

    header("Location: ../admin/dashboard.php?deleted=1");
    exit();

} catch (PDOException $e) {
    error_log("Admin deletion error: " . $e->getMessage());

    header("Location: ../admin/dashboard.php?error=delete_failed");
    exit();
}
