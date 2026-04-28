<?php
// Підключаємось до БД для отримання категорій
$_menu_host = 'localhost'; $_menu_db = 'lapstore'; $_menu_user = 'root'; $_menu_pass = '';
$_menu_pdo = new PDO("mysql:host=$_menu_host;dbname=$_menu_db;charset=utf8mb4", $_menu_user, $_menu_pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$_menu_categories = $_menu_pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<aside class="left-menu">
    <nav>
        <ul>
            <li><a href="index.php?action=main">Головна</a></li>
            <li><a href="index.php?action=about">Про сайт</a></li>
            <li><a href="index.php?action=laptops">Ноутбуки</a></li>

            <?php if (!empty($_menu_categories)): ?>
                <li style="padding: 8px 14px 4px; font-size:0.75rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.06em;">
                    Категорії
                </li>
                <?php foreach ($_menu_categories as $cat): ?>
                    <li><a href="index.php?action=laptops&category=<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                <?php endforeach; ?>
            <?php endif; ?>

            <li style="border-top:1px solid var(--border); margin:8px 0;"></li>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <li><a href="index.php?action=login">Увійти</a></li>
                <li><a href="index.php?action=registration">Реєстрація</a></li>
            <?php else: ?>
                <li><a href="index.php?action=create_laptop">Додати ноутбук</a></li>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li><a href="index.php?action=categories">⚙ Категорії</a></li>
                <?php endif; ?>
                <li class="user-info">
                    Привіт, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong>!
                    <?= (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? '<br><small>(Адміністратор)</small>' : '' ?>
                </li>
                <li><a href="logout.php" style="color:var(--danger);">Вийти</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>