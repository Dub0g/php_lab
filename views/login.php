<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    // Підключення до БД
    $host     = 'localhost';
    $db_name  = 'lapstore';
    $db_user  = 'root';       
    $db_pass  = '';           
    $charset  = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

    try {
        $pdo = new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // Шукаємо користувача за логіном
        $stmt = $pdo->prepare('SELECT id, login, password, admin FROM users WHERE login = :login LIMIT 1');
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        // Перевіряємо, чи знайдено користувача і чи співпадає пароль
        if ($user && password_verify($password, $user['password'])) {
            // Успішна авторизація: записуємо дані в сесію
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login']   = $user['login'];
            $_SESSION['is_admin']= (bool)$user['admin'];

            // Перенаправлення на головну сторінку
            header('Location: index.php?action=main');
            exit;
        } else {
            $error = 'Невірний логін або пароль.';
        }

    } catch (PDOException $e) {
        $error = 'Помилка бази даних: ' . $e->getMessage();
    }
}
?>

<div style="margin: 40px;">
    <h2>Авторизація</h2>

    <?php if ($error): ?>
        <p style="color: red; font-size: 0.9em; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=login">
        <div style="margin-bottom: 15px;">
            <label for="login_field" style="display: block; font-weight: bold; margin-bottom: 5px;">Логін</label>
            <input type="text" id="login_field" name="login" required style="width: 300px; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="password_field" style="display: block; font-weight: bold; margin-bottom: 5px;">Пароль</label>
            <input type="password" id="password_field" name="password" required style="width: 300px; padding: 8px;">
        </div>

        <button type="submit" style="padding: 10px 15px; font-size: 1em; cursor: pointer;">Увійти</button>
    </form>
</div>