<?php
require 'db.php';

// Проверка авторизации
if (!isset($_SESSION['user']) || $_SESSION['role'] == 'admin') {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user'];
$success = '';
$error = '';
// СОЗДАНИЕ ЗАЯВКИ (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
if ($_POST && isset($_POST['create'])) {
    // Проверка телефона
    if (!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $_POST['phone'])) {
        $error = 'Телефон в формате +7(XXX)-XXX-XX-XX';
    } else {
        $service = $_POST['service'];
        // Иная услуга
        $other = ($service == 'other') ? $_POST['other'] : null;
        
        // ↓↓↓ ЕСЛИ ДРУГАЯ БД - МЕНЯТЬ НАЗВАНИЯ ↓↓↓
        $stmt = $db->prepare("INSERT INTO orders (user_id,address,phone,service,other,date,time,pay) VALUES(?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $user_id,
            $_POST['address'],
            $_POST['phone'],
            $service,
            $other,
            $_POST['date'],
            $_POST['time'],
            $_POST['pay']
        ]);
        $success = 'Заявка создана';
    }
}
// =====================================================
// ИСТОРИЯ ЗАЯВОК (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// ↓↓↓ ЕСЛИ ДРУГИЕ ЗНАЧЕНИЯ СТАТУСОВ - МЕНЯТЬ ↓↓↓
$statuses = ['new'=>'Новая', 'work'=>'В работе', 'done'=>'Выполнена', 'cancel'=>'Отменена'];
$services = ['general'=>'Общий клининг', 'deep'=>'Генеральная уборка', 'post'=>'Послестроительная', 'carpet'=>'Химчистка', 'other'=>'Иная услуга'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>ЛИЧНЫЙ КАБИНЕТ</h1>
        <p><?= $_SESSION['name'] ?></p>
    </div>
    <div class="content">
        <div class="nav">
            <a href="#new">НОВАЯ ЗАЯВКА</a>
            <a href="#history">ИСТОРИЯ</a>
            <a href="out.php">ВЫХОД</a>
        </div>
        <!-- ФОРМА СОЗДАНИЯ ЗАЯВКИ (ОБЯЗАТЕЛЬНО)       -->
        <div id="new">
            <h3>Новая заявка</h3>
            <?php if ($success) echo "<div class='msg ok'>$success</div>"; ?>
            <?php if ($error) echo "<div class='msg err'>$error</div>"; ?>
            
            <form method="POST">
                <div class="row">
                    <input type="text" name="address" placeholder="Адрес" required>
                    <input type="tel" name="phone" placeholder="+7(999)-123-45-67" required>
                </div>
                
                <!-- Выбор услуги (с "Иной услугой") -->
                <select name="service" id="st" onchange="toggleOtherService()" required>
                    <?php foreach ($services as $k=>$v) echo "<option value='$k'>$v</option>"; ?>
                </select>
                
                <!-- Поле "Иная услуга" (появляется при выборе) -->
                <div id="od" class="hide">
                    <textarea name="other" rows="2" placeholder="Опишите требуемую услугу"></textarea>
                </div>
                
                <div class="row">
                    <input type="date" name="date" required>
                    <input type="time" name="time" required>
                </div>
                
                <select name="pay" required>
                    <option value="cash">Наличные</option>
                    <option value="card">Банковская карта</option>
                </select>
                
                <button name="create">ОТПРАВИТЬ ЗАЯВКУ</button>
            </form>
        </div>
        <!-- ИСТОРИЯ ЗАЯВОК (ОБЯЗАТЕЛЬНО)              -->
        <div id="history" style="margin-top: 40px;">
            <h3>История заявок</h3>
            <div class="grid">
                <?php foreach ($orders as $order): ?>
                    <div class="card <?= $order['status'] ?>">
                        <strong>Заявка №<?= $order['id'] ?></strong><br>
                        📍 <?= htmlspecialchars($order['address']) ?><br>
                        🧹 <?= $services[$order['service']] ?? $order['service'] ?>
                        <?php if ($order['other']) echo ": " . $order['other']; ?><br>
                        📅 <?= $order['date'] ?> в <?= substr($order['time'],0,5) ?><br>
                        💳 <?= $order['pay'] == 'cash' ? 'Наличные' : 'Карта' ?><br>
                        <b>Статус: <?= $statuses[$order['status']] ?></b>
                        <?php if ($order['reason']) echo "<br>Причина: " . $order['reason']; ?>
                    </div>
                <?php endforeach; ?>
                <?php if (count($orders) == 0) echo "<p>У вас пока нет заявок</p>"; ?>
            </div>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>