<?php
$pageTitle = 'Анкета покупателей сети магазинов «У дома»';
$currentPage = 'home';
require_once __DIR__ . '/includes/header.php';

$totalResponses = (int)db()->query('SELECT COUNT(*) FROM survey_responses')->fetchColumn();
// На главной странице показывается средняя рекомендация по всем анкетам в базе.
// В личном кабинете дополнительно показывается личная средняя рекомендация конкретного пользователя.
$avgRecommend = db()->query('SELECT ROUND(AVG(would_recommend), 1) FROM survey_responses')->fetchColumn();
$avgRecommend = $avgRecommend ?: '—';
?>
<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Курсовой проект · Web-программирование</span>
            <h1>Анкета для покупателей сети магазинов «У дома»</h1>
            <p>
                Web-приложение помогает собирать отзывы клиентов о магазинах: оценку ассортимента,
                цен, персонала, чистоты, скорости обслуживания и готовности рекомендовать магазин знакомым.
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="survey.php">Заполнить анкету</a>
                <a class="btn btn-soft" href="account.php">Открыть кабинет</a>
            </div>
        </div>

        <div class="hero-card glass-card">
            <div class="store-badge">fresh feedback</div>
            <h2>«У дома» слушает покупателей</h2>
            <p>Собираем мнения, ищем слабые места и улучшаем работу магазинов без скучной бюрократии.</p>
            <div class="mini-stats">
                <div>
                    <strong><?= $totalResponses ?></strong>
                    <span>ответов в базе</span>
                </div>
                <div>
                    <strong><?= e((string)$avgRecommend) ?></strong>
                    <span>средняя рекомендация всех покупателей</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container section-block">
    <div class="section-heading">
        <span class="eyebrow">Что реализовано</span>
        <h2>Функции проекта</h2>
    </div>
    <div class="feature-grid">
        <article class="feature-card">
            <span>01</span>
            <h3>Регистрация и вход</h3>
            <p>Покупатель создаёт аккаунт, входит на сайт и видит свои заполненные анкеты.</p>
        </article>
        <article class="feature-card">
            <span>02</span>
            <h3>Анкета качества</h3>
            <p>Форма собирает оценки магазина, причину посещения, любимый отдел и комментарий.</p>
        </article>
        <article class="feature-card">
            <span>03</span>
            <h3>База данных MySQL</h3>
            <p>Пользователи и ответы сохраняются в таблицах users и survey_responses.</p>
        </article>
        <article class="feature-card">
            <span>04</span>
            <h3>Админ-панель</h3>
            <p>Администратор видит все ответы и общую статистику по качеству обслуживания.</p>
        </article>
    </div>
</section>

<section class="container section-block split-block">
    <div>
        <span class="eyebrow">Зачем магазину анкета</span>
        <h2>Смысл предметной области</h2>
    </div>
    <p>
        Сеть магазинов у дома конкурирует удобством, ценой, свежестью товаров и скоростью обслуживания.
        Анкетирование помогает понять, что покупателям нравится, где есть проблемы и какие магазины требуют внимания управляющего.
    </p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
