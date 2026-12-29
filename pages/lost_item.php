 <?php
/**
 * Lost Items Registry Page (pages/lost_item.php)
 *
 * Publicly viewable without login. Displays all reported lost items,
 * Contact phone number, and Edit / Claimed / Delete actions.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_page = true;

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/item_helpers.php';

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

$lost_items = array();
$db_error   = false;

try {
    $stmt = $pdo->query('
        SELECT lost_items.*,
               users.fname AS user_fname,
               users.mname AS user_mname,
               users.lname AS user_lname,
               users.email AS user_email
        FROM lost_items
        LEFT JOIN users ON lost_items.user_id = users.id
        ORDER BY lost_items.id DESC
    ');
    $lost_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    error_log('Lost items join query error: ' . $e->getMessage());
    try {
        $stmt       = $pdo->query('SELECT * FROM lost_items ORDER BY id DESC');
        $lost_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e2) {
        error_log('Lost items fallback query error: ' . $e2->getMessage());
        $db_error = true;
    }
}

$categories = function_exists('getItemCategories') ? getItemCategories() : array();

function getItemValue($item, $columns, $default = 'Not provided')
{
    foreach ($columns as $column) {
        if (isset($item[$column]) && trim((string) $item[$column]) !== '') {
            return $item[$column];
        }
    }
    return $default;
}

function getLostReporterName(array $item): string
{
    $parts = array(
        trim((string) ($item['user_fname'] ?? '')),
        trim((string) ($item['user_mname'] ?? '')),
        trim((string) ($item['user_lname'] ?? '')),
    );
    $fullName = trim(implode(' ', array_filter($parts, static function ($p) {
        return $p !== '';
    })));

    if ($fullName !== '') {
        return $fullName;
    }

    return (string) getItemValue(
        $item,
        array('fullname', 'student_name', 'reported_by', 'username', 'user_email', 'email'),
        'Not provided'
    );
}

include __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="/asset/css/lost_item.css">

<style>
    .card-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .card-actions form { margin: 0; }
    .card-actions .action-btn {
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

    @media (max-width: 768px) {
        .category-buttons { display: none !important; }
    }
</style>

<div class="lost-container">
    <h2 class="lost-title">Lost Items</h2>
    <p class="lost-subtitle">Browse items reported lost at Wachemo University.</p>

    <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
        <div class="status-banner status-success">Lost item reported successfully!</div>
    <?php elseif (isset($_GET['updated']) && $_GET['updated'] === '1'): ?>
        <div class="status-banner status-success">Lost item updated successfully!</div>
    <?php elseif (isset($_GET['claimed']) && $_GET['claimed'] === '1'): ?>
        <div class="status-banner status-success">Item marked as claimed and migrated to the Accepted page!</div>
    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] === '1'): ?>
        <div class="status-banner status-success">Lost item deleted successfully.</div>
    <?php elseif ($db_error || isset($_GET['error'])): ?>
        <div class="status-banner status-error">Action could not be completed. Please try again.</div>
    <?php endif; ?>

    <div class="category-buttons">
        <button type="button" class="active" onclick="filterLostItems('All Items', this)">
            <i class="fa-solid fa-layer-group" aria-hidden="true"></i> All Items
        </button>
        <?php foreach ($categories as $category => $iconClass): ?>
            <button type="button" onclick="filterLostItems(<?php echo htmlspecialchars(json_encode($category), ENT_QUOTES); ?>, this)">
                <i class="<?php echo htmlspecialchars($iconClass, ENT_QUOTES); ?>" aria-hidden="true"></i>
                <?php echo htmlspecialchars($category); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <p id="result-count"></p>

    <div class="items-grid">
        <?php foreach ($lost_items as $item): ?>
            <?php
            $itemId      = (int) $item['id'];
            $itemOwnerId = isset($item['user_id']) ? (int) $item['user_id'] : 0;
            $canManage   = ($isAdmin || ($currentUserId > 0 && $currentUserId === $itemOwnerId));

            $itemCategory = trim(getItemValue($item, array('category', 'item_category'), ''));
            if ($itemCategory === '') {
                $itemCategory = trim(getItemValue($item, array('item_name', 'name', 'title'), ''));
            }

            $descriptionText = getItemValue($item, array('description', 'item_description', 'special_sign'));
            $matchedCategory = function_exists('detectMatchedCategory')
                ? detectMatchedCategory($itemCategory, $descriptionText !== 'Not provided' ? $descriptionText : '')
                : '';

            $rawPhoto         = getItemValue($item, array('item_photo', 'lost_photo', 'photo', 'image'), '');
            $uploadedPhotoUrl = function_exists('resolveItemPhotoPath') ? resolveItemPhotoPath($rawPhoto) : '';
            $isDefaultPhoto   = ($uploadedPhotoUrl === '');
            $displayPhotoUrl  = ($isDefaultPhoto && function_exists('getDefaultPhotoForCategory'))
                ? getDefaultPhotoForCategory($matchedCategory)
                : $uploadedPhotoUrl;
            $photoAlt         = $isDefaultPhoto
                ? (($matchedCategory !== '' ? $matchedCategory : 'Lost Item') . ' Default Photo')
                : 'Lost Item Photo';

            $normCategory   = function_exists('normalizeCategory') ? normalizeCategory($itemCategory) : strtolower($itemCategory);
            $normMatchedCat = function_exists('normalizeCategory') ? normalizeCategory($matchedCategory) : strtolower($matchedCategory);

            $phoneNumber  = getItemValue($item, array('phone_number', 'phone', 'contact_number'), '');
            $cleanPhone   = preg_replace('/[^0-9+]/', '', $phoneNumber);
            $reporterName = getLostReporterName($item);
            ?>

            <div
                class="item-card"
                data-category="<?php echo htmlspecialchars($normCategory, ENT_QUOTES); ?>"
                data-matched-category="<?php echo htmlspecialchars($normMatchedCat, ENT_QUOTES); ?>"
                data-category-raw="<?php echo htmlspecialchars(strtolower($itemCategory), ENT_QUOTES); ?>"
            >
                <?php if ($displayPhotoUrl !== ''): ?>
                    <img src="<?php echo htmlspecialchars($displayPhotoUrl, ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($photoAlt, ENT_QUOTES); ?>">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars(getItemValue($item, array('item_name', 'name', 'title'), 'Unnamed Item')); ?></h3>
                <p class="item-description"><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($descriptionText)); ?></p>
                <p><strong>Last Seen:</strong> <?php echo htmlspecialchars(getItemValue($item, array('last_seen', 'place_lost', 'location', 'lost_location'))); ?></p>
                <p><strong>Date Lost:</strong> <?php echo htmlspecialchars(getItemValue($item, array('date_lost', 'lost_date', 'created_at'))); ?></p>
                <p><strong>Reported By:</strong> <?php echo htmlspecialchars($reporterName); ?></p>

                <!-- Exact order: Contact -> Edit -> Claimed -> Delete -->
                <div class="card-actions">
                    <?php if ($cleanPhone !== ''): ?>
                        <a href="tel:<?php echo htmlspecialchars($cleanPhone, ENT_QUOTES); ?>" class="action-btn contact-btn">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i> Contact: <?php echo htmlspecialchars($phoneNumber); ?>
                        </a>
                    <?php else: ?>
                        <button type="button" class="action-btn contact-btn" disabled>Contact Unavailable</button>
                    <?php endif; ?>

                    <?php if ($canManage): ?>
                        <a href="/pages/edit_lost.php?id=<?php echo $itemId; ?>&return_to=lost_item.php" class="action-btn edit-btn">
                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Edit
                        </a>

                        <form action="/actions/handle_lost_action.php" method="POST"
                              onsubmit="return confirm('Mark this item as Claimed and migrate it to the Accepted page?');">
                            <input type="hidden" name="action" value="claim">
                            <input type="hidden" name="id" value="<?php echo $itemId; ?>">
                            <button type="submit" class="action-btn claimed-btn">
                                <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Claimed
                            </button>
                        </form>

                        <form action="/actions/handle_lost_action.php" method="POST"
                              onsubmit="return confirm('Permanently delete this lost item?');">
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
            <h3>No Lost Items Available</h3>
            <p>There are currently no lost items in this category.</p>
        </div>
    </div>
</div>

<script src="/asset/js/lost_item.js"></script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
