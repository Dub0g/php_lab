<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$isAdmin   = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$filterCat = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$perPage   = 20;
$page      = max(1, (int)($_GET['page'] ?? 1));

$whereSql  = $isAdmin ? '1' : 'visible = 1';
$whereSql .= $filterCat ? " AND category_id = $filterCat" : '';

$total      = (int)$pdo->query("SELECT COUNT(*) FROM laptops WHERE $whereSql")->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$stmt = $pdo->query("SELECT * FROM laptops WHERE $whereSql ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$laptops = $stmt->fetchAll();

// --- Генеруємо HTML сітки ---
ob_start();
include __DIR__ . '/views/laptops_grid.php';
$gridHtml = ob_get_clean();

// --- Генеруємо HTML пагінації ---
$buildUrl = function($p) use ($filterCat) {
    return "index.php?action=laptops" . ($filterCat ? "&category=$filterCat" : "") . "&page=$p";
};

ob_start();
?>
<?php if ($page <= 1): ?>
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
<?php
$paginationHtml = ob_get_clean();

echo json_encode([
    'html'       => $gridHtml,
    'pagination' => $paginationHtml,
    'page'       => $page,
    'totalPages' => $totalPages,
]);