<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Робота з масивами</title>
</head>
<body>

<h2>1. Повторювані елементи масиву</h2>
<form method="post">
    <label>Масив (через кому): <input type="text" name="array1" value="<?= $_POST['array1'] ?? '' ?>"></label>
    <input type="submit" value="Знайти повторення"><br>
    <label>Результат: <input type="text" readonly value="<?php
        if (!empty($_POST['array1'])) {
            $arr = array_map('trim', explode(',', $_POST['array1']));
            $counts = array_count_values($arr);
            $duplicates = array_filter($counts, fn($v) => $v > 1);
            echo implode(', ', array_keys($duplicates));
        }
        ?>"></label>
</form>

<hr>

<h2>2. Генератор імен для тваринок</h2>
<form method="post">
    <label>Склади/символи (через кому): <input type="text" name="syllables" value="<?= $_POST['syllables'] ?? '' ?>"></label><br>
    <input type="submit" name="genname" value="Згенерувати ім’я"><br>
    <label>Ім’я тваринки: <input type="text" readonly value="<?php
        if (isset($_POST['genname']) && !empty($_POST['syllables'])) {
            $syll = array_map('trim', explode(',', $_POST['syllables']));
            $name = '';
            for ($i = 0; $i < rand(2, 4); $i++) {
                $name .= $syll[array_rand($syll)];
            }
            echo ucfirst($name);
        }
        ?>"></label>
</form>

<hr>

<h2>3. Операції з масивами</h2>
<?php
function createArray() {
    $length = rand(3, 7);
    $array = [];
    for ($i = 0; $i < $length; $i++) {
        $array[] = rand(10, 20);
    }
    return $array;
}

function processArrays($a, $b) {
    $merged = array_merge($a, $b);
    $unique = array_unique($merged);
    sort($unique);
    return $unique;
}

$arr1 = createArray();
$arr2 = createArray();
$result = processArrays($arr1, $arr2);
?>
<p>Масив 1: <?= implode(', ', $arr1) ?></p>
<p>Масив 2: <?= implode(', ', $arr2) ?></p>
<p>Результат: <?= implode(', ', $result) ?></p>

<hr>

<h2>4. Сортування асоціативного масиву</h2>
<form method="post">
    <label>Параметр сортування:
        <select name="sortby">
            <option value="name" <?= ($_POST['sortby'] ?? '') === 'name' ? 'selected' : '' ?>>Ім’я</option>
            <option value="age" <?= ($_POST['sortby'] ?? '') === 'age' ? 'selected' : '' ?>>Вік</option>
        </select>
    </label>
    <input type="submit" name="sortassoc" value="Сортувати">
</form>
<?php
$users = [
    'Олег' => 25,
    'Аня' => 30,
    'Богдан' => 20,
    'Ірина' => 22
];
if (isset($_POST['sortassoc'])) {
    if ($_POST['sortby'] === 'name') {
        ksort($users);
    } else {
        asort($users);
    }
    echo "<p>Результат:<br>";
    foreach ($users as $name => $age) {
        echo "$name — $age<br>";
    }
    echo "</p>";
}
?>

</body>
</html>
