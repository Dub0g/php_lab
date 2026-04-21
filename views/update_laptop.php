<?php
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    die('<div class="container"><div class="card"><p style="color:red;">Доступ заборонено. Тільки для адміністратора.</p></div></div>');
}

$id = (int)$_GET['id'];
$host = 'localhost'; $db = 'lapstore'; $user = 'root'; $pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

$stmt = $pdo->prepare("SELECT * FROM laptops WHERE id = ?");
$stmt->execute([$id]);
$laptop = $stmt->fetch();

if (!$laptop) {
    die('<div class="container"><div class="card"><p>Такої сторінки не існує.</p></div></div>');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim($_POST['brand']);
    $model = trim($_POST['model']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $visible = isset($_POST['visible']) ? 1 : 0;
    
    // Перевіряємо, чи завантажено нове фото
    $photo_path = $laptop['photo']; // залишаємо старе за замовчуванням
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $filename = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo_path = $target_file; 
            // За бажанням тут можна додати код для видалення старого фото з сервера:
            // if ($laptop['photo'] && file_exists($laptop['photo'])) unlink($laptop['photo']);
        }
    }

    $stmt_update = $pdo->prepare("UPDATE laptops SET brand=?, model=?, price=?, description=?, visible=?, photo=? WHERE id=?");
    $stmt_update->execute([$brand, $model, $price, $description, $visible, $photo_path, $id]);
    
    $message = "Дані успішно оновлено!";
    $laptop['brand'] = $brand; $laptop['model'] = $model; $laptop['price'] = $price; $laptop['description'] = $description; $laptop['visible'] = $visible; $laptop['photo'] = $photo_path;
}
?>

<div class="container">
    <div class="card">
        <h2>Редагувати ноутбук</h2>
        <?php if($message): ?><p style="color: green;"><b><?= $message ?></b></p><?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Марка:</label>
                <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($laptop['brand']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Модель:</label>
                <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($laptop['model']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Ціна ($):</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($laptop['price']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Опис:</label>
                <textarea name="description" rows="5" class="form-control"><?= htmlspecialchars($laptop['description']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Нове фото (залиште порожнім, щоб не змінювати):</label>
                <?php if ($laptop['photo']): ?>
                    <p><img src="<?= htmlspecialchars($laptop['photo']) ?>" style="height:100px; border-radius:5px;"></p>
                <?php endif; ?>
                <input type="file" name="photo" accept="image/*" class="form-control" style="border: none; padding-left: 0;">
            </div>
            
            <div class="form-group">
                <label style="display:inline-block; font-weight:normal;">
                    <input type="checkbox" name="visible" value="1" <?= $laptop['visible'] ? 'checked' : '' ?>>
                    Опублікувати на сайті (Visible)
                </label>
            </div>
            
            <button type="submit" class="btn btn-warning">Зберегти зміни</button>
        </form>
    </div>
</div>