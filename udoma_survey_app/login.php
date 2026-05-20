<?php
$pageTitle = 'Вход — «У дома»';
$currentPage = 'login';
require_once __DIR__ . '/includes/functions.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $foundUser = $stmt->fetch();

    if (!$foundUser || !password_verify($password, $foundUser['password_hash'])) {
        $error = 'Неверный email или пароль.';
    } else {
        $_SESSION['user_id'] = (int)$foundUser['id'];
        header('Location: account.php');
        exit;
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container auth-layout">
    <div class="auth-card glass-card">
        <span class="eyebrow">Личный кабинет</span>
        <h1>Вход</h1>
        <p>Авторизуйтесь, чтобы заполнить анкету и посмотреть историю ответов.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="form" method="post">
            <label>
                Email
                <input type="email" name="email" value="<?= e($email) ?>" placeholder="user@mail.ru" required>
            </label>
            <label>
                Пароль
                <input type="password" name="password" placeholder="Ваш пароль" required>
            </label>
            <button class="btn btn-primary full" type="submit">Войти</button>
        </form>
        <p class="form-note">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
        <div class="demo-box">
            <strong>Демо-админ:</strong><br>
            admin@udoma.ru / admin123
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
