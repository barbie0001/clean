<?php
// ПАНЕЛЬ АДМИНИСТРАТОРА (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
require 'db.php';

// Проверка прав (только админ)
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit();
}
// ОБНОВЛЕНИЕ СТАТУСА (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
if ($_POST) {
    // ↓↓↓ ЕСЛИ ДРУГАЯ БД - МЕНЯТЬ НАЗВАНИЯ ↓↓↓
    $stmt = $db->prepare("UPDATE orders SET status=?, reason=? WHERE id=?");
    $stmt->execute([$_POST['status'], $_POST['reason'], $_POST['id']]);
    $success = 'Статус обновлен';
}
// ВСЕ ЗАЯВКИ (ОБЯЗАТЕЛЬНО, НЕ УДАЛЯТЬ)
$orders = $db->query("
    SELECT o.*, u.fio, u.phone, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.id DESC
")->fetchAll();

$statuses = ['new'=>'Новая', 'work'=>'В работе', 'done'=>'Выполнена', 'cancel'=>'Отменена'];
$services = ['general'=>'Общий', 'deep'=>'Генеральная', 'post'=>'Послестроительная', 'carpet'=>'Химчистка', 'other'=>'Иная'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>АДМИНИСТРАТОР</h1>
    </div>
    <div class="content">
        <div class="nav">
            <a href="out.php">ВЫХОД</a>
        </div>
        
        <?php if (isset($success)) echo "<div class='msg ok'>$success</div>"; ?>
        
        <div class="grid">
            <?php foreach ($orders as $order): ?>
                <div class="card <?= $order['status'] ?>">
                    <strong>Заявка №<?= $order['id'] ?></strong> - <?= $order['fio'] ?><br>
                    <?= $order['phone'] ?> | ✉ <?= $order['email'] ?><br>
                    <?= htmlspecialchars($order['address']) ?><br>
                    <?= $services[$order['service']] ?? $order['service'] ?>
                    <?php if ($order['other']) echo ": " . $order['other']; ?><br>
                    <?= $order['date'] ?> в <?= substr($order['time'],0,5) ?><br>
                    <?= $order['pay'] == 'cash' ? 'Наличные' : 'Карта' ?><br>
                    <b>Статус: <?= $statuses[$order['status']] ?></b>
                    <!-- ФОРМА ИЗМЕНЕНИЯ СТАТУСА (ОБЯЗАТЕЛЬНО)      -->
                    <form method="POST" style="margin-top: 15px;">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        
                        <select name="status" style="margin-bottom: 8px;">
                            <?php foreach ($statuses as $k=>$v): ?>
                                <option value="<?= $k ?>" <?= $order['status']==$k ? 'selected' : '' ?>>
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <!-- ПРИЧИНА ОТМЕНЫ (ОБЯЗАТЕЛЬНО ПО ТЗ) -->
                        <textarea name="reason" rows="2" placeholder="Причина отмены"><?= $order['reason'] ?? '' ?></textarea>
                        
                        <button type="submit">ОБНОВИТЬ СТАТУС</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script src="script.js"></script>
</body>
</html>