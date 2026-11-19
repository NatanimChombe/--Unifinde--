<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../admin/login.php");
    exit();
}

$action    = $_POST['action'] ?? '';
$item_type = $_POST['item_type'] ?? '';
$item_id   = (int) ($_POST['id'] ?? 0);

$allowed_tables = [
    'lost'  => ['table' => 'lost_items',  'photo_col' => 'item_photo'],
    'found' => ['table' => 'found_items', 'photo_col' => 'item_photo'],
];

if (!isset($allowed_tables[$item_type]) || $item_id <= 0) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$table     = $allowed_tables[$item_type]['table'];
$photo_col = $allowed_tables[$item_type]['photo_col'];

if ($action === 'claim_item') {
    try {
        $stmt = $pdo->prepare("UPDATE {$table} SET status = 'claimed', completed_at = NOW() WHERE id = ?");
        $stmt->execute([$item_id]);
    } catch (PDOException $e) {
        // Fallback if completed_at column does not exist yet
        $stmt = $pdo->prepare("UPDATE {$table} SET status = 'claimed' WHERE id = ?");
        $stmt->execute([$item_id]);
    }
    header("Location: ../admin/dashboard.php?claimed=1");
    exit();
}

if ($action === 'delete_item') {
    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if ($item) {
        if (!empty($item[$photo_col])) {
            $photo_path = '../' . ltrim($item[$photo_col], '/');
            if (file_exists($photo_path)) {
                unlink($photo_path);
            }
        }
        $del = $pdo->prepare("DELETE FROM {$table} WHERE id = ?");
        $del->execute([$item_id]);
    }
    header("Location: ../admin/dashboard.php?deleted=1");
    exit();
}

header("Location: ../admin/dashboard.php");
exit();