<?php
$pageTitle = 'Админ-панель — «У дома»';
$currentPage = 'admin';
require_once __DIR__ . '/includes/functions.php';
require_admin();

$totalUsers = (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalResponses = (int)db()->query('SELECT COUNT(*) FROM survey_responses')->fetchColumn();
$avgStats = db()->query(
    'SELECT
        ROUND(AVG(assortment_rating), 1) AS assortment,
        ROUND(AVG(price_rating), 1) AS price,
        ROUND(AVG(staff_rating), 1) AS staff,
        ROUND(AVG(cleanliness_rating), 1) AS cleanliness,
        ROUND(AVG(speed_rating), 1) AS speed,
        ROUND(AVG(would_recommend), 1) AS recommend
     FROM survey_responses'
)->fetch() ?: [];

$stmt = db()->query(
    'SELECT sr.*, u.name, u.email
     FROM survey_responses sr
     LEFT JOIN users u ON u.id = sr.user_id
     ORDER BY sr.created_at DESC
     LIMIT 50'
);
$responses = $stmt->fetchAll();

$departmentStmt = db()->query(
    'SELECT favorite_department, COUNT(*) AS total
     FROM survey_responses
     GROUP BY favorite_department
     ORDER BY total DESC'
);
$departments = $departmentStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="container page-head account-head">
    <div>
        <span class="eyebrow">Панель администратора</span>
        <h1>Статистика ответов</h1>
        <p>Здесь можно посмотреть все анкеты, средние оценки и популярные отделы магазина.</p>
    </div>
</section>

<section class="container dashboard-grid admin-stats">
    <article class="stat-card glass-card">
        <span>Пользователей</span>
        <strong><?= $totalUsers ?></strong>
        <p>Зарегистрированные покупатели.</p>
    </article>
    <article class="stat-card glass-card">
        <span>Ответов</span>
        <strong><?= $totalResponses ?></strong>
        <p>Всего анкет в базе данных.</p>
    </article>
    <article class="stat-card glass-card">
        <span>Рекомендация</span>
        <strong><?= e((string)($avgStats['recommend'] ?? '—')) ?></strong>
        <p>Средняя готовность рекомендовать магазин.</p>
    </article>
</section>

<section class="container section-block">
    <div class="section-heading">
        <span class="eyebrow">Средние оценки</span>
        <h2>Качество работы магазинов</h2>
    </div>
    <div class="metric-grid">
        <?php foreach ([
            'Ассортимент' => $avgStats['assortment'] ?? '—',
            'Цены' => $avgStats['price'] ?? '—',
            'Персонал' => $avgStats['staff'] ?? '—',
            'Чистота' => $avgStats['cleanliness'] ?? '—',
            'Скорость' => $avgStats['speed'] ?? '—',
        ] as $name => $value): ?>
            <div class="metric-card glass-card">
                <span><?= e($name) ?></span>
                <strong><?= e((string)$value) ?></strong>
                <div class="meter"><i style="width: <?= is_numeric($value) ? (float)$value * 20 : 0 ?>%"></i></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section-block split-admin">
    <div>
        <div class="section-heading">
            <span class="eyebrow">Популярность</span>
            <h2>Любимые отделы</h2>
        </div>
        <div class="department-list glass-card">
            <?php if (!$departments): ?>
                <p>Пока нет данных.</p>
            <?php endif; ?>
            <?php foreach ($departments as $department): ?>
                <div class="department-row">
                    <span><?= e($department['favorite_department']) ?></span>
                    <strong><?= (int)$department['total'] ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div>
        <div class="section-heading">
            <span class="eyebrow">Последние записи</span>
            <h2>Ответы покупателей</h2>
        </div>
        <div class="table-wrap glass-card">
            <table>
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Покупатель</th>
                        <th>Магазин</th>
                        <th>Причина</th>
                        <th>Рек.</th>
                        <th>Комментарий</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$responses): ?>
                        <tr><td colspan="6">Ответов пока нет.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($responses as $response): ?>
                        <tr>
                            <td><?= e(date('d.m.Y H:i', strtotime($response['created_at']))) ?></td>
                            <td><?= e($response['name'] ?: 'Гость') ?></td>
                            <td><?= e($response['store_address']) ?></td>
                            <td><?= e($response['main_reason']) ?></td>
                            <td><?= (int)$response['would_recommend'] ?>/5</td>
                            <td><?= e(mb_strimwidth($response['comment'] ?: '—', 0, 70, '...')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
