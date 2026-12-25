<?php
/**
 * Accepted / Recovered Items Registry Page (pages/accepted_items.php)
 *
 * Displays claimed and archived items from accepted_items, using the uploaded
 * photo when available and falling back to ../includes/default/*.svg by category.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_page = true;

require_once '../includes/db.php';
require_once '../includes/item_helpers.php';

$stmt = $pdo->query("SELECT * FROM accepted_items ORDER BY COALESCE(accepted_at, archived_at) DESC, id DESC");
$accepted_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = getItemCategories();

function unifind_default_svg_for_category(string $categoryKey): string
{
    $map = [
        'ATM Card'       => 'atm-card.svg',
        'Bank Book'      => 'bank-book.svg',
        'Driver License' => 'driver-license.svg',
        'Meal Card'      => 'meal-card.svg',
        'National ID'    => 'national-id.svg',
        'PC'             => 'pc.svg',
        'Student ID'     => 'student-id.svg',
    ];

    $file = $map[$categoryKey] ?? 'default-item.svg';
    $diskPath = __DIR__ . '/../includes/default/' . $file;

    if (is_file($diskPath)) {
        return '../includes/default/' . $file;
    }

    return '../includes/default/default-item.svg';
}

function unifind_resolve_uploaded_photo(?string $rawPhoto): string
{
    $rawPhoto = trim((string) $rawPhoto);
    if ($rawPhoto === '') {
        return '';
    }

    $normalized = ltrim(str_replace('\\', '/', $rawPhoto), '/');
    if (strpos($normalized, 'asset/') !== 0 && strpos($normalized, 'includes/default/') !== 0) {
        $normalized = 'asset/upload/' . basename($normalized);
    }

    $diskPath = __DIR__ . '/../' . $normalized;
    if (is_file($diskPath)) {
        return '../' . $normalized;
    }

    return '';
}

include '../includes/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="../asset/css/lost_item.css">

<style>
    .accepted-container { max-width: 1240px; margin: 32px auto 48px; padding: 0 24px; color: #1e293b; }
    .accepted-title { text-align: center; font-size: 1.9rem; color: #0B2545; margin-bottom: 6px; }
    .accepted-subtitle { text-align: center; color: #64748b; margin-bottom: 22px; }
    .status-banner { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .source-badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; margin-bottom: 8px; background: #e2e8f0; color: #0B2545; }
    .item-card img.accepted-thumb { width: 100%; height: 190px; object-fit: cover; border-radius: 8px; background: #f1f5f9; }
    .item-card img.accepted-thumb.is-default-svg { object-fit: contain; padding: 10px; background: #f8fafc; }
</style>

<div class="accepted-container">
    <h2 class="accepted-title">Accepted / Recovered Items</h2>
    <p class="accepted-subtitle">Items that have been claimed and archived from the Lost and Found registries.</p>

    <?php if (isset($_GET['claimed']) && $_GET['claimed'] === '1'): ?>
        <div class="status-banner">Item marked as claimed and migrated to Accepted Items!</div>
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
        <?php foreach ($accepted_items as $item): ?>
            <?php
            $rawCategory = trim((string)($item['category'] ?? ''));
            $itemName    = trim((string)($item['item_name'] ?? 'Unnamed Item'));
            $description = trim((string)($item['special_sign'] ?? ''));

            $matchedCategory = detectMatchedCategory(
                $rawCategory !== '' ? $rawCategory : $itemName,
                $description
            );

            $uploadedUrl   = unifind_resolve_uploaded_photo($item['item_photo'] ?? '');
            $isDefaultSvg  = ($uploadedUrl === '');
            $imageSrc      = $isDefaultSvg ? unifind_default_svg_for_category($matchedCategory) : $uploadedUrl;
            $fallbackSrc   = unifind_default_svg_for_category($matchedCategory);
            $sourceType    = strtolower((string)($item['source_type'] ?? 'lost'));
            $archiveDate   = $item['accepted_at'] ?? $item['archived_at'] ?? 'Not provided';
            ?>

            <div
                class="item-card"
                data-category="<?php echo htmlspecialchars(normalizeCategory($rawCategory !== '' ? $rawCategory : $matchedCategory), ENT_QUOTES); ?>"
                data-matched-category="<?php echo htmlspecialchars(normalizeCategory($matchedCategory), ENT_QUOTES); ?>"
                data-category-raw="<?php echo htmlspecialchars(strtolower($rawCategory !== '' ? $rawCategory : $matchedCategory), ENT_QUOTES); ?>"
            >
                <img
                    src="<?php echo htmlspecialchars($imageSrc, ENT_QUOTES); ?>"
                    alt="<?php echo htmlspecialchars(($matchedCategory !== '' ? $matchedCategory : $itemName) . ' preview', ENT_QUOTES); ?>"
                    class="accepted-thumb <?php echo $isDefaultSvg ? 'is-default-svg' : ''; ?>"
                    onerror="this.onerror=null;this.classList.add('is-default-svg');this.src='<?php echo htmlspecialchars($fallbackSrc, ENT_QUOTES); ?>';"
                >
                <span class="source-badge"><?php echo htmlspecialchars($sourceType === 'found' ? 'From Found' : 'From Lost'); ?></span>
                <h3><?php echo htmlspecialchars($itemName); ?></h3>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($matchedCategory !== '' ? $matchedCategory : 'Other'); ?></p>
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($description !== '' ? $description : 'Not provided')); ?></p>
                <p><strong>Place:</strong> <?php echo htmlspecialchars($item['place_lost'] ?? 'Not provided'); ?></p>
                <p><strong>Contact Name:</strong> <?php echo htmlspecialchars($item['student_name'] ?? 'Not provided'); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($item['phone_number'] ?? 'Not provided'); ?></p>
                <p><strong>Accepted At:</strong> <?php echo htmlspecialchars($archiveDate); ?></p>
            </div>
        <?php endforeach; ?>

        <div class="no-items hidden" id="no-items">
            <h3>No Accepted Items</h3>
            <p>No recovered items match this category yet.</p>
        </div>
    </div>
</div>

<script src="../asset/js/lost_item.js"></script>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
