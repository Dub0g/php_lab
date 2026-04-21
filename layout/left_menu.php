<aside class="left-menu">
    <nav>
        <ul>
            <li><a href="index.php?action=main">Головна</a></li>
            <li><a href="index.php?action=about">Про сайт</a></li>
            <li><a href="index.php?action=laptops">Ноутбуки</a></li> <?php if(!isset($_SESSION['user_id'])): ?>
                <li><a href="index.php?action=login">Увійти</a></li>
                <li><a href="index.php?action=registration">Реєстрація</a></li>
            <?php else: ?>
                <li><a href="index.php?action=create_laptop">Додати ноутбук</a></li> <li>
                    <span style="display:block; padding: 10px 15px; color: #555; font-size: 0.9em;">
                        Привіт, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong>!
                        <?= $_SESSION['is_admin'] ? '<br><small>(Адміністратор)</small>' : '' ?>
                    </span>
                </li>
                <li><a href="logout.php">Вийти</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>