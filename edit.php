<?php
require 'config.php';

$errors = [];
$id = get_id($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET);
$plant = false;

if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, plant_name, variety, growing_area, quantity FROM plants WHERE id = ?');
    $stmt->execute([$id]);
    $plant = $stmt->fetch();
}

if ($plant) {
    $data = [
        'plant_name'   => $plant['plant_name'],
        'variety'      => $plant['variety'],
        'growing_area' => $plant['growing_area'],
        'quantity'     => $plant['quantity'],
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $errors] = validate_plant($_POST);

        if (!$errors) {
            $stmt = $pdo->prepare(
                'UPDATE plants SET plant_name = ?, variety = ?, growing_area = ?, quantity = ? WHERE id = ?'
            );
            $stmt->execute([
                $data['plant_name'], $data['variety'], $data['growing_area'], (int)$data['quantity'], $id
            ]);
            header('Location: index.php');
            exit;
        }
    }
}

page_start('Edit Plant');
if (!$plant): ?>
    <p class="error">Invalid or missing plant ID, or the entry was not found.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h2>Edit Plant (ID <?= h($plant['id']) ?>)</h2>

    <?php if ($errors): ?>
        <div class="error"><ul>
            <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= h($plant['id']) ?>">

        <label for="plant_name">Plant Name</label>
        <input type="text" id="plant_name" name="plant_name" maxlength="150" required value="<?= h($data['plant_name']) ?>">

        <label for="variety">Variety</label>
        <input type="text" id="variety" name="variety" maxlength="100" required value="<?= h($data['variety']) ?>">

        <label for="growing_area">Growing Area</label>
        <input type="text" id="growing_area" name="growing_area" maxlength="50" required value="<?= h($data['growing_area']) ?>">

        <label for="quantity">Quantity (seedlings)</label>
        <input type="number" id="quantity" name="quantity" min="0" step="1" required value="<?= h($data['quantity']) ?>">

        <br><button type="submit">Update</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>
<?php page_end(); ?>
