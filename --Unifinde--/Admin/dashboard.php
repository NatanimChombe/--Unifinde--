 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../pages/login.php?error=access_denied");
    exit();
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit();
}

$db_error = '';
$lost_items = [];
$found_items = [];

try {
    $lost_stmt = $pdo->query("
        SELECT lost_items.*, users.fname, users.mname, users.email
        FROM lost_items
        LEFT JOIN users ON lost_items.user_id = users.id
        ORDER BY lost_items.id DESC
    ");
    $lost_items = $lost_stmt->fetchAll();
} catch (PDOException $e) {
    $db_error .= "Lost items query note: " . $e->getMessage() . "<br>";
}

try {
    $found_stmt = $pdo->query("
        SELECT found_items.*, users.fname, users.mname, users.email
        FROM found_items
        LEFT JOIN users ON found_items.user_id = users.id
        ORDER BY found_items.id DESC
    ");
    $found_items = $found_stmt->fetchAll();
} catch (PDOException $e) {
    $db_error .= "Found items query note: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Campus Property Recovery</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #333; }
        header { background: #004080; color: #fff; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        header h2 { margin: 0; font-size: 20px; }
        .nav-btns a { color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 4px; font-size: 13px; font-weight: bold; margin-left: 8px; }
        .home-btn { background: #ff6600; }
        .logout-btn { background: #d9534f; }
        .container { max-width: 1150px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); box-sizing: border-box; }
        .stats { display: flex; gap: 20px; margin-bottom: 25px; flex-wrap: wrap; }
        .stat-box { flex: 1; min-width: 200px; background: #eef2f5; padding: 15px 20px; border-radius: 6px; border-left: 4px solid #004080; }
        .stat-box.found-stat { border-left-color: #ff6600; }
        .alert-success { background: #e8f5e9; color: #155724; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; }
        .alert-error { background: #fdf7f7; color: #a94442; border: 1px solid #ebccd1; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; }
        h3 { margin-top: 30px; color: #004080; border-bottom: 2px solid #eef2f5; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 10px 12px; text-align: left; font-size: 13px; vertical-align: middle; }
        th { background: #004080; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-active { background: #fff3cd; color: #856404; }
        .badge-claimed { background: #d4edda; color: #155724; }
        .actions-cell form { display: inline-block; margin-right: 5px; margin-bottom: 4px; }
        .btn-claim { background: #28a745; color: #fff; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold; }
        .btn-claim:hover { background: #218838; }
        .btn-delete { background: #d9534f; color: #fff; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold; }
        .btn-delete:hover { background: #c9302c; }
    </style>
</head>
<body>

<header>
    <h2>Admin Dashboard — Lost &amp; Found Management</h2>
    <div class="nav-btns">
        <span style="font-size: 14px;">Admin: <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator'); ?></strong></span>
        <a href="../index.php" class="home-btn">Home</a>
        <a href="dashboard.php?logout=1" class="logout-btn">Logout</a>
    </div>
</header>

<div class="container">
    <?php if ($db_error !== ''): ?>
        <div class="alert-error"><?php echo $db_error; ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['claimed'])): ?>
        <div class="alert-success">Item marked as Found / Claimed.</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert-success">Item permanently deleted from the database.</div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-box">
            <div>Total Lost Items</div>
            <strong style="font-size: 24px; color: #004080;"><?php echo count($lost_items); ?></strong>
        </div>
        <div class="stat-box found-stat">
            <div>Total Found Items</div>
            <strong style="font-size: 24px; color: #ff6600;"><?php echo count($found_items); ?></strong>
        </div>
    </div>

    <!-- LOST ITEMS SECTION -->
    <h3>All Posted Lost Items</h3>
    <?php if (count($lost_items) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item / Credential</th>
                    <th>Description</th>
                    <th>Posted By</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lost_items as $item): ?>
                    <?php
                        $poster = trim(($item['fname'] ?? '') . ' ' . ($item['mname'] ?? ''));
                        if ($poster === '') {
                            $poster = $item['email'] ?? 'Unknown User';
                        }
                        $status = $item['status'] ?? 'active';
                    ?>
                    <tr>
                        <td><?php echo (int) $item['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($item['item_name'] ?? $item['title'] ?? 'Item'); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['description'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($poster); ?></td>
                        <td>
                            <span class="badge <?php echo ($status === 'claimed' || $status === 'completed') ? 'badge-claimed' : 'badge-active'; ?>">
                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <form action="../actions/handle_admin.php" method="POST" onsubmit="return confirm('Mark this lost item as Found / Claimed?');">
                                <input type="hidden" name="action" value="claim_item">
                                <input type="hidden" name="item_type" value="lost">
                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                <button type="submit" class="btn-claim">Found / Claimed</button>
                            </form>
                            <form action="../actions/handle_admin.php" method="POST" onsubmit="return confirm('Permanently delete this lost item?');">
                                <input type="hidden" name="action" value="delete_item">
                                <input type="hidden" name="item_type" value="lost">
                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: #666; font-style: italic;">No lost items posted yet.</p>
    <?php endif; ?>

    <!-- FOUND ITEMS SECTION -->
    <h3>All Posted Found Items</h3>
    <?php if (count($found_items) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item / Credential</th>
                    <th>Description</th>
                    <th>Finder Contact</th>
                    <th>Posted By</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($found_items as $item): ?>
                    <?php
                        $poster = trim(($item['fname'] ?? '') . ' ' . ($item['mname'] ?? ''));
                        if ($poster === '') {
                            $poster = $item['email'] ?? 'Unknown User';
                        }
                        $status = $item['status'] ?? 'active';
                    ?>
                    <tr>
                        <td><?php echo (int) $item['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($item['item_name'] ?? $item['title'] ?? 'Item'); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['description'] ?? ''); ?></td>
                        <td>
                            <?php echo htmlspecialchars($item['finder_name'] ?? ''); ?>
                            <?php if (!empty($item['phone_number'])): ?>
                                <br><small><?php echo htmlspecialchars($item['phone_number']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($poster); ?></td>
                        <td>
                            <span class="badge <?php echo ($status === 'claimed' || $status === 'completed') ? 'badge-claimed' : 'badge-active'; ?>">
                                <?php echo htmlspecialchars(ucfirst($status)); ?>
                            </span>
                        </td>
                        <td class="actions-cell">
                            <form action="../actions/handle_admin.php" method="POST" onsubmit="return confirm('Mark this found item as Found / Claimed?');">
                                <input type="hidden" name="action" value="claim_item">
                                <input type="hidden" name="item_type" value="found">
                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                <button type="submit" class="btn-claim">Found / Claimed</button>
                            </form>
                            <form action="../actions/handle_admin.php" method="POST" onsubmit="return confirm('Permanently delete this found item?');">
                                <input type="hidden" name="action" value="delete_item">
                                <input type="hidden" name="item_type" value="found">
                                <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: #666; font-style: italic;">No found items posted yet.</p>
    <?php endif; ?>
</div>

</body>
</html>