<?php
require_once __DIR__ . '/functions.php';
$user = current_user();
$currentPage = $currentPage ?? '';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Анкета «У дома»') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-row">
        <a class="logo" href="index.php">
            <span class="logo-mark">У</span>
            <span>У дома</span>
        </a>

        <button class="menu-btn" id="menuBtn" type="button" aria-label="Открыть меню сайта">Меню</button>

        <nav class="nav" id="nav">
            <a class="<?= active_link('home', $currentPage) ?>" href="index.php">Главная</a>
            <a class="<?= active_link('survey', $currentPage) ?>" href="survey.php">Анкета</a>
            <a class="<?= active_link('account', $currentPage) ?>" href="account.php">Личный кабинет</a>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <a class="<?= active_link('admin', $currentPage) ?>" href="admin.php">Админ-панель</a>
            <?php endif; ?>
            <?php if ($user): ?>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a class="<?= active_link('login', $currentPage) ?>" href="login.php">Войти</a>
                <a class="nav-pill <?= active_link('register', $currentPage) ?>" href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
