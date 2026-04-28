<?php
$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$isAdmin    = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$filterCat  = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$perPage    = 20;
$page       = max(1, (int)($_GET['page'] ?? 1));
$offset     = ($page - 1) * $perPage;

// Рахуємо загальну кількість
$whereSql  = $isAdmin ? '1' : 'visible = 1';
$whereSql .= $filterCat ? " AND category_id = $filterCat" : '';

$total    = (int)$pdo->query("SELECT COUNT(*) FROM laptops WHERE $whereSql")->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page     = min($page, $totalPages);
$offset   = ($page - 1) * $perPage;

$stmt = $pdo->query("SELECT * FROM laptops WHERE $whereSql ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$laptops = $stmt->fetchAll();
?>

<div class="container">
    <h2>Каталог ноутбуків</h2>

    <?php if (empty($laptops)): ?>
        <div class="card"><p>Ноутбуків поки немає.</p></div>
    <?php else: ?>

        <!-- Сітка ноутбуків (замінюється AJAX) -->
        <div id="laptop-grid-wrapper">
            <?php include __DIR__ . '/laptops_grid.php'; ?>
        </div>

        <!-- Пагінація -->
        <?php if ($totalPages > 1): ?>
        <div id="pagination" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:24px; align-items:center;">
            <?php
            $buildUrl = function($p) use ($filterCat) {
                return "index.php?action=laptops" . ($filterCat ? "&category=$filterCat" : "") . "&page=$p";
            };

            // Кнопка "Перша"
            if ($page <= 1):  ?>
                <span class="btn btn-secondary" style="opacity:.4; cursor:default;">« Перша</span>
            <?php else: ?>
                <a href="<?= $buildUrl(1) ?>" class="btn btn-secondary pagination-btn" data-page="1">« Перша</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="btn btn-primary" style="cursor:default;"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= $buildUrl($i) ?>" class="btn btn-secondary pagination-btn" data-page="<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page >= $totalPages): ?>
                <span class="btn btn-secondary" style="opacity:.4; cursor:default;">Остання »</span>
            <?php else: ?>
                <a href="<?= $buildUrl($totalPages) ?>" class="btn btn-secondary pagination-btn" data-page="<?= $totalPages ?>">Остання »</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<script>
(function () {
    var filterCat = <?= $filterCat ?>;

    function loadPage(page) {
        var url = 'ajax_pagination.php?page=' + page + (filterCat ? '&category=' + filterCat : '');

        fetch(url)
            .then(function(r){ return r.json(); })
            .then(function(data) {
                // Оновлюємо сітку
                document.getElementById('laptop-grid-wrapper').innerHTML = data.html;

                // Оновлюємо пагінацію
                document.getElementById('pagination').innerHTML = data.pagination;

                // Вішаємо обробники на нові кнопки
                bindPagination();

                // Оновлюємо URL без перезавантаження
                history.pushState(null, '', 'index.php?action=laptops&page=' + page + (filterCat ? '&category=' + filterCat : ''));
            });
    }

    function bindPagination() {
        var btns = document.querySelectorAll('.pagination-btn');
        btns.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                loadPage(parseInt(this.dataset.page));
            });
        });
    }

    bindPagination();
})();
</script>