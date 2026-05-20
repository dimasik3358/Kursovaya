<?php
$pageTitle = 'Регистрация — «У дома»';
$currentPage = 'register';
require_once __DIR__ . '/includes/functions.php';

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Заполните все поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email.';
    } elseif (mb_strlen($password) < 6) {
        $error = 'Пароль должен быть минимум 6 символов.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Пользователь с таким email уже существует.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            header('Location: account.php');
            exit;
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container auth-layout">
    <div class="auth-card glass-card">
        <span class="eyebrow">Новый покупатель</span>
        <h1>Регистрация</h1>
        <p>Создайте аккаунт, чтобы ваши анкеты сохранялись в личном кабинете.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="form" method="post">
            <label>
                Имя
                <input type="text" name="name" value="<?= e($name) ?>" placeholder="Например, Иван" required>
            </label>
            <label>
                Email
                <input type="email" name="email" value="<?= e($email) ?>" placeholder="user@mail.ru" required>
            </label>
            <label>
                Пароль
                <input type="password" name="password" placeholder="Минимум 6 символов" required>
            </label>
            <button class="btn btn-primary full" type="submit">Создать аккаунт</button>
        </form>
        <p class="form-note">Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
