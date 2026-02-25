<?php
session_start();

// зчитування мови з кукі
$langs = ['ukr' => 'Українська', 'en' => 'Англійська', 'pl' => 'Польська'];
if (isset($_GET['lang']) && isset($langs[$_GET['lang']])) {
    setcookie('lang', $_GET['lang'], time() + (180 * 24 * 60 * 60));
    $_COOKIE['lang'] = $_GET['lang'];
}
$lang = $_COOKIE['lang'] ?? 'ukr';

function selected($value, $sessionValue) {
    return $value == $sessionValue ? 'selected' : '';
}

function checked($value, $sessionValue) {
    return $value == $sessionValue ? 'checked' : '';
}

function isChecked($game) {
    return (isset($_SESSION['games']) && in_array($game, $_SESSION['games'])) ? 'checked' : '';
}

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Форма</title>
</head>
<body style="font-family: sans-serif;">
<p>Вибрана мова: <?= $langs[$lang] ?? 'Українська' ?></p>
<a href="index.php?lang=ukr"><img src="ukr.png" width="30"></a>
<a href="index.php?lang=en"><img src="en.png" width="30"></a>
<a href="index.php?lang=pl"><img src="pl.png" width="30"></a>

<form action="result.php" method="post" enctype="multipart/form-data">
    <p>Логін: <input type="text" name="login" value="<?= $_SESSION['login'] ?? '' ?>"></p>
    <p>Пароль: <input type="password" name="password"></p>
    <p>Пароль ще раз: <input type="password" name="confirm"></p>
    <p>Стать:
        <label><input type="radio" name="gender" value="чоловік" <?= checked("чоловік", $_SESSION['gender'] ?? '') ?>> чоловік</label>
        <label><input type="radio" name="gender" value="жінка" <?= checked("жінка", $_SESSION['gender'] ?? '') ?>> жінка</label>
    </p>
    <p>Місто:
        <select name="city">
            <option <?= selected("Київ", $_SESSION['city'] ?? '') ?>>Київ</option>
            <option <?= selected("Житомир", $_SESSION['city'] ?? '') ?>>Житомир</option>
            <option <?= selected("Львів", $_SESSION['city'] ?? '') ?>>Львів</option>
            <option <?= selected("Харків", $_SESSION['city'] ?? '') ?>>Харків</option>
        </select>
    </p>
    <p>Улюблені ігри:<br>
        <label><input type="checkbox" name="games[]" value="Футбол" <?= isChecked("Футбол") ?>> Футбол</label><br>
        <label><input type="checkbox" name="games[]" value="Баскетбол" <?= isChecked("Баскетбол") ?>> Баскетбол</label><br>
        <label><input type="checkbox" name="games[]" value="Волейбол" <?= isChecked("Волейбол") ?>> Волейбол</label><br>
        <label><input type="checkbox" name="games[]" value="Шахи" <?= isChecked("Шахи") ?>> Шахи</label>
    </p>
    <p>Про себе:<br>
        <textarea name="about" cols="30" rows="5"><?= $_SESSION['about'] ?? '' ?></textarea>
    </p>
    <p>Фотографія: <input type="file" name="photo"></p>
    <p><button type="submit">Надіслати</button></p>
</form>
</body>
</html>
