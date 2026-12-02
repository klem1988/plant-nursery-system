<?php
// Database connection (shared PDO template)
$host     = 'localhost';
$dbName   = 'plant_nursery_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Check config.php and make sure database.sql was imported.');
}

// Escape saved or submitted text before displaying it
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Read and check an ID from the URL (GET) or form (POST). Returns int or null.
function get_id($source)
{
    if (!isset($source['id'])) {
        return null;
    }
    $id = filter_var($source['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// Validate the plant form fields. Returns [cleanData, errors].
function validate_plant($input)
{
    $data = [
        'plant_name'   => trim($input['plant_name'] ?? ''),
        'variety'      => trim($input['variety'] ?? ''),
        'growing_area' => trim($input['growing_area'] ?? ''),
        'quantity'     => trim($input['quantity'] ?? ''),
    ];
    $errors = [];

    if ($data['plant_name'] === '') {
        $errors[] = 'Plant name is required.';
    } elseif (mb_strlen($data['plant_name']) > 150) {
        $errors[] = 'Plant name must be 150 characters or fewer.';
    }

    if ($data['variety'] === '') {
        $errors[] = 'Variety is required.';
    } elseif (mb_strlen($data['variety']) > 100) {
        $errors[] = 'Variety must be 100 characters or fewer.';
    }

    if ($data['growing_area'] === '') {
        $errors[] = 'Growing area is required.';
    } elseif (mb_strlen($data['growing_area']) > 50) {
        $errors[] = 'Growing area must be 50 characters or fewer.';
    }

    // Whole number >= 0 only (digits only, so -1 and 1.5 are rejected; 0 is valid)
    if ($data['quantity'] === '') {
        $errors[] = 'Quantity is required.';
    } elseif (!preg_match('/^[0-9]+$/', $data['quantity']) || (int)$data['quantity'] > 2147483647) {
        $errors[] = 'Quantity must be a whole number of 0 or more.';
    }

    return [$data, $errors];
}

// Shared page header with minimal styling
function page_start($title)
{
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . h($title) . ' - Plant Nursery</title>'
       . '<style>'
       . 'body{font-family:Arial,sans-serif;max-width:800px;margin:2rem auto;padding:0 1rem;color:#222}'
       . 'table{border-collapse:collapse;width:100%}th,td{border:1px solid #ccc;padding:.5rem;text-align:left}'
       . 'th{background:#e8f3e8}label{display:block;margin-top:.8rem;font-weight:bold}'
       . 'input[type=text],input[type=number]{width:100%;max-width:400px;padding:.4rem}'
       . '.error{background:#fde8e8;border:1px solid #d33;padding:.5rem 1rem;margin:1rem 0}'
       . 'button{margin-top:1rem;padding:.4rem 1rem}'
       . '</style></head><body><h1>Plant Nursery Information System</h1>';
}

function page_end()
{
    echo '</body></html>';
}
