<?php
// Module 3: Admin Management - view all complaints with search/filter (extra feature 2)
require 'config.php';
require_role('admin');

$categories = $pdo->query('SELECT * FROM categories ORDER BY category_name')->fetchAll();
$status = $_GET['status'] ?? '';
$category = (int)($_GET['category'] ?? 0);
$search = trim($_GET['q'] ?? '');

$sql = 'SELECT c.*, cat.category_name, u.full_name FROM complaints c
        JOIN categories cat ON c.category_id = cat.category_id
        JOIN users u ON c.user_id = u.user_id WHERE 1=1';
$params = [];
if (in_array($status, ['Pending', 'In Progress', 'Resolved'], true)) { $sql .= ' AND c.status = ?'; $params[] = $status; }
if ($category) { $sql .= ' AND c.category_id = ?'; $params[] = $category; }
if ($search !== '') {
    $sql .= ' AND (c.location LIKE ? OR c.description LIKE ? OR u.full_name LIKE ?)';
    array_push($params, "%$search%", "%$search%", "%$search%");
}
$sql .= ' ORDER BY c.complaint_id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$complaints = $stmt->fetchAll();

page_header('All Complaints');
?>
<div class="card">
    <h2>All Complaints</h2>
    <form method="get" class="filters">
        <input type="text" name="q" placeholder="Search location, description, student" value="<?= e($search) ?>">
        <select name="status">
            <option value="">All statuses</option>
            <?php foreach (['Pending', 'In Progress', 'Resolved'] as $s): ?>
                <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <select name="category">
            <option value="0">All categories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['category_id'] ?>" <?= $category == $cat['category_id'] ? 'selected' : '' ?>><?= e($cat['category_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
        <a href="admin.php" class="btn-link">Reset</a>
    </form>

    <?php if (!$complaints): ?>
        <p class="muted">No complaints found.</p>
    <?php else: ?>
    <table>
        <tr><th>#</th><th>Student</th><th>Category</th><th>Location</th><th>Status</th><th>Date</th><th></th></tr>
        <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?= $c['complaint_id'] ?></td>
            <td><?= e($c['full_name']) ?></td>
            <td><?= e($c['category_name']) ?></td>
            <td><?= e($c['location']) ?></td>
            <td><?= status_badge($c['status']) ?></td>
            <td><?= e(date('d M Y', strtotime($c['created_at']))) ?></td>
            <td><a href="view.php?id=<?= $c['complaint_id'] ?>">View / Update</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
<?php page_footer(); ?>
