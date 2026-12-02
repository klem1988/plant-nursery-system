<?php
require 'config.php';

$id = get_id($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET);
$plant = false;

if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, plant_name, growing_area FROM plants WHERE id = ?');
    $stmt->execute([$id]);
    $plant = $stmt->fetch();
}

// Delete only after a POST confirmation
if ($plant && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM plants WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

page_start('Delete Plant');
if (!$plant): ?>
    <p class="error">Invalid or missing plant ID, or the entry was not found.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h2>Delete Nursery Entry</h2>
    <p>Are you sure you want to delete this entry?</p>
    <p><strong>Plant Name:</strong> <?= h($plant['plant_name']) ?><br>
       <strong>Growing Area:</strong> <?= h($plant['growing_area']) ?></p>

    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= h($plant['id']) ?>">
        <button type="submit">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>
<?php page_end(); ?>
