<?php
require 'db.php';

// Если уже залогинены - отправляем в нужный раздел
if (isset($_SESSION['user'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: cab.php');
    }
    exit();
}

$error = '';

// Обработка формы входа
if ($_POST) {
    // ↓↓↓ ЕСЛИ ДРУГАЯ БД - МЕНЯТЬ НАЗВАНИЯ ТАБЛИЦЫ И ПОЛЕЙ ↓↓↓
    $stmt = $db->prepare("SELECT * FROM users WHERE login=? AND pass=?");
    $stmt->execute([$_POST['login'], md5($_POST['pass'])]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user'] = $user['id'];
        $_SESSION['name'] = $user['fio'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] == 'admin') {
            header('Location: admin.php');
        } else {
            header('Location: cab.php');
        }
        exit();
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Мой Не Сам - Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>МОЙ НЕ САМ</h1>
        <p>Клининговый портал</p>
    </div>
    <div class="content">
        
        <!-- СЛАЙДЕР (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)         -->
        <div class="slider-container">
            <div class="slider-track">
                <div class="slide"><img src="uploads/1.jpg" alt="Клининг"></div>
                <div class="slide"><img src="uploads/2.jpg" alt="Уборка"></div>
                <div class="slide"><img src="uploads/3.jpg" alt="Чистота"></div>
            </div>
            <button class="slider-btn prev" onclick="prevSlide()">❮</button>
            <button class="slider-btn next" onclick="nextSlide()">❯</button>
        </div>
        
        <div class="info-section">
            <div class="info-card">
                <div class="icon"></div>
                <h3>Профессиональный клининг</h3>
                <p>Современное оборудование и безопасные средства</p>
            </div>
            <div class="info-card">
                <div class="icon"></div>
                <h3>Точно в срок</h3>
                <p>Приезжаем в удобное для вас время</p>
            </div>
            <div class="info-card">
                <div class="icon"></div>
                <h3>Доступные цены</h3>
                <p>Прозрачное ценообразование</p>
            </div>
        </div>
        <div class="features">
            <span>Уборка квартир</span>
            <span>Уборка офисов</span>
            <span>Химчистка мебели</span>
            <span>Послестроительная</span>
            <span>Генеральная уборка</span>
        </div>
        
        <!-- ФОРМА ВХОДА (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)    -->
        <?php if ($error) echo "<div class='msg err'>$error</div>"; ?>
        
        <form method="POST">
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="pass" placeholder="Пароль" required>
            <button type="submit">ВОЙТИ</button>
            <a href="reg.php" class="btn" style="margin-top: 15px;">РЕГИСТРАЦИЯ</a>
        </form>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>