<?php
if (!isset($_SESSION['user_id'])) {
    die('<div class="container"><div class="card"><p style="color:red;">Доступ заборонено. Спочатку увійдіть.</p></div></div>');
}

$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand       = trim($_POST['brand']);
    $model       = trim($_POST['model']);
    $price       = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

    if (empty($brand) || empty($model) || $price <= 0) {
        $message = '<span style="color:var(--danger);">Заповніть всі обов\'язкові поля коректно!</span>';
    } else {
        $author_id = $_SESSION['user_id'];
        $visible   = (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 1 : 0;

        $photo_path = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $filename   = time() . '_' . basename($_FILES['photo']['name']);
            $target_file = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo_path = $target_file;
            }
        }

        $stmt = $pdo->prepare("INSERT INTO laptops (brand, model, price, description, visible, author_id, photo, category_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$brand, $model, $price, $description, $visible, $author_id, $photo_path, $category_id]);

        $message = '<span style="color:var(--success);">Ноутбук успішно додано! ' . ($visible ? "Він уже на сайті." : "Він чекає на перевірку.") . '</span>';
    }
}
?>

<div class="container">
    <div class="card" style="max-width:600px;">
        <h2>Додати новий ноутбук</h2>
        <?php if ($message): ?><p style="margin-bottom:15px;"><b><?= $message ?></b></p><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Марка</label>
                <input type="text" name="brand" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Модель</label>
                <input type="text" name="model" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Ціна ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Категорія</label>
                <select name="category_id" class="form-control">
                    <option value="">— Без категорії —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Опис</label>
                <textarea name="description" rows="5" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Фото</label>
                <input type="file" name="photo" accept="image/*" class="form-control" style="border:none; padding-left:0;">
            </div>
            <button type="submit" class="btn btn-primary">Додати ноутбук</button>
        </form>
    </div>
</div>