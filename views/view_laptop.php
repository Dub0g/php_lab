<?php
$id = (int)($_GET['id'] ?? 0);

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$isAdmin  = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$userId   = $_SESSION['user_id'] ?? null;
$isLogged = $userId !== null;

// --- Отримуємо ноутбук ---
$stmt = $pdo->prepare("SELECT l.*, c.name AS category_name FROM laptops l LEFT JOIN categories c ON l.category_id = c.id WHERE l.id = ?");
$stmt->execute([$id]);
$laptop = $stmt->fetch();

if (!$laptop) {
    die('<div class="container"><div class="card"><p>Ноутбук не знайдено.</p></div></div>');
}

// --- Обробка лайка ---
if ($isLogged && isset($_POST['toggle_like'])) {
    $chk = $pdo->prepare("SELECT id FROM likes WHERE laptop_id = ? AND user_id = ?");
    $chk->execute([$id, $userId]);
    if ($chk->fetch()) {
        $pdo->prepare("DELETE FROM likes WHERE laptop_id = ? AND user_id = ?")->execute([$id, $userId]);
    } else {
        $pdo->prepare("INSERT INTO likes (laptop_id, user_id) VALUES (?, ?)")->execute([$id, $userId]);
    }
    header("Location: index.php?action=view_laptop&id=$id");
    exit;
}

// --- Обробка додавання коментаря ---
if ($isLogged && isset($_POST['add_comment'])) {
    $text = trim($_POST['comment_text'] ?? '');
    if (!empty($text)) {
        $pdo->prepare("INSERT INTO comments (laptop_id, user_id, text) VALUES (?, ?, ?)")->execute([$id, $userId, $text]);
    }
    header("Location: index.php?action=view_laptop&id=$id");
    exit;
}

// --- Обробка видалення коментаря (тільки адмін) ---
if ($isAdmin && isset($_GET['delete_comment'])) {
    $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([(int)$_GET['delete_comment']]);
    header("Location: index.php?action=view_laptop&id=$id");
    exit;
}

// --- Обробка редагування коментаря (тільки адмін) ---
if ($isAdmin && isset($_POST['edit_comment'])) {
    $editText = trim($_POST['edit_comment_text'] ?? '');
    $editId   = (int)($_POST['edit_comment_id'] ?? 0);
    if (!empty($editText) && $editId) {
        $pdo->prepare("UPDATE comments SET text = ? WHERE id = ?")->execute([$editText, $editId]);
    }
    header("Location: index.php?action=view_laptop&id=$id");
    exit;
}

// --- Кількість лайків та чи лайкнув поточний юзер ---
$likesCount = (int)$pdo->prepare("SELECT COUNT(*) FROM likes WHERE laptop_id = ?")->execute([$id]) ? 
              $pdo->query("SELECT COUNT(*) FROM likes WHERE laptop_id = $id")->fetchColumn() : 0;
$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE laptop_id = ? AND user_id = ?");
$stmt2->execute([$id, $userId]);
$userLiked = (bool)$stmt2->fetchColumn();

