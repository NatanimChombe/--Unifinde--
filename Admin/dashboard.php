 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';

// 1. Admin authentication
if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /pages/login.php?error=access_denied');
    exit();
}

// 2. Logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: /index.php');
    exit();
}

// 3. Safe output helper
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// 4. Load data
$db_error       = false;
$lost_items     = [];
$found_items    = [];
$accepted_items = [];

try {
    $lost_stmt  = $pdo->query("
        SELECT lost_items.*, users.fname, users.mname, users.email
        FROM lost_items
        LEFT JOIN users ON lost_items.user_id = users.id
        ORDER BY lost_items.id DESC
    ");
    $lost_items = $lost_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Lost items query error: ' . $e->getMessage());
    $db_error = true;
}

try {
    $found_stmt  = $pdo->query("
        SELECT found_items.*, users.fname, users.mname, users.email
        FROM found_items
        LEFT JOIN users ON found_items.user_id = users.id
        ORDER BY found_items.id DESC
    ");
    $found_items = $found_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Found items query error: ' . $e->getMessage());
    $db_error = true;
}

try {
    $accepted_stmt  = $pdo->query('SELECT * FROM accepted_items ORDER BY id DESC');
    $accepted_items = $accepted_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Accepted items query error: ' . $e->getMessage());
    $db_error = true;
}

$total_lost     = count($lost_items);
$total_found    = count($found_items);
$total_accepted = count($accepted_items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniFind | Admin Dashboard</title>
    <link rel="icon" type="image/png" sizes="16x16" href="/asset/favicon/favicon-16x16.png?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="/asset/favicon/favicon-32x32.png?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="/asset/favicon/apple-touch-icon.png?v=3">
    <style>
        :root { --navy: #123b63; --blue: #004080; --orange: #ff6600; --page: #f5f7fa; --white: #ffffff; --text: #243447; --muted: #718096; --border: #e5eaf0; --green: #16845b; --red: #c93636; }
        * { box-sizing: border-box; }
        html, body { max-width: 100%; overflow-x: hidden; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: var(--page); color: var(--text); font-size: 14px; }
        a { text-decoration: none; }
        .app-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 238px; flex: 0 0 238px; background: var(--navy); color: #fff; padding: 26px 16px; display: flex; flex-direction: column; z-index: 1100; }
        .brand { padding: 0 12px 28px; border-bottom: 1px solid rgba(255,255,255,.14); }
        .brand-name { font-size: 21px; font-weight: 700; }
        .brand-subtitle { margin-top: 6px; color: #c4d2e0; font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase; }
        .nav-label { margin: 28px 12px 10px; color: #aebfd0; font-size: 10px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
        .side-nav a { display: block; padding: 12px 13px; margin: 4px 0; border-radius: 6px; color: #e8eff6; font-size: 13px; }
        .side-nav a:hover, .side-nav a.active { background: rgba(255,255,255,.13); color: #fff; }
        .side-nav a.active { border-left: 3px solid var(--orange); padding-left: 10px; }
        .sidebar-bottom { margin-top: auto; padding: 20px 12px 0; color: #b9c9d8; font-size: 11px; line-height: 1.6; }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.48); z-index: 1050; }
        .sidebar-backdrop.is-open { display: block; }
        .main-area { flex: 1; min-width: 0; }
        .topbar { min-height: 72px; padding: 15px 32px; background: #fff; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .menu-toggle { display: none; background: var(--navy); color: #fff; border: none; border-radius: 6px; width: 38px; height: 38px; font-size: 18px; line-height: 1; cursor: pointer; align-items: center; justify-content: center; flex: 0 0 auto; }
        .menu-toggle:hover { background: var(--blue); }
        .topbar-title { color: var(--navy); font-size: 17px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
        .admin-name { color: var(--muted); font-size: 13px; }
        .top-link { display: inline-block; padding: 9px 13px; border-radius: 5px; color: var(--blue); border: 1px solid var(--border); font-size: 12px; font-weight: 700; }
        .top-link.logout { background: var(--orange); color: #fff; border-color: var(--orange); }
        .content { width: 100%; max-width: 1600px; margin: 0 auto; padding: 30px 32px 24px; }
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 { margin: 0 0 7px; color: #172f49; font-size: 24px; }
        .page-heading p { margin: 0; color: var(--muted); font-size: 13px; }
        .alert { padding: 13px 16px; border-radius: 6px; margin-bottom: 18px; font-size: 13px; }
        .alert-success { background: #e8f5ef; color: #176344; }
        .alert-error { background: #fff0f0; color: #a52c2c; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 26px; }
        .stat-box { position: relative; background: #fff; padding: 20px 22px; border: 1px solid var(--border); border-radius: 8px; }
        .stat-box::before { content: ""; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--blue); border-radius: 8px 0 0 8px; }
        .stat-box.found-stat::before { background: var(--orange); }
        .stat-box.accepted-stat::before { background: var(--green); }
        .stat-label { color: var(--muted); font-size: 12px; font-weight: 600; margin-bottom: 12px; }
        .stat-number { color: var(--blue); font-size: 29px; font-weight: 700; }
        .found-stat .stat-number { color: var(--orange); }
        .accepted-stat .stat-number { color: var(--green); }
        .section { background: #fff; border: 1px solid var(--border); border-radius: 9px; margin-bottom: 24px; overflow: hidden; }
        .section-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 19px 22px; border-bottom: 1px solid var(--border); }
        .section-header h2 { margin: 0; color: #203b56; font-size: 16px; }
        .record-count { background: #edf3f8; color: var(--blue); padding: 6px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .section-tools { padding: 14px 22px; border-bottom: 1px solid #edf0f4; }
        .search-box input { width: 100%; max-width: 320px; padding: 10px 13px; border: 1px solid #dce3eb; border-radius: 6px; font-size: 13px; }
        .table-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; min-width: 960px; border-collapse: collapse; font-size: 13px; }
        thead th { padding: 13px 15px; background: #f7f9fc; color: #596b7d; border-bottom: 1px solid #e3e9f0; text-align: left; text-transform: uppercase; font-size: 10px; }
        tbody td { padding: 13px 15px; border-bottom: 1px solid #edf0f4; vertical-align: middle; }
        .item-name { color: #203b56; font-weight: 700; }
        .description-cell { max-width: 230px; color: #667587; }
        .item-image { display: block; width: 52px; height: 46px; object-fit: cover; border-radius: 5px; }
        .image-placeholder { width: 52px; height: 46px; display: flex; align-items: center; justify-content: center; border-radius: 5px; background: #f0f3f6; color: #8793a0; font-size: 9px; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 20px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .badge-active { background: #fff4df; color: #9a6500; }
        .badge-confirmed { background: #e5f5ed; color: #16734c; }
        .badge-accepted { background: #e8f0fa; color: #245b91; }
        .btn-delete { background: #fff; color: var(--red); border: 1px solid #f0caca; padding: 7px 11px; border-radius: 5px; cursor: pointer; font-size: 11px; font-weight: 700; }
        .btn-delete:hover { background: var(--red); color: #fff; }
        .empty-state, .no-results { padding: 30px 18px; color: var(--muted); text-align: center; }
        .no-results { display: none; }
        @media (max-width: 768px) {
            .app-layout { display: block; }
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px;
                max-width: 82vw;
                transform: translateX(-100%);
                transition: transform 0.22s ease;
                box-shadow: 4px 0 18px rgba(0, 0, 0, 0.2);
            }
            .sidebar.is-open { transform: translateX(0); }
            .menu-toggle { display: inline-flex; }
            .topbar { padding: 12px 16px; flex-wrap: wrap; gap: 10px; }
            .topbar-title { font-size: 15px; }
            .topbar-right { width: 100%; justify-content: space-between; gap: 8px; }
            .admin-name { font-size: 12px; }
            .top-link { padding: 7px 10px; }
            .content { padding: 18px 14px 24px; }
            .page-heading h1 { font-size: 20px; }
            .stats { grid-template-columns: 1fr; gap: 12px; margin-bottom: 18px; }
            .stat-box { padding: 16px 18px; }
            .stat-number { font-size: 25px; }
            .section-header { padding: 14px 16px; flex-wrap: wrap; }
            .section-header h2 { font-size: 15px; }
            .section-tools { padding: 12px 16px; }
            .search-box input { max-width: 100%; }
            table { min-width: 720px; }
            thead th, tbody td { padding: 10px 11px; font-size: 12px; }
        }
    </style>
</head>
<body>
<div class="sidebar-backdrop" id="sidebar-backdrop" aria-hidden="true"></div>
<div class="app-layout">
    <aside class="sidebar" id="admin-sidebar">
        <div class="brand">
            <div class="brand-name">UniFind</div>
            <div class="brand-subtitle">Administration</div>
        </div>
        <div class="nav-label">Workspace</div>
        <nav class="side-nav">
            <a href="#overview" class="active">Dashboard Overview</a>
            <a href="#lost-reports">Lost Reports</a>
            <a href="#found-reports">Found Reports</a>
            <a href="#accepted-reports">Accepted Items</a>
        </nav>
        <div class="sidebar-bottom">UniFind Administration System</div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button
                    type="button"
                    class="menu-toggle"
                    id="sidebar-toggle"
                    aria-label="Toggle navigation menu"
                    aria-expanded="false"
                    aria-controls="admin-sidebar"
                >
                    &#9776;
                </button>
                <div class="topbar-title">Administration / Dashboard</div>
            </div>
            <div class="topbar-right">
                <span class="admin-name">Signed in as <strong><?php echo e($_SESSION['admin_name'] ?? 'Administrator'); ?></strong></span>
                <a href="/index.php" class="top-link">Home</a>
                <a href="/Admin/dashboard.php?logout=1" class="top-link logout">Logout</a>
            </div>
        </header>

        <main class="content">
            <div class="page-heading" id="overview">
                <h1>Dashboard Overview</h1>
                <p>Monitor and manage lost, found, and accepted item reports.</p>
            </div>

            <?php if ($db_error): ?><div class="alert alert-error">Some dashboard information could not be loaded.</div><?php endif; ?>
            <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Item deleted successfully.</div><?php endif; ?>
            <?php if (isset($_GET['error'])): ?><div class="alert alert-error">The requested operation could not be completed.</div><?php endif; ?>

            <div class="stats">
                <div class="stat-box"><div class="stat-label">Total Lost Items</div><div class="stat-number"><?php echo $total_lost; ?></div></div>
                <div class="stat-box found-stat"><div class="stat-label">Total Found Items</div><div class="stat-number"><?php echo $total_found; ?></div></div>
                <div class="stat-box accepted-stat"><div class="stat-label">Accepted / Recovered Items</div><div class="stat-number"><?php echo $total_accepted; ?></div></div>
            </div>

            <section class="section" id="lost-reports">
                <div class="section-header"><h2>Lost Item Reports</h2><span class="record-count"><?php echo $total_lost; ?> Reports</span></div>
                <?php if (!empty($lost_items)): ?>
                    <div class="section-tools search-box"><input type="search" placeholder="Search lost items..." data-table-search="lost-table"></div>
                    <div class="table-wrapper">
                        <table id="lost-table">
                            <thead><tr><th>ID</th><th>Image</th><th>Item Name</th><th>Description</th><th>Posted By</th><th>Date Lost</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                            <?php foreach ($lost_items as $item):
                                $poster = trim(($item['fname'] ?? '') . ' ' . ($item['mname'] ?? ''));
                                if ($poster === '') { $poster = $item['email'] ?? 'Unknown User'; }
                                $status = !empty($item['owner_claimed']) ? 'Owner Confirmed' : 'Active';
                            ?>
                                <tr>
                                    <td><?php echo (int)$item['id']; ?></td>
                                    <td>
                                        <?php if (!empty($item['item_photo'])): $photo = '/' . ltrim((string)$item['item_photo'], '/\\'); ?>
                                            <a href="<?php echo e($photo); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo e($photo); ?>" class="item-image" alt="Lost item photo"></a>
                                        <?php else: ?><div class="image-placeholder">No image</div><?php endif; ?>
                                    </td>
                                    <td class="item-name"><?php echo e($item['item_name'] ?? 'Unknown Item'); ?></td>
                                    <td class="description-cell"><?php echo e($item['special_sign'] ?? 'No description'); ?></td>
                                    <td><?php echo e($poster); ?></td>
                                    <td><?php echo e($item['date_lost'] ?? 'Not provided'); ?></td>
                                    <td><?php echo e($item['place_lost'] ?? 'Not provided'); ?></td>
                                    <td><span class="badge <?php echo !empty($item['owner_claimed']) ? 'badge-confirmed' : 'badge-active'; ?>"><?php echo e($status); ?></span></td>
                                    <td>
                                        <form action="/actions/handle_admin.php" method="POST" onsubmit="return confirm('Delete this lost item?');">
                                            <input type="hidden" name="action" value="delete_item">
                                            <input type="hidden" name="item_type" value="lost">
                                            <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="no-results" data-no-results="lost-table">No matching lost items found.</div>
                    </div>
                <?php else: ?><div class="empty-state"><strong>No Lost Items Yet</strong></div><?php endif; ?>
            </section>

            <section class="section" id="found-reports">
                <div class="section-header"><h2>Found Item Reports</h2><span class="record-count"><?php echo $total_found; ?> Reports</span></div>
                <?php if (!empty($found_items)): ?>
                    <div class="section-tools search-box"><input type="search" placeholder="Search found items..." data-table-search="found-table"></div>
                    <div class="table-wrapper">
                        <table id="found-table">
                            <thead><tr><th>ID</th><th>Image</th><th>Item Name</th><th>Description</th><th>Finder Name</th><th>Phone Number</th><th>Date Found</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                            <?php foreach ($found_items as $item):
                                $status = !empty($item['finder_claimed']) ? 'Finder Confirmed' : 'Active';
                            ?>
                                <tr>
                                    <td><?php echo (int)$item['id']; ?></td>
                                    <td>
                                        <?php if (!empty($item['item_photo'])): $photo = '/' . ltrim((string)$item['item_photo'], '/\\'); ?>
                                            <a href="<?php echo e($photo); ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo e($photo); ?>" class="item-image" alt="Found item photo"></a>
                                        <?php else: ?><div class="image-placeholder">No image</div><?php endif; ?>
                                    </td>
                                    <td class="item-name"><?php echo e($item['item_name'] ?? 'Unknown Item'); ?></td>
                                    <td class="description-cell"><?php echo e($item['description'] ?? $item['special_sign'] ?? 'No description'); ?></td>
                                    <td><?php echo e($item['finder_name'] ?? $item['fname'] ?? 'Unknown'); ?></td>
                                    <td><?php echo e($item['phone'] ?? $item['contact_phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo e($item['date_found'] ?? 'Not provided'); ?></td>
                                    <td><?php echo e($item['place_found'] ?? 'Not provided'); ?></td>
                                    <td><span class="badge <?php echo !empty($item['finder_claimed']) ? 'badge-confirmed' : 'badge-active'; ?>"><?php echo e($status); ?></span></td>
                                    <td>
                                        <form action="/actions/handle_admin.php" method="POST" onsubmit="return confirm('Delete this found item?');">
                                            <input type="hidden" name="action" value="delete_item">
                                            <input type="hidden" name="item_type" value="found">
                                            <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="no-results" data-no-results="found-table">No matching found items found.</div>
                    </div>
                <?php else: ?><div class="empty-state"><strong>No Found Items Yet</strong></div><?php endif; ?>
            </section>

            <section class="section" id="accepted-reports">
                <div class="section-header"><h2>Accepted Items</h2><span class="record-count"><?php echo $total_accepted; ?> Items</span></div>
                <?php if (!empty($accepted_items)): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead><tr><th>ID</th><th>Item Name</th><th>Details</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($accepted_items as $item): ?>
                                <tr>
                                    <td><?php echo (int)$item['id']; ?></td>
                                    <td class="item-name"><?php echo e($item['item_name'] ?? 'Accepted Item'); ?></td>
                                    <td class="description-cell"><?php echo e($item['special_sign'] ?? $item['description'] ?? $item['notes'] ?? 'Recovered'); ?></td>
                                    <td><span class="badge badge-accepted">Accepted</span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?><div class="empty-state"><strong>No Accepted Items Yet</strong></div><?php endif; ?>
            </section>
        </main>
    </div>
</div>
<script>
const sidebar = document.getElementById('admin-sidebar');
const backdrop = document.getElementById('sidebar-backdrop');
const toggleBtn = document.getElementById('sidebar-toggle');

function setSidebarOpen(open) {
    if (!sidebar || !backdrop || !toggleBtn) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
}

if (toggleBtn && sidebar && backdrop) {
    toggleBtn.addEventListener('click', () => {
        setSidebarOpen(!sidebar.classList.contains('is-open'));
    });
    backdrop.addEventListener('click', () => setSidebarOpen(false));
    sidebar.querySelectorAll('.side-nav a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) setSidebarOpen(false);
        });
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) setSidebarOpen(false);
    });
}

document.querySelectorAll('[data-table-search]').forEach(input => {
    const tableId = input.getAttribute('data-table-search');
    const table = document.getElementById(tableId);
    const emptyMsg = document.querySelector(`[data-no-results="${tableId}"]`);
    if (!table) return;
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        let visible = 0;
        table.querySelectorAll('tbody tr').forEach(row => {
            const match = row.textContent.toLowerCase().includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        if (emptyMsg) emptyMsg.style.display = visible === 0 ? 'block' : 'none';
    });
});
</script>
</body>
</html>
