<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/db.php';

// 1. Admin authentication
if (
    !isset($_SESSION['admin_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) 
{
    header("Location: ../pages/login.php?error=access_denied");
    exit();
}

// 2. Logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    header("Location: ../index.php");
    exit();
}

// 3. Safe output helper
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// 4. Initialize data
$db_error = false;

$lost_items = [];
$found_items = [];
$accepted_items = [];

// 5. Load lost items
try {
    $lost_stmt = $pdo->query("
        SELECT lost_items.*, users.fname, users.mname, users.email
        FROM lost_items
        LEFT JOIN users ON lost_items.user_id = users.id
        ORDER BY lost_items.id DESC
    ");

    $lost_items = $lost_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Lost items query error: " . $e->getMessage());
    $db_error = true;
}

// 6. Load found items
try {
    $found_stmt = $pdo->query("
        SELECT found_items.*, users.fname, users.mname, users.email
        FROM found_items
        LEFT JOIN users ON found_items.user_id = users.id
        ORDER BY found_items.id DESC
    ");

    $found_items = $found_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Found items query error: " . $e->getMessage());
    $db_error = true;
}

// 7. Load accepted items
try {
    $accepted_stmt = $pdo->query("
        SELECT *
        FROM accepted_items
        ORDER BY id DESC
    ");

    $accepted_items = $accepted_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Accepted items query error: " . $e->getMessage());
    $db_error = true;
}

// 8. Statistics
$total_lost = count($lost_items);
$total_found = count($found_items);
$total_accepted = count($accepted_items);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UniFind | Admin Dashboard</title>

    <style>
        :root { --navy: #123b63;--blue: #004080; --orange: #ff6600; --page: #f5f7fa; --white: #ffffff; --text: #243447;--muted: #718096;--border: #e5eaf0; --green: #16845b; --red: #c93636;
        }
* { box-sizing: border-box;  }
 body { margin: 0;font-family: Arial, Helvetica, sans-serif;background: var(--page);
            color: var(--text); font-size: 14px;}
 a { text-decoration: none; }
 .app-layout { display: flex; min-height: 100vh; }
 /* LEFT NAVIGATION */
        .sidebar { width: 238px;flex: 0 0 238px;background: var(--navy);
            color: #fff;
            padding: 26px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 0 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .brand-subtitle {
            margin-top: 6px;
            color: #c4d2e0;
            font-size: 11px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .nav-label {
            margin: 28px 12px 10px;
            color: #aebfd0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .side-nav a {
            display: block;
            padding: 12px 13px;
            margin: 4px 0;
            border-radius: 6px;
            color: #e8eff6;
            font-size: 13px;
            transition: background .2s ease;
        }

        .side-nav a:hover,
        .side-nav a.active {
            background: rgba(255,255,255,.13);
            color: #fff;
        }

        .side-nav a.active {
            border-left: 3px solid var(--orange);
            padding-left: 10px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 12px 0;
            color: #b9c9d8;
            font-size: 11px;
            line-height: 1.6;
        }

        /* MAIN APPLICATION AREA */
        .main-area {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            min-height: 72px;
            padding: 15px 32px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .topbar-title {
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-name {
            color: var(--muted);
            font-size: 13px;
        }

        .admin-name strong {
            color: var(--text);
        }

        .top-link {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 5px;
            color: var(--blue);
            border: 1px solid var(--border);
            font-size: 12px;
            font-weight: 700;
        }

        .top-link.logout {
            background: var(--orange);
            color: #fff;
            border-color: var(--orange);
        }

        .content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 32px 24px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0 0 7px;
            color: #172f49;
            font-size: 24px;
            letter-spacing: -.4px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f5ef;
            color: #176344;
        }

        .alert-error {
            background: #fff0f0;
            color: #a52c2c;
        }

        /* SUMMARY CARDS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .stat-box {
            position: relative;
            background: #fff;
            padding: 20px 22px;
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(20, 40, 60, .025);
        }

        .stat-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--blue);
            border-radius: 8px 0 0 8px;
        }

        .stat-box.found-stat::before {
            background: var(--orange);
        }

        .stat-box.accepted-stat::before {
            background: var(--green);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .stat-number {
            color: var(--blue);
            font-size: 29px;
            line-height: 1;
            font-weight: 700;
        }

        .found-stat .stat-number {
            color: var(--orange);
        }

        .accepted-stat .stat-number {
            color: var(--green);
        }

        /* DATA SECTIONS */
        .section {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            margin-bottom: 24px;
            box-shadow: 0 2px 5px rgba(20, 40, 60, .025);
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 22px;
            border-bottom: 1px solid var(--border);
        }

        .section-header h2 {
            margin: 0;
            color: #203b56;
            font-size: 16px;
            font-weight: 700;
        }

        .record-count {
            background: #edf3f8;
            color: var(--blue);
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .section-tools {
            padding: 14px 22px;
            border-bottom: 1px solid #edf0f4;
        }

        .search-box input {
            width: 100%;
            max-width: 320px;
            padding: 10px 13px;
            border: 1px solid #dce3eb;
            border-radius: 6px;
            outline: none;
            color: var(--text);
            font-size: 13px;
            background: #fff;
        }

        .search-box input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(0,64,128,.08);
        }

        /* PROFESSIONAL DATA TABLES */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            color: #344054;
            font-size: 13px;
        }

        thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            padding: 13px 15px;
            background: #f7f9fc;
            color: #596b7d;
            border-bottom: 1px solid #e3e9f0;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .45px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 15px;
            border-bottom: 1px solid #edf0f4;
            vertical-align: middle;
            line-height: 1.45;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        tbody td:first-child {
            color: #7b8794;
            font-size: 12px;
            font-weight: 600;
        }

        .item-name {
            color: #203b56;
            font-weight: 700;
            min-width: 120px;
        }

        .description-cell {
            max-width: 230px;
            min-width: 170px;
            color: #667587;
        }

        .item-image {
            display: block;
            width: 52px;
            height: 46px;
            object-fit: cover;
            border: 1px solid #e2e7ed;
            border-radius: 5px;
        }

        .image-placeholder {
            width: 52px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 5px;
            background: #f0f3f6;
            color: #8793a0;
            text-align: center;
            font-size: 9px;
        }

        .image-link {
            display: inline-block;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-active {
            background: #fff4df;
            color: #9a6500;
        }

        .badge-confirmed {
            background: #e5f5ed;
            color: #16734c;
        }

        .badge-accepted {
            background: #e8f0fa;
            color: #245b91;
        }

        .btn-delete {
            background: #fff;
            color: var(--red);
            border: 1px solid #f0caca;
            padding: 7px 11px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s ease;
        }

        .btn-delete:hover {
            background: var(--red);
            color: #fff;
            border-color: var(--red);
        }

        .empty-state,
        .no-results {
            padding: 30px 18px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        .empty-state strong {
            display: block;
            color: #344b62;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .no-results {
            display: none;
        }

       /* FOOTER */

.footer {
    background: #ffffff;
    border-top: 1px solid #e5eaf0;
    margin-top: 35px;
    padding: 25px 32px 18px;
}

.footer-content {
    max-width: 1600px;
    margin: 0 auto;
}

.footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-brand strong {
    color: #004080;
    font-size: 17px;
}

.footer-brand span {
    color: #718096;
    font-size: 12px;
}

.footer-content > p {
    color: #718096;
    font-size: 12px;
    margin: 9px 0 20px;
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 14px;
    border-top: 1px solid #edf0f4;
    color: #929eaa;
    font-size: 11px;
}

@media (max-width: 760px) {
    .footer {
        padding: 22px 16px 16px;
    }

    .footer-bottom {
        flex-direction: column;
        gap: 7px;
    }
}

        /* RESPONSIVE DESIGN */
        @media (max-width: 1000px) {
            .sidebar {
                width: 205px;
                flex-basis: 205px;
            }

            .content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 15px 20px;
            }
        }

        @media (max-width: 760px) {
            .app-layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px 16px;
            }

            .brand {
                padding: 0 4px 12px;
                border-bottom: 0;
            }

            .brand-name {
                font-size: 19px;
            }

            .brand-subtitle {
                display: none;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .side-nav {
                display: flex;
                gap: 6px;
                overflow-x: auto;
                padding-top: 10px;
            }

            .side-nav a {
                flex: 0 0 auto;
                margin: 0;
                padding: 9px 11px;
                font-size: 12px;
            }

            .side-nav a.active {
                border-left: 0;
                border-bottom: 2px solid var(--orange);
                padding-left: 11px;
            }

            .topbar {
                min-height: 60px;
                padding: 12px 16px;
            }

            .topbar-title {
                font-size: 14px;
            }

            .admin-name {
                display: none;
            }

            .topbar-right {
                gap: 7px;
            }

            .top-link {
                padding: 8px 10px;
                font-size: 11px;
            }

            .content {
                padding: 22px 14px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .stat-box {
                padding: 17px 19px;
            }

            .stat-number {
                font-size: 25px;
            }

            .section-header {
                padding: 16px;
            }

            .section-tools {
                padding: 12px 16px;
            }

            .search-box input {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="app-layout">

    <aside class="sidebar">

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

        <div class="sidebar-bottom">
            UniFind Administration System<br>
            Manage campus item reports.
        </div>

    </aside>

    <div class="main-area">

        <header class="topbar">

            <div class="topbar-title">
                Administration / Dashboard
            </div>

            <div class="topbar-right">

                <span class="admin-name">
                    Signed in as
                    <strong>
                        <?php echo e($_SESSION['admin_name'] ?? 'Administrator'); ?>
                    </strong>
                </span>

                <a href="../index.php" class="top-link">
                    Home
                </a>

                <a href="dashboard.php?logout=1" class="top-link logout">
                    Logout
                </a>

            </div>

        </header>

        <main class="content">

            <!-- PAGE TITLE -->

            <div class="page-heading" id="overview">

                <h1>Dashboard Overview</h1>

                <p>
                    Monitor and manage lost, found, and accepted item reports.
                </p>

            </div>


            <!-- NOTIFICATIONS -->

            <?php if ($db_error): ?>

                <div class="alert alert-error">
                    Some dashboard information could not be loaded.
                    Please check the server error log.
                </div>

            <?php endif; ?>


            <?php if (isset($_GET['deleted'])): ?>

                <div class="alert alert-success">
                    Item deleted successfully.
                </div>

            <?php endif; ?>


            <?php if (isset($_GET['error'])): ?>

                <div class="alert alert-error">
                    The requested operation could not be completed.
                </div>

            <?php endif; ?>


            <!-- STATISTICS -->

            <div class="stats">

                <div class="stat-box">

                    <div class="stat-label">
                        Total Lost Items
                    </div>

                    <div class="stat-number">
                        <?php echo $total_lost; ?>
                    </div>

                </div>


                <div class="stat-box found-stat">

                    <div class="stat-label">
                        Total Found Items
                    </div>

                    <div class="stat-number">
                        <?php echo $total_found; ?>
                    </div>

                </div>


                <div class="stat-box accepted-stat">

                    <div class="stat-label">
                        Accepted / Recovered Items
                    </div>

                    <div class="stat-number">
                        <?php echo $total_accepted; ?>
                    </div>

                </div>

            </div>


            <!-- LOST ITEMS -->

            <section class="section" id="lost-reports">

                <div class="section-header">

                    <h2>Lost Item Reports</h2>

                    <span class="record-count">
                        <?php echo $total_lost; ?> Reports
                    </span>

                </div>


                <?php if (!empty($lost_items)): ?>

                    <div class="section-tools search-box">

                        <input
                            type="search"
                            placeholder="Search lost items..."
                            data-table-search="lost-table"
                            aria-label="Search lost items"
                        >

                    </div>


                    <div class="table-wrapper">

                        <table id="lost-table">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>Posted By</th>
                                    <th>Date Lost</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($lost_items as $item): ?>

                                    <?php

                                    $poster = trim(
                                        ($item['fname'] ?? '') . ' ' .
                                        ($item['mname'] ?? '')
                                    );

                                    if ($poster === '') {
                                        $poster = $item['email'] ?? 'Unknown User';
                                    }

                                    $status = !empty($item['owner_claimed'])
                                        ? 'Owner Confirmed'
                                        : 'Active';

                                    ?>

                                    <tr>

                                        <td>
                                            <?php echo (int)$item['id']; ?>
                                        </td>


                                        <td>

                                            <?php if (!empty($item['item_photo'])): ?>

                                                <a
                                                    href="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="image-link"
                                                >

                                                    <img
                                                        src="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                        class="item-image"
                                                        alt="Lost item photo"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >

                                                    <div
                                                        class="image-placeholder"
                                                        style="display:none;"
                                                    >
                                                        Image unavailable
                                                    </div>

                                                </a>

                                            <?php else: ?>

                                                <div class="image-placeholder">
                                                    No image
                                                </div>

                                            <?php endif; ?>

                                        </td>


                                        <td class="item-name">
                                            <?php echo e($item['item_name'] ?? 'Unknown Item'); ?>
                                        </td>


                                        <td class="description-cell">
                                            <?php echo e($item['special_sign'] ?? 'No description'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($poster); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['date_lost'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['place_lost'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>

                                            <span class="badge <?php echo !empty($item['owner_claimed']) ? 'badge-confirmed' : 'badge-active'; ?>">

                                                <?php echo e($status); ?>

                                            </span>

                                        </td>


                                        <td>

                                            <form
                                                action="../actions/handle_admin.php"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this lost item?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="delete_item"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="item_type"
                                                    value="lost"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?php echo (int)$item['id']; ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-delete"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                        <div class="no-results" data-no-results="lost-table">
                            No matching lost items found.
                        </div>

                    </div>


                <?php else: ?>

                    <div class="empty-state">

                        <strong>No Lost Items Yet</strong>

                        There are currently no lost-item reports.

                    </div>

                <?php endif; ?>

            </section>



            <!-- FOUND ITEMS -->

            <section class="section" id="found-reports">

                <div class="section-header">

                    <h2>Found Item Reports</h2>

                    <span class="record-count">
                        <?php echo $total_found; ?> Reports
                    </span>

                </div>


                <?php if (!empty($found_items)): ?>

                    <div class="section-tools search-box">

                        <input
                            type="search"
                            placeholder="Search found items..."
                            data-table-search="found-table"
                            aria-label="Search found items"
                        >

                    </div>


                    <div class="table-wrapper">

                        <table id="found-table">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Item Name</th>
                                    <th>Description</th>
                                    <th>Finder Name</th>
                                    <th>Phone Number</th>
                                    <th>Date Found</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($found_items as $item): ?>

                                    <?php

                                    $status = !empty($item['finder_claimed'])
                                        ? 'Finder Confirmed'
                                        : 'Active';

                                    ?>

                                    <tr>

                                        <td>
                                            <?php echo (int)$item['id']; ?>
                                        </td>


                                        <td>

                                            <?php if (!empty($item['item_photo'])): ?>

                                                <a
                                                    href="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="image-link"
                                                >

                                                    <img
                                                        src="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                        class="item-image"
                                                        alt="Found item photo"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >

                                                    <div
                                                        class="image-placeholder"
                                                        style="display:none;"
                                                    >
                                                        Image unavailable
                                                    </div>

                                                </a>

                                            <?php else: ?>

                                                <div class="image-placeholder">
                                                    No image
                                                </div>

                                            <?php endif; ?>

                                        </td>


                                        <td class="item-name">
                                            <?php echo e($item['item_name'] ?? 'Unknown Item'); ?>
                                        </td>


                                        <td class="description-cell">
                                            <?php echo e($item['description'] ?? 'No description'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['finder_name'] ?? 'Unknown Finder'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['phone_number'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['date_found'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['place_found'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>

                                            <span class="badge <?php echo !empty($item['finder_claimed']) ? 'badge-confirmed' : 'badge-active'; ?>">

                                                <?php echo e($status); ?>

                                            </span>

                                        </td>


                                        <td>

                                            <form
                                                action="../actions/handle_admin.php"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this found item?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="delete_item"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="item_type"
                                                    value="found"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?php echo (int)$item['id']; ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-delete"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                        <div class="no-results" data-no-results="found-table">
                            No matching found items.
                        </div>

                    </div>


                <?php else: ?>

                    <div class="empty-state">

                        <strong>No Found Items Yet</strong>

                        There are currently no found-item reports.

                    </div>

                <?php endif; ?>

            </section>



            <!-- ACCEPTED ITEMS -->

            <section class="section" id="accepted-reports">

                <div class="section-header">

                    <h2>Accepted / Recovered Items</h2>

                    <span class="record-count">
                        <?php echo $total_accepted; ?> Records
                    </span>

                </div>


                <?php if (!empty($accepted_items)): ?>

                    <div class="section-tools search-box">

                        <input
                            type="search"
                            placeholder="Search accepted items..."
                            data-table-search="accepted-table"
                            aria-label="Search accepted items"
                        >

                    </div>


                    <div class="table-wrapper">

                        <table id="accepted-table">

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Item Name</th>
                                    <th>Owner Name</th>
                                    <th>Phone Number</th>
                                    <th>Date Lost</th>
                                    <th>Date Accepted</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php foreach ($accepted_items as $item): ?>

                                    <tr>

                                        <td>
                                            <?php echo (int)$item['id']; ?>
                                        </td>


                                        <td>

                                            <?php if (!empty($item['item_photo'])): ?>

                                                <a
                                                    href="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="image-link"
                                                >

                                                    <img
                                                        src="../<?php echo e(ltrim($item['item_photo'], '/\\')); ?>"
                                                        class="item-image"
                                                        alt="Accepted item photo"
                                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                    >

                                                    <div
                                                        class="image-placeholder"
                                                        style="display:none;"
                                                    >
                                                        Image unavailable
                                                    </div>

                                                </a>

                                            <?php else: ?>

                                                <div class="image-placeholder">
                                                    No image
                                                </div>

                                            <?php endif; ?>

                                        </td>


                                        <td class="item-name">
                                            <?php echo e($item['item_name'] ?? 'Unknown Item'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['student_name'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['phone_number'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['date_lost'] ?? 'Not provided'); ?>
                                        </td>


                                        <td>
                                            <?php echo e($item['archived_at'] ?? 'Not provided'); ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                        <div class="no-results" data-no-results="accepted-table">
                            No matching accepted items.
                        </div>

                    </div>


                <?php else: ?>

                    <div class="empty-state">

                        <strong>No Accepted Items Yet</strong>

                        There are currently no accepted-item records.

                    </div>

                <?php endif; ?>

            </section>

        </main>

       <footer class="footer">
    <div class="footer-content">
        <div class="footer-brand">
            <strong>UniFind</strong>
            <span>Campus Lost & Found System</span>
        </div>

        <p>
            Helping our campus community reconnect with lost belongings.
        </p>

        <div class="footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> UniFind. All rights reserved.</span>
            <span>Administration Dashboard</span>
        </div>
    </div>
</footer>

    </div>
</div>


<!-- SEARCH FUNCTIONALITY -->

<script>

document.querySelectorAll('[data-table-search]').forEach(function(input) {

    input.addEventListener('input', function() {

        const tableId = this.dataset.tableSearch;
        const table = document.getElementById(tableId);
        const searchValue = this.value.toLowerCase();

        if (!table) {
            return;
        }

        const rows = table.querySelectorAll('tbody tr');

        let visibleCount = 0;

        rows.forEach(function(row) {

            const rowText = row.textContent.toLowerCase();

            const matches = rowText.includes(searchValue);

            row.style.display = matches ? '' : 'none';

            if (matches) {
                visibleCount++;
            }

        });

        const noResults = document.querySelector(
            '[data-no-results="' + tableId + '"]'
        );

        if (noResults) {
            noResults.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

    });

});

</script>

</body>
</html>