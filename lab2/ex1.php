<!DOCTYPE html>
<h2>1. Заміна символів</h2>
<form method="post">
    <label>Текст: <input type="text" name="text1" value="<?= $_POST['text1'] ?? '' ?>"></label><br>
    <label>Знайти: <input type="text" name="find" value="<?= $_POST['find'] ?? '' ?>"></label><br>
    <label>Замінити: <input type="text" name="replace" value="<?= $_POST['replace'] ?? '' ?>"></label><br>
    <input type="submit" value="Замінити"><br>
    <label>Результат: <input type="text" readonly value="<?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo str_replace($_POST['find'], $_POST['replace'], $_POST['text1']);
        }
        ?>"></label>
</form>

<hr>

<h2>2. Сортування назв міст</h2>
<form method="post">
    <label>Міста (через пробіл): <input type="text" name="cities" value="<?= $_POST['cities'] ?? '' ?>"></label><br>
    <input type="submit" value="Сортувати"><br>
    <label>Результат: <input type="text" readonly value="<?php
        if (!empty($_POST['cities'])) {
            $arr = explode(' ', $_POST['cities']);
            sort($arr);
            echo implode(' ', $arr);
        }
        ?>"></label>
</form>

<hr>

<h2>3. Виділення імені файлу без розширення</h2>
<form method="post">
    <label>Шлях до файлу: <input type="text" name="filepath" value="<?= $_POST['filepath'] ?? '' ?>"></label><br>
    <input type="submit" value="Обробити"><br>
    <label>Ім’я файлу: <input type="text" readonly value="<?php
        if (!empty($_POST['filepath'])) {
            $basename = basename($_POST['filepath']);
            echo pathinfo($basename, PATHINFO_FILENAME);
        }
        ?>"></label>
</form>

<hr>

<h2>4. Кількість днів між двома датами</h2>
<form method="post">
    <label>Дата 1 (дд-мм-рррр): <input type="text" name="date1" value="<?= $_POST['date1'] ?? '' ?>"></label><br>
    <label>Дата 2 (дд-мм-рррр): <input type="text" name="date2" value="<?= $_POST['date2'] ?? '' ?>"></label><br>
    <input type="submit" value="Порахувати"><br>
    <label>Різниця: <input type="text" readonly value="<?php
        if (!empty($_POST['date1']) && !empty($_POST['date2'])) {
            $d1 = DateTime::createFromFormat('d-m-Y', $_POST['date1']);
            $d2 = DateTime::createFromFormat('d-m-Y', $_POST['date2']);
            echo $d1 && $d2 ? $d1->diff($d2)->days . ' днів' : 'Невірний формат';
        }
        ?>"></label>
</form>

<hr>

<h2>5. Генератор паролів та перевірка міцності</h2>
<form method="post">
    <label>Довжина пароля: <input type="number" name="length" min="1" value="<?= $_POST['length'] ?? 8 ?>"></label><br>
    <input type="submit" name="generate" value="Згенерувати пароль"><br>
    <label>Пароль: <input type="text" name="generated" value="<?php
        function generatePassword($length) {
            $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $chars[rand(0, strlen($chars) - 1)];
            }
            return $password;
        }
        if (isset($_POST['generate']) && !empty($_POST['length'])) {
            echo generatePassword((int)$_POST['length']);
        }
        ?>"></label><br><br>

    <label>Перевірити пароль: <input type="text" name="checkpw" value="<?= $_POST['checkpw'] ?? '' ?>"></label>
    <input type="submit" name="check" value="Перевірити"><br>
    <label>Результат: <input type="text" readonly value="<?php
        function isStrong($pw) {
            return strlen($pw) >= 8 &&
                preg_match('/[A-Z]/', $pw) &&
                preg_match('/[a-z]/', $pw) &&
                preg_match('/\d/', $pw) &&
                preg_match('/[^a-zA-Z\d]/', $pw);
        }
        if (isset($_POST['check'])) {
            echo isStrong($_POST['checkpw']) ? 'Сильний пароль' : 'Слабкий пароль';
        }
        ?>"></label>
</form>

</body>
</html>
