<?php
require 'config.php';

$errors = [];
$data = ['plant_name' => '', 'variety' => '', 'growing_area' => '', 'quantity' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validate_plant($_POST);

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO plants (plant_name, variety, growing_area, quantity) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$data['plant_name'], $data['variety'], $data['growing_area'], (int)$data['quantity']]);
        header('Location: index.php');
        exit;
    }
}

page_start('Add Plant');
?>
<h2>Add New Plant</h2>

<?php if ($errors): ?>
    <div class="error"><ul>
        <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form method="post" action="create.php">
    <label for="plant_name">Plant Name</label>
    <input type="text" id="plant_name" name="plant_name" maxlength="150" required value="<?= h($data['plant_name']) ?>">

    <label for="variety">Variety</label>
    <input type="text" id="variety" name="variety" maxlength="100" required value="<?= h($data['variety']) ?>">

    <label for="growing_area">Growing Area</label>
    <input type="text" id="growing_area" name="growing_area" maxlength="50" required value="<?= h($data['growing_area']) ?>">

    <label for="quantity">Quantity (seedlings)</label>
    <input type="number" id="quantity" name="quantity" min="0" step="1" required value="<?= h($data['quantity']) ?>">

    <br><button type="submit">Save</button>
    <a href="index.php">Cancel</a>
</form>
<?php page_end(); ?>
