<?php
$pageTitle = 'Личный кабинет — «У дома»';
$currentPage = 'account';
require_once __DIR__ . '/includes/functions.php';
require_auth();
$user = current_user();

$stmt = db()->prepare('SELECT * FROM survey_responses WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$responses = $stmt->fetchAll();

$count = count($responses);

// В личном кабинете считаются два разных показателя.
// 1. Средняя оценка качества — среднее по пяти вопросам анкеты: ассортимент, цены, персонал, чистота и скорость.
// 2. Средняя рекомендация — отдельный вопрос «Готовы ли вы рекомендовать магазин?».
$avgQuality = null;
$avgRecommend = null;

if ($count > 0) {
    $qualitySum = 0;
    $recommendSum = 0;

    foreach ($responses as $item) {
        $qualitySum += ($item['assortment_rating'] + $item['price_rating'] + $item['staff_rating'] + $item['cleanliness_rating'] + $item['speed_rating']) / 5;
        $recommendSum += $item['would_recommend'];
    }

    $avgQuality = round($qualitySum / $count, 1);
    $avgRecommend = round($recommendSum / $count, 1);
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container page-head account-head">
    <div>
        <span class="eyebrow">Профиль покупателя</span>
        <h1>Личный кабинет</h1>
        <p>Здесь отображаются данные пользователя и история заполненных анкет.</p>
    </div>
    <a class="btn btn-primary" href="survey.php">Заполнить новую анкету</a>
</section>

<section class="container dashboard-grid">
    <article class="profile-card glass-card">
        <div class="avatar"><?= e(mb_substr($user['name'], 0, 1)) ?></div>
        <h2><?= e($user['name']) ?></h2>
        <p><?= e($user['email']) ?></p>
        <span class="role-badge"><?= $user['role'] === 'admin' ? 'Администратор' : 'Покупатель' ?></span>
        <div class="profile-meta">
            <span>Дата регистрации</span>
            <strong><?= e(date('d.m.Y', strtotime($user['created_at']))) ?></strong>
        </div>
    </article>

    <article class="stat-card glass-card">
        <span>Анкет заполнено</span>
        <strong><?= $count ?></strong>
        <p>Количество ответов, сохранённых за этим пользователем.</p>
    </article>

    <article class="stat-card glass-card">
        <span>Средняя оценка качества</span>
        <strong><?= $avgQuality !== null ? e((string)$avgQuality) : '—' ?></strong>
        <p>Среднее по ассортименту, ценам, персоналу, чистоте и скорости.</p>
    </article>

    <article class="stat-card glass-card">
        <span>Средняя рекомендация</span>
        <strong><?= $avgRecommend !== null ? e((string)$avgRecommend) : '—' ?></strong>
        <p>Средняя готовность рекомендовать магазин знакомым.</p>
    </article>
</section>

<section class="container section-block">
    <div class="section-heading">
        <span class="eyebrow">История</span>
        <h2>Мои анкеты</h2>
    </div>

    <?php if (!$responses): ?>
        <div class="empty-card glass-card">
            <h3>Пока нет ответов</h3>
            <p>Заполните первую анкету — она сразу появится здесь.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap glass-card">
            <table>
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Магазин</th>
                        <th>Частота</th>
                        <th>Средняя оценка</th>
                        <th>Рекомендация</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($responses as $response): ?>
                        <?php $rowAvg = round(($response['assortment_rating'] + $response['price_rating'] + $response['staff_rating'] + $response['cleanliness_rating'] + $response['speed_rating']) / 5, 1); ?>
                        <tr>
                            <td><?= e(date('d.m.Y H:i', strtotime($response['created_at']))) ?></td>
                            <td><?= e($response['store_address']) ?></td>
                            <td><?= e($response['visit_frequency']) ?></td>
                            <td><?= e((string)$rowAvg) ?></td>
                            <td><?= e((string)$response['would_recommend']) ?>/5</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
