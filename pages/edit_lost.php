<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

if ($currentUserId <= 0 && !$isAdmin) {
    header("Location: login.php?error=login_required");
    exit();
}

$is_page = true;

require_once '../includes/db.php';
require_once '../includes/item_helpers.php';

$itemId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($itemId <= 0) {
    header("Location: lost_item.php?error=invalid_id");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM lost_items WHERE id = ? LIMIT 1");
$stmt->execute([$itemId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header("Location: lost_item.php?error=not_found");
    exit();
}

$ownerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
if (!$isAdmin && $currentUserId !== $ownerId) {
    header("Location: lost_item.php?error=forbidden");
    exit();
}

$allowedReturns = ['lost_item.php', 'found_item.php'];
$returnTo = $_GET['return_to'] ?? $_POST['return_to'] ?? 'lost_item.php';
if (!in_array($returnTo, $allowedReturns, true)) {
    $returnTo = 'lost_item.php';
}

$categories = getItemCategories();

$currentCategory = trim((string)($item['category'] ?? $item['item_category'] ?? ''));
$currentName     = trim((string)($item['item_name'] ?? $item['name'] ?? $item['title'] ?? ''));
$currentDesc     = trim((string)($item['description'] ?? $item['item_description'] ?? $item['special_sign'] ?? ''));
$currentPlace    = trim((string)($item['place_lost'] ?? $item['last_seen'] ?? $item['location'] ?? ''));
$currentDate     = trim((string)($item['date_lost'] ?? ''));
$currentPhone    = trim((string)($item['phone_number'] ?? $item['phone'] ?? ''));
$currentStudent  = trim((string)($item['student_name'] ?? $item['fullname'] ?? ''));
$currentPhoto    = trim((string)($item['item_photo'] ?? $item['photo'] ?? ''));

$selectedCategory = '';
foreach (array_keys($categories) as $catKey) {
    if (strcasecmp($currentCategory, $catKey) === 0 || normalizeCategory($currentCategory) === normalizeCategory($catKey)) {
        $selectedCategory = $catKey;
        break;
    }
}
if ($selectedCategory === '' && function_exists('detectMatchedCategory')) {
    $detected = detectMatchedCategory($currentCategory !== '' ? $currentCategory : $currentName, $currentDesc);
    if (isset($categories[$detected])) {
        $selectedCategory = $detected;
    }
}
if ($selectedCategory === '' && !empty($categories)) {
    $selectedCategory = (string) array_key_first($categories);
}

include '../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    .edit-container { max-width: 1000px; margin: 36px auto; padding: 0 24px; color: #1e293b; }
    .edit-title { text-align: center; font-size: 1.9rem; color: #0B2545; margin-bottom: 6px; }
    .edit-subtitle { text-align: center; color: #64748b; margin-bottom: 24px; }
    .edit-card { background: #fff; border: 1.5px solid #cbd5e1; border-top: 4px solid #0B2545; border-radius: 10px; padding: 28px; }
    .form-section { margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid #e2e8f0; }
    .form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .form-section-title { font-size: 1.05rem; font-weight: 600; color: #0B2545; margin-bottom: 12px; border-bottom: 2.5px solid #0B2545; display: inline-block; padding-bottom: 4px; }
    .form-grid { display: grid; gap: 16px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .form-group label { display: block; font-weight: 500; margin-bottom: 6px; color: #0B2545; font-size: 0.9rem; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 13px; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #f8fafc; font-family: inherit; box-sizing: border-box; }
    .form-group input[readonly] { background: #e2e8f0; color: #475569; cursor: not-allowed; }
    .form-group textarea { min-height: 90px; resize: vertical; }
    .category-buttons { display: flex; flex-wrap: wrap; gap: 10px; }
    .cat-pill { position: relative; display: inline-flex; align-items: center; gap: 8px; background: #0B2545; color: #fff; padding: 9px 16px; border-radius: 8px; cursor: pointer; border: 1.5px solid #0B2545; font-size: 0.9rem; }
    .cat-pill input { position: absolute; opacity: 0; width: 1px; height: 1px; pointer-events: none; }
    .cat-pill:has(input:checked) { background: #F97316; border-color: #F97316; }
    .form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 22px; padding-top: 18px; border-top: 1.5px solid #cbd5e1; }
    .btn-cancel { padding: 10px 20px; border-radius: 8px; background: #f1f5f9; color: #0B2545; border: 1.5px solid #cbd5e1; text-decoration: none; font-weight: 500; }
    .btn-save { padding: 10px 24px; border-radius: 8px; background: #F97316; color: #fff; border: 1.5px solid #F97316; font-weight: 600; cursor: pointer; }
    .btn-save:hover { background: #ea580c; border-color: #ea580c; }
    @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .form-actions { flex-direction: column; } }
</style>

<main class="edit-container">
    <h2 class="edit-title">Edit Lost Item</h2>
    <p class="edit-subtitle">Update your lost item details and save to return to the previous page.</p>

    <form action="../actions/handle_Lost_Action.php" method="POST" enctype="multipart/form-data" class="edit-card">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $itemId; ?>">
        <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($returnTo, ENT_QUOTES); ?>">
        <input type="hidden" name="existing_photo" value="<?php echo htmlspecialchars($currentPhoto, ENT_QUOTES); ?>">

        <div class="form-section">
            <h3 class="form-section-title">Item Category</h3>
            <div class="category-buttons">
                <?php foreach ($categories as $category => $iconClass): ?>
                    <label class="cat-pill">
                        <input
                            type="radio"
                            name="category"
                            value="<?php echo htmlspecialchars($category, ENT_QUOTES); ?>"
                            <?php echo ($selectedCategory === $category) ? 'checked' : ''; ?>
                            required
                        >
                        <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                        <?php echo htmlspecialchars($category); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-section">
            <h3 class="form-section-title">Item &amp; Contact Details</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="item_name">Item Name</label>
                    <input type="text" id="item_name" name="item_name" value="<?php echo htmlspecialchars($currentName); ?>" required>
                </div>
                <div class="form-group">
                    <label for="student_name">Reported By (Locked)</label>
                    <input type="text" id="student_name" name="student_name" value="<?php echo htmlspecialchars($currentStudent); ?>" readonly aria-readonly="true">
                </div>
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($currentPhone); ?>" inputmode="numeric" pattern="[0-9]{7,15}" maxlength="15" required>
                </div>
                <div class="form-group">
                    <label for="date_lost">Date Lost</label>
                    <input type="date" id="date_lost" name="date_lost" value="<?php echo htmlspecialchars($currentDate); ?>" required>
                </div>
                <div class="form-group">
                    <label for="place_lost">Place Lost</label>
                    <input type="text" id="place_lost" name="place_lost" value="<?php echo htmlspecialchars($currentPlace); ?>" required>
                </div>
                <div class="form-group">
                    <label for="item_photo">Replace Photo (Optional)</label>
                    <input type="file" id="item_photo" name="item_photo" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>
            <div class="form-group" style="margin-top:16px;">
                <label for="description">Description / Special Marks</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($currentDesc); ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?php echo htmlspecialchars($returnTo, ENT_QUOTES); ?>" class="btn-cancel">Cancel</a>
            <button type="submit" name="save_changes" class="btn-save">Save Changes</button>
        </div>
    </form>
</main>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
