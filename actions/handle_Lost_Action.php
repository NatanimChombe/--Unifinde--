 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db.php';

$allowedReturns = ['lost_item.php', 'found_item.php'];
$returnTo = $_POST['return_to'] ?? $_GET['return_to'] ?? 'lost_item.php';
if (!in_array($returnTo, $allowedReturns, true)) {
    $returnTo = 'lost_item.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/{$returnTo}");
    exit();
}

$action        = $_POST['action'] ?? '';
$itemId        = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$isAdmin       = (($_SESSION['role'] ?? '') === 'admin') || isset($_SESSION['admin_id']);

if ($itemId <= 0 || ($currentUserId <= 0 && !$isAdmin)) {
    header("Location: ../pages/login.php?error=login_required");
    exit();
}

try {
    $stmt = $pdo->prepare("SELECT * FROM lost_items WHERE id = ? LIMIT 1");
    $stmt->execute([$itemId]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        header("Location: ../pages/{$returnTo}?error=not_found");
        exit();
    }

    $ownerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
    if (!$isAdmin && $currentUserId !== $ownerId) {
        header("Location: ../pages/{$returnTo}?error=forbidden");
        exit();
    }

    if ($action === 'update' || isset($_POST['save_changes'])) {
        $category    = trim((string)($_POST['category'] ?? ''));
        $itemName    = trim((string)($_POST['item_name'] ?? ''));
        // Lock reporter name to existing DB value (ignore $_POST['student_name'])
        $studentName = trim((string)($item['student_name'] ?? $item['fullname'] ?? ''));
        $phoneNumber = preg_replace('/\D+/', '', trim((string)($_POST['phone_number'] ?? '')));
        $dateLost    = trim((string)($_POST['date_lost'] ?? ''));
        $placeLost   = trim((string)($_POST['place_lost'] ?? ''));
        $specialSign = trim((string)($_POST['description'] ?? ''));
        $photoName   = trim((string)($_POST['existing_photo'] ?? ($item['item_photo'] ?? '')));

        if ($itemName === '' || !preg_match('/^[0-9]{7,15}$/', $phoneNumber)) {
            header("Location: ../pages/edit_lost.php?id={$itemId}&return_to=" . urlencode($returnTo) . "&error=invalid_input");
            exit();
        }

        if (!empty($_FILES['item_photo']['name']) && $_FILES['item_photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['item_photo']['name'], PATHINFO_EXTENSION));
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowedExt, true) && $_FILES['item_photo']['size'] <= 5 * 1024 * 1024) {
                $uploadDir = __DIR__ . '/../asset/upload/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }
                $newFileName = 'lost_' . $itemId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['item_photo']['tmp_name'], $uploadDir . $newFileName)) {
                    $photoName = 'asset/upload/' . $newFileName;
                }
            }
        }

        $update = $pdo->prepare("
            UPDATE lost_items
            SET student_name = ?,
                category = ?,
                phone_number = ?,
                item_name = ?,
                special_sign = ?,
                item_photo = ?,
                date_lost = ?,
                place_lost = ?
            WHERE id = ?
        ");
        $update->execute([
            $studentName,
            $category !== '' ? $category : null,
            $phoneNumber,
            $itemName,
            $specialSign,
            $photoName !== '' ? $photoName : null,
            $dateLost !== '' ? $dateLost : null,
            $placeLost !== '' ? $placeLost : null,
            $itemId,
        ]);

        header("Location: ../pages/{$returnTo}?updated=1");
        exit();
    }

    if ($action === 'claim') {
        $pdo->beginTransaction();

        $insert = $pdo->prepare("
            INSERT INTO accepted_items
                (source_type, original_lost_id, user_id, student_name, phone_number, item_name, category, special_sign, item_photo, date_lost, place_lost, claimed_by_user_id, accepted_at)
            VALUES
                ('lost', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $insert->execute([
            (int) $item['id'],
            $item['user_id'] ?? null,
            $item['student_name'] ?? '',
            $item['phone_number'] ?? '',
            $item['item_name'] ?? 'Unnamed Item',
            $item['category'] ?? '',
            $item['special_sign'] ?? '',
            $item['item_photo'] ?? null,
            $item['date_lost'] ?? null,
            $item['place_lost'] ?? null,
            $currentUserId ?: null,
        ]);

        $delete = $pdo->prepare("DELETE FROM lost_items WHERE id = ?");
        $delete->execute([$itemId]);

        $pdo->commit();
        header("Location: ../pages/accepted_items.php?claimed=1");
        exit();
    }

    if ($action === 'delete') {
        $delete = $pdo->prepare("DELETE FROM lost_items WHERE id = ?");
        $delete->execute([$itemId]);
        header("Location: ../pages/{$returnTo}?deleted=1");
        exit();
    }

    header("Location: ../pages/{$returnTo}?error=invalid_action");
    exit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('UniFind handle_Lost_Action error: ' . $e->getMessage());
    header("Location: ../pages/{$returnTo}?error=db");
    exit();
}
