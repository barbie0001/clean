<?php
require 'db.php';
$error = '';

if ($_POST) {
    // 1. Пароль минимум 6 символов
    if (strlen($_POST['pass']) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    }
    // 2. ФИО только кириллица
    elseif (!preg_match('/^[а-яА-Я\s]+$/u', $_POST['fio'])) {
        $error = 'ФИО должно содержать только кириллицу и пробелы';
    }
    // 3. Телефон в формате +7(XXX)-XXX-XX-XX
    elseif (!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $_POST['phone'])) {
        $error = 'Телефон в формате +7(XXX)-XXX-XX-XX';
    }
    // 4. Email валидация
    elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    }
    else {
        try {
            // ↓↓↓ ЕСЛИ ДРУГАЯ БД - МЕНЯТЬ НАЗВАНИЯ ТАБЛИЦЫ И ПОЛЕЙ ↓↓↓
            $stmt = $db->prepare("INSERT INTO users (fio,phone,email,login,pass) VALUES(?,?,?,?,?)");
            $stmt->execute([
                $_POST['fio'],
                $_POST['phone'],
                $_POST['email'],
                $_POST['login'],
                md5($_POST['pass'])
            ]);
            header('Location: index.php');
            exit();
        } catch (PDOException $e) {
            $error = 'Логин или email уже занят';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>РЕГИСТРАЦИЯ</h1>
    </div>
    <div class="content">
        <?php if ($error) echo "<div class='msg err'>$error</div>"; ?>
        
        <form method="POST">
            <input type="text" name="fio" placeholder="ФИО (кириллица)" required>
            <input type="tel" name="phone" placeholder="+7(999)-123-45-67" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="pass" placeholder="Пароль (мин 6)" required>
            <button type="submit">ЗАРЕГИСТРИРОВАТЬСЯ</button>
            <a href="index.php" class="btn" style="margin-top: 15px;">НАЗАД</a>
        </form>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>