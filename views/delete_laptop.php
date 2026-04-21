<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die('<p style="color:red; margin:20px;">Доступ заборонено. Тільки для адміністратора.</p>');
}

$id = (int)$_GET['id']; // Перетворення в INT

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);

// Перевіряємо чи існує
$stmt = $pdo->prepare("SELECT id FROM laptops WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    die('<p style="margin: 20px;">Такої сторінки не існує.</p>');
}

// Видаляємо
$stmt_del = $pdo->prepare("DELETE FROM laptops WHERE id = ?");
$stmt_del->execute([$id]);
?>

<div style="margin: 20px;">
    <h2 style="color: green;">Ноутбук успішно видалено!</h2>
    <a href="index.php?action=laptops">Повернутися до списку</a>
</div>