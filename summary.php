<?php
// Module 3: Admin Management - complaint summary report
require 'config.php';
require_role('admin');

$total = (int)$pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();

$byStatus = ['Pending' => 0, 'In Progress' => 0, 'Resolved' => 0];
foreach ($pdo->query('SELECT status, COUNT(*) AS n FROM complaints GROUP BY status') as $row) {
    $byStatus[$row['status']] = (int)$row['n'];
}

$byCategory = $pdo->query('SELECT cat.category_name,
        COUNT(c.complaint_id) AS total,
        SUM(CASE WHEN c.status = \'Pending\' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN c.status = \'In Progress\' THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN c.status = \'Resolved\' THEN 1 ELSE 0 END) AS resolved
    FROM categories cat LEFT JOIN complaints c ON c.category_id = cat.category_id
    GROUP BY cat.category_id, cat.category_name ORDER BY total DESC, cat.category_name')->fetchAll();

$rate = $total ? round($byStatus['Resolved'] / $total * 100) : 0;

page_header('Summary');
?>
<div class="stats">
    <div class="stat"><span><?= $total ?></span>Total</div>
    <div class="stat pending"><span><?= $byStatus['Pending'] ?></span>Pending</div>
    <div class="stat in-progress"><span><?= $byStatus['In Progress'] ?></span>In Progress</div>
    <div class="stat resolved"><span><?= $byStatus['Resolved'] ?></span>Resolved</div>
    <div class="stat"><span><?= $rate ?>%</span>Resolution rate</div>
</div>

<div class="card">
    <h2>Complaints by Category</h2>
    <table>
        <tr><th>Category</th><th>Total</th><th>Pending</th><th>In Progress</th><th>Resolved</th></tr>
        <?php foreach ($byCategory as $row): ?>
        <tr>
            <td><?= e($row['category_name']) ?></td>
            <td><strong><?= (int)$row['total'] ?></strong></td>
            <td><?= (int)$row['pending'] ?></td>
            <td><?= (int)$row['in_progress'] ?></td>
            <td><?= (int)$row['resolved'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p class="muted">Generated on <?= date('d M Y, h:i A') ?></p>
    <button onclick="window.print()" class="no-print">Print Summary</button>
</div>
<?php page_footer(); ?>
