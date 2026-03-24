<?php
// Ініціалізація масиву для помилок та змінних форми (для збереження введених даних)
$errors = [];
$login = $password = $password_repeat = $email = $address = '';

// Перевірка, чи була відправлена форма
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Отримання даних з форми та очищення від зайвих пробілів
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // 1. Валідація логіна
    // Не менше 4 літер, лише латиниця, кирилиця, цифри, підкреслення та дефіс
    if (!preg_match('/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ0-9_-]{4,}$/u', $login)) {
        $errors['login'] = 'Логін має бути не менше 4 символів і містити лише букви, цифри, "_" та "-".';
    }

    // 2. Валідація пароля
    // Не менше 7 символів, обов'язково велика літера, мала літера та цифра
    if (!preg_match('/^(?=.*[a-zа-яієїґ])(?=.*[A-ZА-ЯІЄЇҐ])(?=.*\d).{7,}$/u', $password)) {
        $errors['password'] = 'Пароль має бути не менше 7 символів, містити великі і малі літери, а також цифри.';
    }

    // 3. Перевірка збігу паролів
    if ($password !== $password_repeat || empty($password_repeat)) {
        $errors['password_repeat'] = 'Паролі не співпадають.';
    }

    // 4. Валідація Email
    // Коректна адреса, яка обов'язково містить @
    // Валідація Email: тільки літери, цифри, крапка та @
    if (!preg_match('/^[a-zA-Z0-9.]+@[a-zA-Z0-9]+\.[a-zA-Z]+$/u', $email)) {
    $errors['email'] = 'Пошта може містити лише латинські літери, цифри та крапку.';
    
    }

    // 5. Валідація адреси 
    // Може бути порожнім. Макс 255 символів. Формат: вулиця, будинок/квартира
    if (!empty($address)) {
        if (mb_strlen($address, 'UTF-8') > 255) {
            $errors['address'] = 'Адреса не може перевищувати 255 символів.';
        } elseif (!preg_match('/^[a-zA-Zа-яА-ЯіІїЇєЄґҐ0-9\s.\-\']+, \d+[a-zA-Zа-яА-ЯіІїЇєЄґҐ]*(\/\d+)?$/u', $address)) {
            $errors['address'] = 'Невірний формат. Приклад: вул. Університетська, 28 або просп. Незалежності, 28/18';
        }
    }

    // Якщо помилок немає, робимо редірект на сторінку успішної реєстрації
    if (empty($errors)) {
        // Тут зазвичай відбувається збереження користувача в БД
        header('Location: index.php?action=registration_successful');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="password"], input[type="email"] { width: 300px; padding: 8px; }
        .error { color: red; font-size: 0.9em; margin-top: 5px; display: block; }
        .submit-btn { padding: 10px 15px; font-size: 1em; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Реєстрація нового користувача</h2>

    <form method="POST" action="index.php?action=registration">
        
        <div class="form-group">
            <label for="login_field">Логін</label>
            <input type="text" id="login_field" name="login" value="<?= htmlspecialchars($login) ?>">
            <?php if(isset($errors['login'])): ?>
                <span class="error"><?= $errors['login'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password_field">Пароль</label>
            <input type="password" id="password_field" name="password">
            <?php if(isset($errors['password'])): ?>
                <span class="error"><?= $errors['password'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password_repeat_field">Повторіть пароль</label>
            <input type="password" id="password_repeat_field" name="password_repeat">
            <?php if(isset($errors['password_repeat'])): ?>
                <span class="error"><?= $errors['password_repeat'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email_field">Електронна пошта</label>
            <input type="text" id="email_field" name="email" value="<?= htmlspecialchars($email) ?>">
            <?php if(isset($errors['email'])): ?>
                <span class="error"><?= $errors['email'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="address_field">Адреса (необов'язково)</label>
            <input type="text" id="address_field" name="address" value="<?= htmlspecialchars($address) ?>" placeholder="Напр: вул. Університетська, 28/18">
            <?php if(isset($errors['address'])): ?>
                <span class="error"><?= $errors['address'] ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="submit-btn">Зареєструватися</button>

    </form>

</body>
</html>