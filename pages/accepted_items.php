
<?php
session_start();

$is_page = true;

require_once '../includes/db.php';

// Helper function for safe output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// 1. Automatically delete records older than 15 days
$pdo->exec("
    DELETE FROM accepted_items
    WHERE archived_at <= NOW() - INTERVAL 15 DAY
");

// 2. Retrieve remaining accepted items
$stmt = $pdo->query("
    SELECT * FROM accepted_items
    ORDER BY archived_at DESC
");

$accepted_items = $stmt->fetchAll();

// 3. Calculate total records
$total_accepted = count($accepted_items);

// 4. Get unique locations for the filter
$locations = [];

foreach ($accepted_items as $item) {
    if (!empty($item['place_lost'])) {
        $locations[] = $item['place_lost'];
    }
}

$locations = array_unique($locations);
sort($locations);

include '../includes/header.php';
?>

<style>
/* ACCEPTED ITEMS DASHBOARD */

.container {
    max-width: 1450px;
    width: calc(100% - 48px);
    box-sizing: border-box;
}

.accepted-page {
    color: #263445;
}

.accepted-heading {
    margin-bottom: 25px;
}

.accepted-heading h2 {
    font-size: 25px;
    color: #17365d;
    margin: 0 0 8px;
}

.accepted-heading p {
    color: #718096;
    font-size: 14px;
    margin: 0;
}

/* SUMMARY */

.accepted-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    border: 1px solid #e4e9f0;
    border-radius: 8px;
    padding: 20px 24px;
    margin-bottom: 25px;
}

.summary-label {
    color: #718096;
    font-size: 13px;
    margin-bottom: 8px;
}

.summary-number {
    color: #17365d;
    font-size: 29px;
    font-weight: bold;
}

.summary-icon {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    background: #e8f1fc;
    color: #004080;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
}

/* FILTERS */

.accepted-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 18px;
}

.accepted-toolbar h3 {
    font-size: 17px;
    color: #263445;
    margin: 0;
}

.filter-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.filter-controls input,
.filter-controls select {
    padding: 10px 12px;
    border: 1px solid #dce2e9;
    border-radius: 5px;
    background: #ffffff;
    font-size: 13px;
    color: #344054;
    outline: none;
}

.filter-controls input:focus,
.filter-controls select:focus {
    border-color: #004080;
}

/* TABLE */

.accepted-table-wrapper {
    background: #ffffff;
    border: 1px solid #e4e9f0;
    border-radius: 8px;
    overflow-x: auto;
}

.accepted-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
    text-align: left;
}

.accepted-table thead {
    background: #f5f7fa;
}

.accepted-table th {
    padding: 15px 13px;
    color: #64748b;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-bottom: 1px solid #e4e9f0;
    white-space: nowrap;
}

.accepted-table td {
    padding: 13px;
    border-bottom: 1px solid #edf0f4;
    font-size: 13px;
    color: #475467;
    vertical-align: middle;
}

.accepted-table tbody tr:hover {
    background: #f9fbfd;
}

.accepted-table tbody tr:last-child td {
    border-bottom: none;
}

.item-thumbnail {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #e5eaf0;
}

.no-image {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f4f8;
    border-radius: 5px;
    color: #98a2b3;
    font-size: 20px;
}

.item-name {
    color: #17365d;
    font-weight: bold;
}

.status-badge {
    display: inline-block;
    background: #e8f5ed;
    color: #23834b;
    padding: 5px 9px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}

.view-button {
    background: #edf3fa;
    color: #004080;
    border: none;
    border-radius: 4px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

.view-button:hover {
    background: #dce9f7;
}

/* EXPANDABLE DETAILS */

.details-row {
    display: none;
}

.details-row td {
    background: #f8fafc;
    padding: 18px 25px;
}

.details-content {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    align-items: flex-start;
}

.detail-item {
    min-width: 180px;
    margin-bottom: 10px;
}

.detail-label {
    display: block;
    color: #8995a5;
    font-size: 11px;
    margin-bottom: 5px;
    text-transform: uppercase;
}

.detail-value {
    color: #344054;
    font-size: 13px;
    font-weight: 500;
}

.details-photo {
    max-width: 160px;
    max-height: 140px;
    object-fit: contain;
    border-radius: 5px;
    border: 1px solid #e4e9f0;
}

/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 55px 20px;
    color: #8995a5;
}

