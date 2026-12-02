<?php
require 'config.php';

$plants = $pdo->query('SELECT id, plant_name, variety, growing_area, quantity FROM plants ORDER BY id')->fetchAll();

page_start('Seedling Inventory');
?>
<h2>Seedling Inventory Sean</h2>
<p><a href="create.php">Add New</a></p>

<?php if (count($plants) === 0): ?>
    <p>No nursery entries yet.</p>
<?php else: ?>
<table>
    <tr>
        <th>ID</th><th>Plant Name</th><th>Variety</th><th>Growing Area</th><th>Quantity</th><th>Actions</th>
    </tr>
    <?php foreach ($plants as $p): ?>
    <tr>
        <td><?= h($p['id']) ?></td>
        <td><?= h($p['plant_name']) ?></td>
        <td><?= h($p['variety']) ?></td>
        <td><?= h($p['growing_area']) ?></td>
        <td><?= h($p['quantity']) ?></td>
        <td>
            <a href="view.php?id=<?= h($p['id']) ?>">View</a> |
            <a href="edit.php?id=<?= h($p['id']) ?>">Edit</a> |
            <a href="delete.php?id=<?= h($p['id']) ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<?php page_end(); ?>
