<?php
session_start();

$_SESSION['login'] = $_POST['login'] ?? '';
$_SESSION['gender'] = $_POST['gender'] ?? '';
$_SESSION['city'] = $_POST['city'] ?? '';
$_SESSION['games'] = $_POST['games'] ?? [];
$_SESSION['about'] = $_POST['about'] ?? '';

if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $_FILES['photo']['name']);
    $photoPath = 'uploads/' . $_FILES['photo']['name'];
} else {
    $photoPath = null;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
</head>
<body style="font-family: sans-serif;">
<h2>Отримані дані:</h2>
<p>Логін: <?= htmlspecialchars($_POST['login']) ?></p>
<p>Стать: <?= htmlspecialchars($_POST['gender'] ?? '-') ?></p>
<p>Місто: <?= htmlspecialchars($_POST['city'] ?? '-') ?></p>
<p>Улюблені ігри: <?= isset($_POST['games']) ? implode(', ', $_POST['games']) : '-' ?></p>
<p>Про себе: <?= nl2br(htmlspecialchars($_POST['about'] ?? '-')) ?></p>
<?php if ($photoPath): ?>
    <p>Фотографія:</p>
    <img src="<?= $photoPath ?>" width="200">
<?php else: ?>
    <p>Фотографія не завантажена.</p>
<?php endif; ?>
<br><br>
<a href="index.php"><button>Повернутися на головну сторінку</button></a>
</body>
</html>
