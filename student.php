<?php
// Module 2: Complaint Management - submit a complaint and track own complaints
require 'config.php';
require_role('student');

$errors = [];
$success = '';
$categories = $pdo->query('SELECT * FROM categories ORDER BY category_name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)($_POST['category_id'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $valid_ids = array_column($categories, 'category_id');
    if (!in_array($category_id, array_map('intval', $valid_ids), true)) $errors[] = 'Please select a category.';
    if ($location === '') $errors[] = 'Location is required.';
    if (strlen($description) < 10) $errors[] = 'Description must be at least 10 characters.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO complaints (user_id, category_id, location, description) VALUES (?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $category_id, $location, $description]);
        $success = 'Complaint #' . $pdo->lastInsertId() . ' submitted successfully.';
        $_POST = [];
    }
}

$stmt = $pdo->prepare('SELECT c.*, cat.category_name FROM complaints c
                       JOIN categories cat ON c.category_id = cat.category_id
                       WHERE c.user_id = ? ORDER BY c.complaint_id DESC');
$stmt->execute([$_SESSION['user_id']]);
$complaints = $stmt->fetchAll();

page_header('My Complaints');
?>
<div class="grid">
    <div class="card">
        <h2>Submit a Complaint</h2>
        <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
        <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
        <form method="post">
            <label>Category</label>
            <select name="category_id">
                <option value="">-- Select --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>" <?= (($_POST['category_id'] ?? '') == $cat['category_id']) ? 'selected' : '' ?>>
                        <?= e($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Location</label>
            <input type="text" name="location" placeholder="e.g. Block B, Room 204" value="<?= e($_POST['location'] ?? '') ?>">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Describe the problem"><?= e($_POST['description'] ?? '') ?></textarea>
            <button type="submit">Submit Complaint</button>
        </form>
    </div>

    <div class="card">
        <h2>My Complaints</h2>
        <?php if (!$complaints): ?>
            <p class="muted">You have not submitted any complaints yet.</p>
        <?php else: ?>
        <table>
            <tr><th>#</th><th>Category</th><th>Location</th><th>Status</th><th>Date</th></tr>
            <?php foreach ($complaints as $c): ?>
            <tr>
                <td><a href="view.php?id=<?= $c['complaint_id'] ?>"><?= $c['complaint_id'] ?></a></td>
                <td><?= e($c['category_name']) ?></td>
                <td><?= e($c['location']) ?></td>
                <td><?= status_badge($c['status']) ?></td>
                <td><?= e(date('d M Y', strtotime($c['created_at']))) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php page_footer(); ?>
