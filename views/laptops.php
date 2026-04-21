<?php
$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];

$sql = $isAdmin ? "SELECT * FROM laptops ORDER BY id DESC" : "SELECT * FROM laptops WHERE visible = 1 ORDER BY id DESC";
$stmt = $pdo->query($sql);
$laptops = $stmt->fetchAll();
?>

<div class="container">
    <h2>Каталог ноутбуків</h2>
    
    <?php if (empty($laptops)): ?>
        <div class="card"><p>Ноутбуків поки немає.</p></div>
    <?php else: ?>
        <div class="laptop-grid">
            <?php foreach ($laptops as $laptop): ?>
                <div class="laptop-card">
                    <?php $imgSrc = !empty($laptop['photo']) ? $laptop['photo'] : 'https://via.placeholder.com/300x200?text=No+Image'; ?>
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Фото ноутбука" class="laptop-img">
                    
                    <div class="laptop-info">
                        <h3 style="margin: 0; font-size: 1.3em;"><?= htmlspecialchars($laptop['brand'] . ' ' . $laptop['model']) ?></h3>
                        <div class="laptop-price">$<?= number_format($laptop['price'], 2) ?></div>
                        
                        <?php if ($isAdmin && $laptop['visible'] == 0): ?>
                            <p style="color: #DC3545; font-size: 0.9em; margin:0;"><b>(Неопубліковано)</b></p>
                        <?php endif; ?>
                        
                        <div class="laptop-actions">
                            <a href="index.php?action=view_laptop&id=<?= $laptop['id'] ?>" class="btn btn-primary">Деталі</a>
                            
                            <?php if ($isAdmin): ?>
                                <a href="index.php?action=update_laptop&id=<?= $laptop['id'] ?>" class="btn btn-warning">✎</a>
                                <a href="index.php?action=delete_laptop&id=<?= $laptop['id'] ?>" onclick="return confirm('Видалити цей ноутбук?');" class="btn btn-danger">🗑</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>