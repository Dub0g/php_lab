<?php
$id = (int)$_GET['id']; // Перетворення в INT (захист від SQL-ін'єкцій)

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$stmt = $pdo->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->execute([$id]);
$laptop = $stmt->fetch();

if (!$laptop) {
    die('<p style="margin: 20px;">Такої сторінки не існує (Ноутбук не знайдено).</p>');
}
?>

<div style="margin: 20px;">
    <h2><?= htmlspecialchars($laptop['brand'] . ' ' . $laptop['model']) ?></h2>
    <p><strong>Ціна:</strong> $<?= htmlspecialchars($laptop['price']) ?></p>
    <p><strong>Опис:</strong> <?= nl2br(htmlspecialchars($laptop['description'])) ?></p>
    <p><small>Додано: <?= $laptop['date'] ?></small></p>
    
    <a href="index.php?action=laptops">← Назад до списку</a>
</div>