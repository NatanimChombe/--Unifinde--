<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/lost_item.php?error=invalid_method');
    exit();
}

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : (int) ($_SESSION['admin_id'] ?? 0);
$isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

if ($currentUserId <= 0 && !$isAdmin) {
    header('Location: /pages/login.php?error=login_required');
    exit();
}

$action = trim((string) ($_POST['action'] ?? ''));
$id     = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0 || !in_array($action, array('claim', 'delete'), true)) {
    header('Location: /pages/lost_item.php?error=invalid_request');
    exit();
}

try {
    $stmt = $pdo->prepare('SELECT * FROM lost_items WHERE id = ? LIMIT 1');
    $stmt->execute(array($id));
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        header('Location: /pages/lost_item.php?error=not_found');
        exit();
    }

    $ownerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
    if (!$isAdmin && ($currentUserId <= 0 || $currentUserId !== $ownerId)) {
        header('Location: /pages/lost_item.php?error=forbidden');
        exit();
    }

    if ($action === 'claim') {
        $pdo->beginTransaction();

        $studentName = trim((string) (
            $item['student_name']
            ?? $item['fullname']
            ?? $item['reported_by']
            ?? $item['username']
            ?? ($_SESSION['fullname'] ?? 'Unknown')
        ));

        $phoneNumber = trim((string) (
            $item['phone_number']
            ?? $item['phone']
            ?? $item['contact_number']
            ?? ''
        ));

        $itemName    = trim((string) ($item['item_name'] ?? $item['name'] ?? $item['title'] ?? 'Lost Item'));
        $category    = trim((string) ($item['category'] ?? $item['item_category'] ?? $itemName));
        $specialSign = trim((string) ($item['special_sign'] ?? $item['description'] ?? $item['item_description'] ?? ''));
        $itemPhoto   = trim((string) ($item['item_photo'] ?? $item['lost_photo'] ?? $item['photo'] ?? $item['image'] ?? ''));
        $dateLost    = !empty($item['date_lost']) ? $item['date_lost'] : (!empty($item['lost_date']) ? $item['lost_date'] : date('Y-m-d'));
        $placeLost   = trim((string) ($item['place_lost'] ?? $item['last_seen'] ?? $item['location'] ?? $item['lost_location'] ?? 'Not provided'));

        $insert = $pdo->prepare('
            INSERT INTO accepted_items (
                source_type,
                original_lost_id,
                user_id,
                student_name,
                phone_number,
                item_name,
                category,
                special_sign,
                item_photo,
                date_lost,
                place_lost,
                claimed_by_user_id,
                accepted_at,
                archived_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ');

        $insert->execute(array(
            'lost',
            $id,
            $ownerId > 0 ? $ownerId : null,
            $studentName,
            $phoneNumber,
            $itemName,
            $category,
            $specialSign,
            $itemPhoto,
            $dateLost,
            $placeLost,
            $currentUserId > 0 ? $currentUserId : null,
        ));

        $delete = $pdo->prepare('DELETE FROM lost_items WHERE id = ?');
        $delete->execute(array($id));

        $pdo->commit();

        header('Location: /pages/lost_item.php?claimed=1');
        exit();
    }

    if ($action === 'delete') {
        $delete = $pdo->prepare('DELETE FROM lost_items WHERE id = ?');
        $delete->execute(array($id));

        header('Location: /pages/lost_item.php?deleted=1');
        exit();
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('handle_lost_action error: ' . $e->getMessage());
    header('Location: /pages/lost_item.php?error=db');
    exit();
}
