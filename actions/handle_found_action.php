<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/found_item.php?error=invalid_method');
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
    header('Location: /pages/found_item.php?error=invalid_request');
    exit();
}

try {
    $stmt = $pdo->prepare('SELECT * FROM found_items WHERE id = ? LIMIT 1');
    $stmt->execute(array($id));
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        header('Location: /pages/found_item.php?error=not_found');
        exit();
    }

    $ownerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
    if (!$isAdmin && ($currentUserId <= 0 || $currentUserId !== $ownerId)) {
        header('Location: /pages/found_item.php?error=forbidden');
        exit();
    }

    if ($action === 'claim') {
        $pdo->beginTransaction();

        $studentName = trim((string) (
            $item['finder_name']
            ?? $item['student_name']
            ?? $item['fullname']
            ?? $item['reported_by']
            ?? ($_SESSION['fullname'] ?? 'Unknown')
        ));

        $phoneNumber = trim((string) (
            $item['phone_number']
            ?? $item['phone']
            ?? $item['contact_phone']
            ?? $item['contact_number']
            ?? ''
        ));

        $itemName    = trim((string) ($item['item_name'] ?? $item['name'] ?? $item['title'] ?? 'Found Item'));
        $category    = trim((string) ($item['category'] ?? $item['item_category'] ?? $itemName));
        $specialSign = trim((string) ($item['description'] ?? $item['item_description'] ?? $item['special_sign'] ?? ''));
        $itemPhoto   = trim((string) ($item['item_photo'] ?? $item['found_photo'] ?? $item['photo'] ?? $item['image'] ?? ''));
        $dateFound   = !empty($item['date_found']) ? $item['date_found'] : (!empty($item['found_date']) ? $item['found_date'] : date('Y-m-d'));
        $placeFound  = trim((string) ($item['place_found'] ?? $item['found_location'] ?? $item['location'] ?? 'Not provided'));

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
            'found',
            $id,
            $ownerId > 0 ? $ownerId : null,
            $studentName,
            $phoneNumber,
            $itemName,
            $category,
            $specialSign,
            $itemPhoto,
            $dateFound,
            $placeFound,
            $currentUserId > 0 ? $currentUserId : null,
        ));

        $delete = $pdo->prepare('DELETE FROM found_items WHERE id = ?');
        $delete->execute(array($id));

        $pdo->commit();

        header('Location: /pages/found_item.php?claimed=1');
        exit();
    }

    if ($action === 'delete') {
        $photoRaw = trim((string) ($item['item_photo'] ?? $item['found_photo'] ?? $item['photo'] ?? ''));

        $delete = $pdo->prepare('DELETE FROM found_items WHERE id = ?');
        $delete->execute(array($id));

        if ($photoRaw !== '') {
            $uploadsRoot = realpath(__DIR__ . '/../uploads');
            $candidate   = realpath(__DIR__ . '/../' . ltrim($photoRaw, '/\\'));
            if ($uploadsRoot !== false && $candidate !== false && strpos($candidate, $uploadsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
                @unlink($candidate);
            }
        }

        header('Location: /pages/found_item.php?deleted=1');
        exit();
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('handle_found_action error: ' . $e->getMessage());
    header('Location: /pages/found_item.php?error=db');
    exit();
}
