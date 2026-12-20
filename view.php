<?php
// Complaint details + status history (students see their own; admin sees all and can update)
require 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT c.*, cat.category_name, u.full_name, u.email FROM complaints c
                       JOIN categories cat ON c.category_id = cat.category_id
                       JOIN users u ON c.user_id = u.user_id WHERE c.complaint_id = ?');
$stmt->execute([$id]);
$c = $stmt->fetch();

// Students may only view their own complaints
if (!$c || ($_SESSION['role'] === 'student' && $c['user_id'] != $_SESSION['user_id'])) {
    page_header('Not found');
    echo '<div class="card"><div class="alert error">Complaint not found.</div></div>';
    page_footer();
    exit;
}

$msg = '';
$error = '';
$statuses = ['Pending', 'In Progress', 'Resolved'];

// Module 3: Admin - update status
if ($_SESSION['role'] === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = $_POST['status'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');
    if (!in_array($new, $statuses, true)) {
        $error = 'Invalid status selected.';
    } elseif ($new === $c['status']) {
        $error = 'The complaint already has this status.';
    } else {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE complaints SET status = ? WHERE complaint_id = ?')->execute([$new, $id]);
        $pdo->prepare('INSERT INTO status_history (complaint_id, old_status, new_status, remarks, changed_by) VALUES (?, ?, ?, ?, ?)')
            ->execute([$id, $c['status'], $new, $remarks, $_SESSION['user_id']]);
        $pdo->commit();
        $msg = "Status updated from {$c['status']} to $new.";
        $c['status'] = $new;
    }
}

$h = $pdo->prepare('SELECT h.*, u.full_name FROM status_history h JOIN users u ON h.changed_by = u.user_id
                    WHERE h.complaint_id = ? ORDER BY h.history_id');
$h->execute([$id]);
$history = $h->fetchAll();

page_header('Complaint #' . $id);
?>
<div class="grid">
    <div class="card">
        <h2>Complaint #<?= $id ?> <?= status_badge($c['status']) ?></h2>
        <?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <p><strong>Category:</strong> <?= e($c['category_name']) ?></p>
        <p><strong>Location:</strong> <?= e($c['location']) ?></p>
        <p><strong>Submitted by:</strong> <?= e($c['full_name']) ?> (<?= e($c['email']) ?>)</p>
        <p><strong>Date:</strong> <?= e(date('d M Y, h:i A', strtotime($c['created_at']))) ?></p>
        <p><strong>Description:</strong><br><?= nl2br(e($c['description'])) ?></p>

        <?php if ($_SESSION['role'] === 'admin'): ?>
        <h3>Update Status</h3>
        <form method="post">
            <select name="status">
                <?php foreach ($statuses as $s): ?>
                    <option <?= $s === $c['status'] ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="remarks" placeholder="Remarks (optional)">
            <button type="submit">Update</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Status History</h2>
        <?php if (!$history): ?>
            <p class="muted">No status changes yet.</p>
        <?php else: ?>
        <table>
            <tr><th>Date</th><th>From</th><th>To</th><th>By</th><th>Remarks</th></tr>
            <?php foreach ($history as $row): ?>
            <tr>
                <td><?= e(date('d M Y, h:i A', strtotime($row['changed_at']))) ?></td>
                <td><?= e($row['old_status']) ?></td>
                <td><?= e($row['new_status']) ?></td>
                <td><?= e($row['full_name']) ?></td>
                <td><?= e($row['remarks']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
        <p><a href="<?= $_SESSION['role'] === 'admin' ? 'admin.php' : 'student.php' ?>">&larr; Back</a></p>
    </div>
</div>
<?php page_footer(); ?>
