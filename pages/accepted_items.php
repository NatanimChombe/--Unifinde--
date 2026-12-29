 <?php
/**
 * Accepted / Recovered Items Registry Page (pages/accepted_items.php)
 *
 * Publicly viewable without login. Displays all claimed and migrated items
 * from the accepted_items table. Users can toggle visibility only for their own
 * Reported By name and Phone; other users' details remain hidden.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_page = true;

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/item_helpers.php';

$currentUserId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$isAdmin       = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') || isset($_SESSION['admin_id']);

$accepted_items = array();
$db_error       = false;

try {
    $stmt           = $pdo->query('SELECT * FROM accepted_items ORDER BY id DESC');
    $accepted_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    error_log('Accepted items query error: ' . $e->getMessage());
    $db_error = true;
}

$categories = function_exists('getItemCategories') ? getItemCategories() : array();

function getAcceptedItemValue($item, $columns, $default = 'Not provided')
{
    foreach ($columns as $column) {
        if (isset($item[$column]) && trim((string) $item[$column]) !== '') {
            return $item[$column];
        }
    }
    return $default;
}

include __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="/asset/css/lost_item.css">

<style>
    .status-banner { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 500; }
    .status-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .accepted-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #dcfce7; color: #166534;
        padding: 5px 10px; border-radius: 999px;
        font-size: 0.78rem; font-weight: 700; margin-bottom: 8px;
    }
    .source-badge {
        display: inline-block;
        background: #e0e7ff; color: #0B2545;
        padding: 4px 9px; border-radius: 6px;
        font-size: 0.75rem; font-weight: 700; margin-left: 6px;
        text-transform: uppercase;
    }
    .privacy-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .privacy-value {
        font-family: inherit;
        color: #1e293b;
    }
    .privacy-hidden-msg {
        color: #64748b;
        font-style: italic;
        font-size: 0.88rem;
    }
    .eye-toggle-btn {
        background: #0B2545;
        color: #ffffff;
        border: none;
        border-radius: 5px;
        padding: 4px 8px;
        cursor: pointer;
        font-size: 0.8rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .eye-toggle-btn:hover {
        background: #143a66;
    }

    @media (max-width: 768px) {
        .category-buttons { display: none !important; }
    }
</style>

<div class="lost-container">
    <h2 class="lost-title">Accepted / Recovered Items</h2>
    <p class="lost-subtitle">Claimed and verified items successfully recovered at Wachemo University.</p>

    <?php if ($db_error): ?>
        <div class="status-banner status-error">Unable to load accepted items right now. Please try again.</div>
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
        <?php foreach ($accepted_items as $item): ?>
            <?php
            $itemId       = (int) ($item['id'] ?? 0);
            $sourceType   = strtolower(trim((string) ($item['source_type'] ?? 'lost')));
            $itemCategory = trim(getAcceptedItemValue($item, array('category', 'item_name'), ''));
            $description  = getAcceptedItemValue($item, array('special_sign'), 'No description provided');

            $matchedCategory = function_exists('detectMatchedCategory')
                ? detectMatchedCategory($itemCategory, $description !== 'No description provided' ? $description : '')
                : '';

            $rawPhoto         = getAcceptedItemValue($item, array('item_photo'), '');
            $uploadedPhotoUrl = function_exists('resolveItemPhotoPath') ? resolveItemPhotoPath($rawPhoto) : '';
            $isDefaultPhoto   = ($uploadedPhotoUrl === '');
            $displayPhotoUrl  = ($isDefaultPhoto && function_exists('getDefaultPhotoForCategory'))
                ? getDefaultPhotoForCategory($matchedCategory)
                : $uploadedPhotoUrl;
            $photoAlt         = $isDefaultPhoto
                ? (($matchedCategory !== '' ? $matchedCategory : 'Accepted Item') . ' Default Photo')
                : 'Accepted Item Photo';

            $normCategory   = function_exists('normalizeCategory') ? normalizeCategory($itemCategory) : strtolower($itemCategory);
            $normMatchedCat = function_exists('normalizeCategory') ? normalizeCategory($matchedCategory) : strtolower($matchedCategory);

            $claimedByUserId = isset($item['claimed_by_user_id']) ? (int) $item['claimed_by_user_id'] : 0;
            $ownerUserId     = isset($item['user_id']) ? (int) $item['user_id'] : 0;
            $isOwnItem       = ($currentUserId > 0) && (
                ($claimedByUserId > 0 && $claimedByUserId === $currentUserId)
                || ($claimedByUserId === 0 && $ownerUserId > 0 && $ownerUserId === $currentUserId)
            );
            $canReveal       = ($isAdmin || $isOwnItem);

            $providerName = trim((string) ($item['student_name'] ?? ''));
            $phoneNumber  = trim((string) ($item['phone_number'] ?? ''));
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

                <div>
                    <span class="accepted-badge">
                        <i class="fa-solid fa-check-circle" aria-hidden="true"></i> Accepted / Recovered
                    </span>
                    <span class="source-badge"><?php echo htmlspecialchars($sourceType); ?></span>
                </div>

                <h3><?php echo htmlspecialchars(getAcceptedItemValue($item, array('item_name'), 'Unnamed Item')); ?></h3>
                <p class="item-description"><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($description)); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars(getAcceptedItemValue($item, array('place_lost'))); ?></p>
                <p><strong>Date Reported:</strong> <?php echo htmlspecialchars(getAcceptedItemValue($item, array('date_lost'))); ?></p>

                <div class="privacy-row">
                    <p style="margin:0;">
                        <strong>Reported By:</strong>
                        <?php if ($canReveal): ?>
                            <span
                                class="privacy-value"
                                id="reporter-<?php echo $itemId; ?>"
                                data-masked="*********"
                                data-real="<?php echo htmlspecialchars($providerName !== '' ? $providerName : 'Not provided', ENT_QUOTES, 'UTF-8'); ?>"
                                data-revealed="0"
                            >*********</span>
                        <?php else: ?>
                            <span class="privacy-hidden-msg">This Is Hidden For You</span>
                        <?php endif; ?>
                    </p>
                    <?php if ($canReveal): ?>
                        <button
                            type="button"
                            class="eye-toggle-btn"
                            aria-label="Toggle Reported By visibility"
                            aria-pressed="false"
                            onclick="togglePrivacyField('reporter-<?php echo $itemId; ?>', this)"
                        >
                            <i class="fa-solid fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <div class="privacy-row" style="margin-top:6px;">
                    <p style="margin:0;">
                        <strong>Phone:</strong>
                        <?php if ($canReveal): ?>
                            <span
                                class="privacy-value"
                                id="phone-<?php echo $itemId; ?>"
                                data-masked="*********"
                                data-real="<?php echo htmlspecialchars($phoneNumber !== '' ? $phoneNumber : 'Not provided', ENT_QUOTES, 'UTF-8'); ?>"
                                data-revealed="0"
                            >*********</span>
                        <?php else: ?>
                            <span class="privacy-hidden-msg">This Is Hidden For You</span>
                        <?php endif; ?>
                    </p>
                    <?php if ($canReveal): ?>
                        <button
                            type="button"
                            class="eye-toggle-btn"
                            aria-label="Toggle Phone visibility"
                            aria-pressed="false"
                            onclick="togglePrivacyField('phone-<?php echo $itemId; ?>', this)"
                        >
                            <i class="fa-solid fa-eye-slash" aria-hidden="true"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <p><strong>Accepted At:</strong> <?php echo htmlspecialchars(getAcceptedItemValue($item, array('accepted_at'))); ?></p>
            </div>
        <?php endforeach; ?>

        <div class="no-items hidden" id="no-items">
            <h3>No Accepted Items Available</h3>
            <p>There are currently no accepted items in this category.</p>
        </div>
    </div>
</div>

<script>
function togglePrivacyField(targetId, btn) {
    const el = document.getElementById(targetId);
    if (!el || !btn) return;
    const isRevealed = el.getAttribute('data-revealed') === '1';
    const icon = btn.querySelector('i');

    if (isRevealed) {
        el.textContent = el.getAttribute('data-masked') || '*********';
        el.setAttribute('data-revealed', '0');
        btn.setAttribute('aria-pressed', 'false');
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    } else {
        el.textContent = el.getAttribute('data-real') || 'Not provided';
        el.setAttribute('data-revealed', '1');
        btn.setAttribute('aria-pressed', 'true');
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
}
</script>
<script src="/asset/js/lost_item.js"></script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