.empty-state .empty-icon {
    font-size: 38px;
    margin-bottom: 12px;
}

.empty-state h3 {
    color: #344054;
    font-size: 17px;
    margin-bottom: 7px;
}

.empty-state p {
    font-size: 13px;
}

/* EXPIRATION NOTICE */

.expiration-notice {
    margin-top: 18px;
    padding: 12px 15px;
    background: #fff8eb;
    border: 1px solid #f5e5c7;
    border-radius: 5px;
    color: #8a6428;
    font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 700px) {
    .container {
        width: calc(100% - 20px);
        padding: 16px;
    }

    .accepted-heading h2 {
        font-size: 21px;
    }

    .accepted-summary {
        padding: 16px;
    }

    .accepted-toolbar {
        align-items: stretch;
    }

    .filter-controls {
        width: 100%;
    }

    .filter-controls input,
    .filter-controls select {
        flex: 1 1 100%;
        min-width: 0;
    }
}
</style>

<div class="accepted-page">

    <!-- PAGE HEADING -->

    <div class="accepted-heading">
        <h2>Accepted / Recovered Items</h2>
        <p>
            Browse items that have been successfully resolved
            and recorded in the UniFind system.
        </p>
    </div>

    <!-- SUMMARY CARD -->

    <div class="accepted-summary">
        <div>
            <div class="summary-label">
                Total Recovered Items
            </div>

            <div class="summary-number">
                <?php echo $total_accepted; ?>
            </div>
        </div>

        <div class="summary-icon">
            ✓
        </div>
    </div>

    <!-- SEARCH AND FILTERS -->

    <div class="accepted-toolbar">

        <h3>Recovered Items Registry</h3>

        <div class="filter-controls">

            <input
                type="text"
                id="searchInput"
                placeholder="Search item or student..."
            >

            <select id="locationFilter">
                <option value="">All Locations</option>

                <?php foreach ($locations as $location): ?>
                    <option value="<?php echo e($location); ?>">
                        <?php echo e($location); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <input
                type="date"
                id="dateFrom"
                title="Accepted from"
            >

            <input
                type="date"
                id="dateTo"
                title="Accepted until"
            >

        </div>

    </div>

    <!-- ITEMS TABLE -->

    <div class="accepted-table-wrapper">

        <?php if ($total_accepted > 0): ?>

            <table class="accepted-table">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Item Name</th>
                        <th>Student Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Date Lost</th>
                        <th>Date Accepted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="acceptedTableBody">

                    <?php foreach ($accepted_items as $item): ?>

                        <?php
                        $id = (int)$item['id'];

                        $search_text = strtolower(
                            ($item['item_name'] ?? '') . ' ' .
                            ($item['student_name'] ?? '')
                        );

                        $photo_path = !empty($item['item_photo'])
                            ? '../' . $item['item_photo']
                            : '';
                        ?>

                        <tr
                            class="item-row"
                            data-search="<?php echo e($search_text); ?>"
                            data-location="<?php echo e($item['place_lost'] ?? ''); ?>"
                            data-date="<?php echo e(substr($item['archived_at'], 0, 10)); ?>"
                        >

                            <!-- IMAGE -->

                            <td>
                                <?php if (!empty($photo_path)): ?>

                                    <img
                                        src="<?php echo e($photo_path); ?>"
                                        alt="Item"
                                        class="item-thumbnail"
                                    >

                                <?php else: ?>

                                    <div class="no-image">📦</div>

                                <?php endif; ?>
                            </td>

                            <!-- ITEM NAME -->

                            <td>
                                <span class="item-name">
                                    <?php echo e($item['item_name']); ?>
                                </span>
                            </td>

                            <!-- STUDENT NAME -->

                            <td>
                                <?php echo e($item['student_name']); ?>
                            </td>

                            <!-- PHONE -->

                            <td>
                                <?php echo e($item['phone_number']); ?>
                            </td>

                            <!-- LOCATION -->

                            <td>
                                <?php echo e($item['place_lost']); ?>
                            </td>

                            <!-- DATE LOST -->

                            <td>
                                <?php echo e($item['date_lost']); ?>
                            </td>

                            <!-- DATE ACCEPTED -->

                            <td>
                                <?php echo e($item['archived_at']); ?>
                            </td>

                            <!-- STATUS -->

                            <td>
                                <span class="status-badge">
                                    Recovered
                                </span>
                            </td>

                            <!-- VIEW BUTTON -->

                            <td>
                                <button
                                    type="button"
                                    class="view-button"
                                    onclick="toggleAcceptedDetails(<?php echo $id; ?>, this)"
                                >
                                    View Details
                                </button>
                            </td>

                        </tr>

                        <!-- EXPANDABLE DETAILS -->

                        <tr
                            class="details-row"
                            id="details-<?php echo $id; ?>"
                        >
                            <td colspan="9">

                                <div class="details-content">

                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Special Sign
                                        </span>

                                        <span class="detail-value">
                                            <?php echo e($item['special_sign']); ?>
                                        </span>
                                    </div>

                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Date Lost
                                        </span>

                                        <span class="detail-value">
                                            <?php echo e($item['date_lost']); ?>
                                        </span>
                                    </div>

                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Place Lost
                                        </span>

                                        <span class="detail-value">
                                            <?php echo e($item['place_lost']); ?>
                                        </span>
                                    </div>

                                    <div class="detail-item">
                                        <span class="detail-label">
                                            Archived Date
                                        </span>

                                        <span class="detail-value">
                                            <?php echo e($item['archived_at']); ?>
                                        </span>
                                    </div>

                                    <?php if (!empty($photo_path)): ?>

                                        <div class="detail-item">
                                            <span class="detail-label">
                                                Item Photo
                                            </span>

                                            <img
                                                src="<?php echo e($photo_path); ?>"
                                                alt="Recovered item"
                                                class="details-photo"
                                            >
                                        </div>

                                    <?php endif; ?>

                                </div>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <div
                id="noSearchResults"
                class="empty-state"
                style="display:none;"
            >
                <div class="empty-icon">🔍</div>
                <h3>No matching items found</h3>
                <p>Try changing your search or filter criteria.</p>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h3>No recovered items yet</h3>
                <p>
                    Successfully recovered items will appear here.
                </p>
            </div>

        <?php endif; ?>

    </div>

    <!-- EXPIRATION NOTICE -->

    <div class="expiration-notice">
        <strong>Record retention:</strong>
        Accepted/recovered item records are automatically
        removed after 15 days from their archived date.
    </div>

