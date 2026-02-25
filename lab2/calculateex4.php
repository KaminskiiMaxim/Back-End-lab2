<?php
require_once 'function/func.php';

$x = $_POST['x'];
$y = $_POST['y'];

$results = [
    'X^Y' => power($x, $y),
    'X!' => factorial($x),
    'my_tg(x)' => my_custom_tg($x),
    'sin(x)' => my_sin($x),
    'cos(x)' => my_cos($x),
    'tg(x)' => my_tg($x)
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результати</title>
    <style>
        table { border-collapse: collapse; }
        td, th { border: 1px solid black; padding: 5px 10px; }
    </style>
</head>
<body>
<table>
    <tr>
        <?php foreach (array_keys($results) as $label): ?>
            <th><?= $label ?></th>
        <?php endforeach; ?>
    </tr>
    <tr>
        <?php foreach ($results as $value): ?>
            <td><?= $value ?></td>
        <?php endforeach; ?>
    </tr>
</table>
</body>
</html>
