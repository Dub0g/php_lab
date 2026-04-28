<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die('<div class="container"><div class="card"><p style="color:red;">Доступ заборонено.</p></div></div>');
}

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$message = '';

// Додати
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    if (!empty($name)) {
        $pdo->prepare("INSERT INTO categories (name) VALUES (?)")->execute([$name]);
        $message = '<span style="color:var(--success);">Категорію додано!</span>';
    }
}

// Видалити
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([(int)$_GET['delete']]);
    header('Location: index.php?action=categories');
    exit;
}

// Оновити
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    $name = trim($_POST['name'] ?? '');
    $eid  = (int)($_POST['edit_id'] ?? 0);
    if (!empty($name) && $eid) {
        $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?")->execute([$name, $eid]);
        header('Location: index.php?action=categories');
        exit;
    }
}

$editCat = null;
if (isset($_GET['edit'])) {
    $ec = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $ec->execute([(int)$_GET['edit']]);
    $editCat = $ec->fetch();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
?>

<div class="container">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; align-items:start;">

        <!-- Список -->
        <div class="card">
            <h2>Категорії</h2>
            <?php if (empty($categories)): ?>
                <p style="color:var(--text-muted);">Категорій поки немає.</p>
            <?php else: ?>
                <ul style="list-style:none; display:flex; flex-direction:column; gap:8px;">
                    <?php foreach ($categories as $cat): ?>
                        <li style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; background:var(--surface-2); border-radius:var(--radius-sm); border:1px solid var(--border);">
                            <span><?= htmlspecialchars($cat['name']) ?></span>
                            <div style="display:flex;gap:6px;">
                                <a href="index.php?action=categories&edit=<?= $cat['id'] ?>" class="btn btn-warning" style="padding:4px 10px;">✎</a>
                                <a href="index.php?action=categories&delete=<?= $cat['id'] ?>" onclick="return confirm('Видалити категорію?');" class="btn btn-danger" style="padding:4px 10px;">🗑</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Форма додавання / редагування -->
        <div class="card">
            <?php if ($editCat): ?>
                <h2>Редагувати категорію</h2>
                <form method="POST">
                    <input type="hidden" name="edit_id" value="<?= $editCat['id'] ?>">
                    <div class="form-group">
                        <label>Назва</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($editCat['name']) ?>" required>
                    </div>
                    <button type="submit" name="edit_category" class="btn btn-warning">Зберегти</button>
                    <a href="index.php?action=categories" class="btn btn-secondary">Скасувати</a>
                </form>
            <?php else: ?>
                <h2>Додати категорію</h2>
                <?php if ($message): ?><p style="margin-bottom:12px;"><?= $message ?></p><?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Назва</label>
                        <input type="text" name="name" class="form-control" placeholder="Наприклад: Ігрові" required>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-primary">Додати</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>