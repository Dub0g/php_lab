<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die('<div class="container"><div class="card"><p style="color:red;">Доступ заборонено.</p></div></div>');
}

$id = (int)$_GET['id'];
$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$stmt = $pdo->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->execute([$id]);
$laptop = $stmt->fetch();

if (!$laptop) {
    die('<div class="container"><div class="card"><p>Ноутбук не знайдено.</p></div></div>');
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand       = trim($_POST['brand']);
    $model       = trim($_POST['model']);
    $price       = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $visible     = isset($_POST['visible']) ? 1 : 0;
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

    $photo_path = $laptop['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename   = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo_path = $target_file;
        }
    }

    $pdo->prepare("UPDATE laptops SET brand=?, model=?, price=?, description=?, visible=?, photo=?, category_id=? WHERE id=?")
        ->execute([$brand, $model, $price, $description, $visible, $photo_path, $category_id, $id]);

    $message = "Дані успішно оновлено!";
    $laptop = array_merge($laptop, compact('brand','model','price','description','visible','photo_path','category_id'));
    $laptop['photo'] = $photo_path;
}
?>

<div class="container">
    <div class="card" style="max-width:600px;">
        <h2>Редагувати ноутбук</h2>
        <?php if ($message): ?><p style="color:var(--success); margin-bottom:15px;"><b><?= $message ?></b></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Марка</label>
                <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($laptop['brand']) ?>" required>
            </div>
            <div class="form-group">
                <label>Модель</label>
                <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($laptop['model']) ?>" required>
            </div>
            <div class="form-group">
                <label>Ціна ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($laptop['price']) ?>" required>
            </div>
            <div class="form-group">
                <label>Категорія</label>
                <select name="category_id" class="form-control">
                    <option value="">— Без категорії —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $laptop['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Опис</label>
                <textarea name="description" rows="5" class="form-control"><?= htmlspecialchars($laptop['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Нове фото <span style="color:var(--text-muted); font-weight:400;">(залиште порожнім, щоб не змінювати)</span></label>
                <?php if ($laptop['photo']): ?>
                    <div style="margin-bottom:8px;"><img src="<?= htmlspecialchars($laptop['photo']) ?>" style="height:80px; border-radius:6px;"></div>
                <?php endif; ?>
                <input type="file" name="photo" accept="image/*" class="form-control" style="border:none; padding-left:0;">
            </div>
            <div class="form-group">
                <label style="font-weight:normal; display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="visible" value="1" <?= $laptop['visible'] ? 'checked' : '' ?>>
                    Опублікувати на сайті
                </label>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-warning">Зберегти зміни</button>
                <a href="index.php?action=view_laptop&id=<?= $id ?>" class="btn btn-secondary">Скасувати</a>
            </div>
        </form>
    </div>
</div>