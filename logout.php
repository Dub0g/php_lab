<?php
session_start();

// Видаляємо всі змінні сесії
$_SESSION = array();

// Знищуємо сесію
session_destroy();

// Перенаправляємо на головну сторінку
header('Location: index.php?action=main');
exit;