</div>

<script>

// Expand or collapse item details

function toggleAcceptedDetails(id, button) {

    const details = document.getElementById('details-' + id);

    if (details.style.display === 'table-row') {

        details.style.display = 'none';
        button.textContent = 'View Details';

    } else {

        details.style.display = 'table-row';
        button.textContent = 'Hide Details';

    }
}


// Search and filter functionality

const searchInput = document.getElementById('searchInput');
const locationFilter = document.getElementById('locationFilter');
const dateFrom = document.getElementById('dateFrom');
const dateTo = document.getElementById('dateTo');

function filterAcceptedItems() {

    const search = searchInput.value.toLowerCase().trim();
    const location = locationFilter.value.toLowerCase();
    const from = dateFrom.value;
    const to = dateTo.value;

    const rows = document.querySelectorAll('.item-row');

    let visibleCount = 0;

    rows.forEach(row => {

        const details = row.nextElementSibling;

        const itemSearch = row.dataset.search;
        const itemLocation = row.dataset.location.toLowerCase();
        const itemDate = row.dataset.date;

        const matchesSearch = itemSearch.includes(search);

        const matchesLocation =
            location === '' || itemLocation === location;

        const matchesFrom =
            from === '' || itemDate >= from;

        const matchesTo =
            to === '' || itemDate <= to;

        const isVisible =
            matchesSearch &&
            matchesLocation &&
            matchesFrom &&
            matchesTo;

        row.style.display = isVisible ? '' : 'none';

        if (!isVisible) {
            details.style.display = 'none';
        }

        if (isVisible) {
            visibleCount++;
        }

    });

    const noResults = document.getElementById('noSearchResults');

    if (noResults) {
        noResults.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    const table = document.querySelector('.accepted-table');

    if (table) {
        table.style.display =
            visibleCount === 0 ? 'none' : 'table';
    }

}


// Attach filter events

searchInput.addEventListener('input', filterAcceptedItems);

locationFilter.addEventListener('change', filterAcceptedItems);

dateFrom.addEventListener('change', filterAcceptedItems);

dateTo.addEventListener('change', filterAcceptedItems);

</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
