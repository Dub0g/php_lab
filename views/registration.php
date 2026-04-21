<?php
$errors = [];
$login = $password = $password_repeat = $email = $address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!preg_match('/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ0-9_-]{4,}$/u', $login)) {
        $errors['login'] = 'Логін має бути не менше 4 символів і містити лише букви, цифри, "_" та "-".';
    }

    if (!preg_match('/^(?=.*[a-zа-яієїґ])(?=.*[A-ZА-ЯІЄЇҐ])(?=.*\d).{7,}$/u', $password)) {
        $errors['password'] = 'Пароль має бути не менше 7 символів, містити великі і малі літери, а також цифри.';
    }

    if ($password !== $password_repeat || empty($password_repeat)) {
        $errors['password_repeat'] = 'Паролі не співпадають.';
    }

    if (!preg_match('/^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z]+$/u', $email)) {
        $errors['email'] = 'Пошта може містити лише латинські літери, цифри та крапку.';
    }

    if (!empty($address)) {
        if (mb_strlen($address, 'UTF-8') > 255) {
            $errors['address'] = 'Адреса не може перевищувати 255 символів.';
        } elseif (!preg_match('/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ0-9\s.\-\']+, \d+[a-zA-Zа-яА-ЯіІїЇєЄґҐ]*(\/\d+)?$/u', $address)) {
            $errors['address'] = 'Невірний формат. Приклад: вул. Університетська, 28 або просп. Незалежності, 28/18';
        }
    }

    if (empty($errors)) {
        $host = 'localhost'; $db_name = 'lapstore'; $db_user = 'root'; $db_pass = ''; $charset = 'utf8mb4';
        $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

        try {
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE login = :login OR email = :email LIMIT 1');
            $stmtCheck->execute([':login' => $login, ':email' => $email]);

            if ($stmtCheck->fetch()) {
                $errors['login'] = 'Користувач з таким логіном або email вже існує.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare('INSERT INTO users (login, password, email, address) VALUES (:login, :password, :email, :address)');
                $stmt->execute([
                    ':login'    => $login,
                    ':password' => $hashedPassword,
                    ':email'    => $email,
                    ':address'  => !empty($address) ? $address : null,
                ]);
                header('Location: index.php?action=registration_successful');
                exit;
            }
        } catch (PDOException $e) {
            $errors['db'] = 'Помилка бази даних: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 520px; margin: 0 auto;">
        <h2>Реєстрація</h2>

        <?php if (isset($errors['db'])): ?>
            <p style="color: var(--danger); margin-bottom: 15px;"><?= htmlspecialchars($errors['db']) ?></p>
        <?php endif; ?>

        <form method="POST" action="index.php?action=registration">

            <div class="form-group">
                <label for="login_field">Логін</label>
                <input type="text" id="login_field" name="login" class="form-control" value="<?= htmlspecialchars($login) ?>">
                <?php if (isset($errors['login'])): ?>
                    <span class="form-error"><?= $errors['login'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password_field">Пароль</label>
                <input type="password" id="password_field" name="password" class="form-control">
                <?php if (isset($errors['password'])): ?>
                    <span class="form-error"><?= $errors['password'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password_repeat_field">Повторіть пароль</label>
                <input type="password" id="password_repeat_field" name="password_repeat" class="form-control">
                <?php if (isset($errors['password_repeat'])): ?>
                    <span class="form-error"><?= $errors['password_repeat'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email_field">Електронна пошта</label>
                <input type="text" id="email_field" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="form-error"><?= $errors['email'] ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="address_field">Адреса <span style="color: var(--text-muted); font-weight: 400;">(необов'язково)</span></label>
                <input type="text" id="address_field" name="address" class="form-control"
                       value="<?= htmlspecialchars($address) ?>"
                       placeholder="Напр: вул. Університетська, 28/18">
                <?php if (isset($errors['address'])): ?>
                    <span class="form-error"><?= $errors['address'] ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 1rem;">
                Зареєструватися
            </button>

        </form>
    </div>
</div>