<?php
/**
 * Found Items Registry Page (pages/found_item.php)
 *
 * Visible only to registered/logged-in users and admins. Redirects guests
 * to login.php with their intended destination so they return after login.
 */

require_once '../includes/auth_guard.php';
unifind_require_login('found_item.php', 'login_required_found');

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

$is_page = true;

require_once '../includes/db.php';
require_once '../includes/item_helpers.php';

$stmt = $pdo->query("SELECT * FROM found_items ORDER BY id DESC");
$found_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = getItemCategories();

include '../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">

<style>
    .item-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .item-actions form { margin: 0; }
    .item-actions .action-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 12px; border-radius: 6px; font-size: 0.85rem;
        font-weight: 600; text-decoration: none; border: none; cursor: pointer;
    }
    .contact-btn { background: #0B2545; color: #ffffff; }
    .contact-btn:hover { background: #143a66; }
    .edit-btn { background: #f59e0b; color: #ffffff; }
    .edit-btn:hover { background: #d97706; }
    .claimed-btn { background: #16a34a; color: #ffffff; }
    .claimed-btn:hover { background: #15803d; }
    .delete-btn { background: #dc2626; color: #ffffff; }
    .delete-btn:hover { background: #b91c1c; }

    .status-banner { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 500; }
    .status-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .status-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
</style>

<div class="found-container">
    <h2 class="found-title">Found Items</h2>
    <p class="found-subtitle">Browse found items by selecting a category.</p>

    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <div class="status-banner status-success">Found item submitted successfully!</div>
    <?php elseif (isset($_GET['updated']) && $_GET['updated'] === '1'): ?>
        <div class="status-banner status-success">Found item updated successfully!</div>
    <?php elseif (isset($_GET['claimed']) && $_GET['claimed'] === '1'): ?>
        <div class="status-banner status-success">Item marked as claimed and migrated to the Accepted page!</div>
    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] === '1'): ?>
        <div class="status-banner status-success">Found item deleted successfully.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="status-banner status-error">Action could not be completed. Please try again.</div>
    <?php endif; ?>

    <div class="category-buttons">
        <button type="button" class="active" onclick="filterItems('All Items', this)">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i> All Items
        </button>
        <?php foreach ($categories as $category => $iconClass): ?>
            <button type="button" onclick="filterItems(<?php echo htmlspecialchars(json_encode($category), ENT_QUOTES); ?>, this)">
                <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                <?php echo htmlspecialchars($category); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <p id="result-count"></p>

    <div class="items-grid">
        <?php foreach ($found_items as $item): ?>
            <?php
            $itemId      = (int) $item['id'];
            $itemOwnerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
            $canManage   = ($isAdmin || ($currentUserId > 0 && $currentUserId === $itemOwnerId));

            $itemCategory = trim($item['category'] ?? '');
            if ($itemCategory === '') {
                $itemCategory = trim($item['item_name'] ?? '');
            }

            $matchedCategory  = detectMatchedCategory($itemCategory, $item['description'] ?? '');
            $uploadedPhotoUrl = resolveItemPhotoPath($item['item_photo'] ?? '');
            $isDefaultPhoto   = ($uploadedPhotoUrl === '');
            $displayPhotoUrl  = $isDefaultPhoto ? getDefaultPhotoForCategory($matchedCategory) : $uploadedPhotoUrl;
            $photoAlt         = $isDefaultPhoto ? (($matchedCategory !== '' ? $matchedCategory : 'Found Item') . ' Default Photo') : 'Found Item Photo';

            $phoneNumber = trim((string)($item['phone_number'] ?? ''));
            $cleanPhone  = preg_replace('/[^0-9+]/', '', $phoneNumber);
            ?>

            <div
                class="item-card"
                data-category="<?php echo htmlspecialchars(normalizeCategory($itemCategory), ENT_QUOTES); ?>"
                data-matched-category="<?php echo htmlspecialchars(normalizeCategory($matchedCategory), ENT_QUOTES); ?>"
                data-category-raw="<?php echo htmlspecialchars(strtolower($itemCategory), ENT_QUOTES); ?>"
            >
                <img src="<?php echo htmlspecialchars($displayPhotoUrl, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($photoAlt, ENT_QUOTES); ?>">
                <h3><?php echo htmlspecialchars($item['item_name'] ?? 'Unnamed Item'); ?></h3>
                <p class="item-description"><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($item['description'] ?? '')); ?></p>
                <p><strong>Date Found:</strong> <?php echo htmlspecialchars($item['date_found'] ?? 'Not provided'); ?></p>
                <p><strong>Place Found:</strong> <?php echo htmlspecialchars($item['place_found'] ?? 'Not provided'); ?></p>
                <p><strong>Finder Name:</strong> <?php echo htmlspecialchars($item['finder_name'] ?? 'Not provided'); ?></p>

                <div class="item-actions">
                    <?php if ($cleanPhone !== ''): ?>
                        <a href="tel:<?php echo htmlspecialchars($cleanPhone, ENT_QUOTES); ?>" class="action-btn contact-btn">
                            <i class="fas fa-phone" aria-hidden="true"></i> Contact: <?php echo htmlspecialchars($phoneNumber); ?>
                        </a>
                    <?php else: ?>
                        <button type="button" class="action-btn contact-btn" disabled>Contact Unavailable</button>
                    <?php endif; ?>

                    <?php if ($canManage): ?>
                        <a href="edit_found.php?id=<?php echo $itemId; ?>&return_to=found_item.php" class="action-btn edit-btn">
                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
                        </a>

                        <form action="../actions/handle_found_action.php" method="POST"
                              onsubmit="return confirm('Mark this item as Claimed and migrate it to the Accepted page?');">
                            <input type="hidden" name="action" value="claim">
                            <input type="hidden" name="id" value="<?php echo $itemId; ?>">
                            <button type="submit" class="action-btn claimed-btn">
                                <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Claimed
                            </button>
                        </form>

                        <form action="../actions/handle_found_action.php" method="POST"
                              onsubmit="return confirm('Permanently delete this found item?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $itemId; ?>">
                            <button type="submit" class="action-btn delete-btn">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i> Delete
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="no-items hidden" id="no-items">
            <h3>No Found Items Available</h3>
            <p>There are currently no items in this category.</p>
        </div>
    </div>
</div>

<script src="../asset/js/lost_item.js"></script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
