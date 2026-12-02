<?php
require 'config.php';

$id = get_id($_GET);
$plant = false;
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, plant_name, variety, growing_area, quantity FROM plants WHERE id = ?');
    $stmt->execute([$id]);
    $plant = $stmt->fetch();
}

page_start('View Plant');
if (!$plant): ?>
    <p class="error">Invalid or missing plant ID, or the entry was not found.</p>
<?php else: ?>
    <h2>Plant Details</h2>
    <table>
        <tr><th>ID</th><td><?= h($plant['id']) ?></td></tr>
        <tr><th>Plant Name</th><td><?= h($plant['plant_name']) ?></td></tr>
        <tr><th>Variety</th><td><?= h($plant['variety']) ?></td></tr>
        <tr><th>Growing Area</th><td><?= h($plant['growing_area']) ?></td></tr>
        <tr><th>Quantity (seedlings)</th><td><?= h($plant['quantity']) ?></td></tr>
    </table>
    <p>
        <a href="edit.php?id=<?= h($plant['id']) ?>">Edit</a> |
        <a href="delete.php?id=<?= h($plant['id']) ?>">Delete</a>
    </p>
<?php endif; ?>
<p><a href="index.php">Back</a></p>
<?php page_end(); ?>
