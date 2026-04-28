<?php
// Цей файл підключається як з laptops.php, так і з ajax_pagination.php
// Змінні $laptops та $isAdmin мають бути вже визначені
?>
<div class="laptop-grid">
    <?php foreach ($laptops as $laptop): ?>
        <div class="laptop-card">
            <?php $imgSrc = !empty($laptop['photo']) ? htmlspecialchars($laptop['photo']) : 'https://placehold.co/300x200?text=No+Image'; ?>
            <img src="<?= $imgSrc ?>" alt="Фото ноутбука" class="laptop-img">

            <div class="laptop-info">
                <h3><?= htmlspecialchars($laptop['brand'] . ' ' . $laptop['model']) ?></h3>
                <div class="laptop-price">$<?= number_format($laptop['price'], 2) ?></div>

                <?php if ($isAdmin && $laptop['visible'] == 0): ?>
                    <span class="laptop-badge-hidden">Неопубліковано</span>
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