// --- Коментарі (новіші зверху) ---
$comments = $pdo->prepare("
    SELECT cm.*, u.login 
    FROM comments cm 
    JOIN users u ON cm.user_id = u.id 
    WHERE cm.laptop_id = ? 
    ORDER BY cm.date DESC
");
$comments->execute([$id]);
$comments = $comments->fetchAll();

// --- Редагований коментар ---
$editingComment = null;
if ($isAdmin && isset($_GET['edit_comment'])) {
    $ec = $pdo->prepare("SELECT * FROM comments WHERE id = ?");
    $ec->execute([(int)$_GET['edit_comment']]);
    $editingComment = $ec->fetch();
}
?>

<div class="container">

    <!-- Деталі ноутбука -->
    <div class="details-wrapper">
        <div class="details-image">
            <?php $imgSrc = !empty($laptop['photo']) ? htmlspecialchars($laptop['photo']) : 'https://placehold.co/400x300?text=No+Image'; ?>
            <img src="<?= $imgSrc ?>" alt="Фото ноутбука">
        </div>

        <div class="details-info">
            <h2><?= htmlspecialchars($laptop['brand'] . ' ' . $laptop['model']) ?></h2>
            <div class="details-price">$<?= number_format($laptop['price'], 2) ?></div>

            <?php if ($laptop['category_name']): ?>
                <div class="details-meta">
                    <span><?= htmlspecialchars($laptop['category_name']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($laptop['description'])): ?>
                <div class="details-description"><?= htmlspecialchars($laptop['description']) ?></div>
            <?php endif; ?>

            <p style="font-size:0.82rem; color: var(--text-muted); margin-bottom: 20px;">
                Додано: <?= htmlspecialchars($laptop['date']) ?>
            </p>

            <!-- Лайки -->
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:20px;">
                <?php if ($isLogged): ?>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="toggle_like" value="1">
                        <button type="submit" class="btn <?= $userLiked ? 'btn-danger' : 'btn-primary' ?>">
                            <?= $userLiked ? '👎 Не подобається' : '👍 Подобається' ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="index.php?action=login" class="btn btn-secondary">👍 Подобається</a>
                <?php endif; ?>
                <span style="font-size:1rem; color:var(--text-secondary);">
                    ❤️ <strong><?= $likesCount ?></strong> <?= $likesCount === 1 ? 'лайк' : 'лайків' ?>
                </span>
            </div>

            <div class="details-actions">
                <a href="index.php?action=laptops" class="btn btn-secondary">← Назад</a>
                <?php if ($isAdmin): ?>
                    <a href="index.php?action=update_laptop&id=<?= $id ?>" class="btn btn-warning">✎ Редагувати</a>
                    <a href="index.php?action=delete_laptop&id=<?= $id ?>" onclick="return confirm('Видалити?');" class="btn btn-danger">🗑 Видалити</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Коментарі -->
    <div class="card" style="margin-top: 30px;">
        <h3 style="margin-bottom:20px; font-size:1.2rem;">💬 Коментарі (<?= count($comments) ?>)</h3>

        <!-- Форма додавання -->
        <?php if ($isLogged): ?>
            <form method="POST" style="margin-bottom:24px;">
                <div class="form-group">
                    <label>Ваш коментар</label>
                    <textarea name="comment_text" rows="3" class="form-control" placeholder="Напишіть ваш відгук..." required></textarea>
                </div>
                <button type="submit" name="add_comment" class="btn btn-primary">Надіслати</button>
            </form>
            <hr style="border:none; border-top:1px solid var(--border); margin-bottom:20px;">
        <?php else: ?>
            <p style="margin-bottom:20px; color:var(--text-muted);">
                <a href="index.php?action=login" style="color:var(--accent);">Увійдіть</a>, щоб залишити коментар.
            </p>
        <?php endif; ?>

        <!-- Форма редагування (адмін) -->
        <?php if ($editingComment): ?>
            <div class="card" style="background:var(--accent-light); border-color:var(--accent); margin-bottom:20px;">
                <p style="font-weight:600; margin-bottom:10px;">✏️ Редагування коментаря</p>
                <form method="POST">
                    <input type="hidden" name="edit_comment_id" value="<?= $editingComment['id'] ?>">
                    <div class="form-group">
                        <textarea name="edit_comment_text" rows="3" class="form-control" required><?= htmlspecialchars($editingComment['text']) ?></textarea>
                    </div>
                    <button type="submit" name="edit_comment" class="btn btn-warning">Зберегти</button>
                    <a href="index.php?action=view_laptop&id=<?= $id ?>" class="btn btn-secondary">Скасувати</a>
                </form>
            </div>
        <?php endif; ?>

        <!-- Список коментарів -->
        <?php if (empty($comments)): ?>
            <p style="color:var(--text-muted);">Коментарів поки немає. Будьте першим!</p>
        <?php else: ?>
            <?php foreach ($comments as $c): ?>
                <div style="padding:14px 0; border-bottom:1px solid var(--border);">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px;">
                        <div style="flex:1;">
                            <span style="font-weight:600; color:var(--text-primary);"><?= htmlspecialchars($c['login']) ?></span>
                            <span style="font-size:0.8rem; color:var(--text-muted); margin-left:8px;"><?= htmlspecialchars($c['date']) ?></span>
                            <p style="margin:6px 0 0; color:var(--text-secondary); line-height:1.5;"><?= nl2br(htmlspecialchars($c['text'])) ?></p>
                        </div>
                        <?php if ($isAdmin): ?>
                            <div style="display:flex; gap:6px; flex-shrink:0;">
                                <a href="index.php?action=view_laptop&id=<?= $id ?>&edit_comment=<?= $c['id'] ?>" class="btn btn-warning" style="padding:4px 10px;">✎</a>
                                <a href="index.php?action=view_laptop&id=<?= $id ?>&delete_comment=<?= $c['id'] ?>" onclick="return confirm('Видалити коментар?');" class="btn btn-danger" style="padding:4px 10px;">🗑</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>