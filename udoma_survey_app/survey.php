<?php
$pageTitle = 'Анкета покупателя — «У дома»';
$currentPage = 'survey';
require_once __DIR__ . '/includes/functions.php';
require_auth();
$user = current_user();

$errors = [];
$success = false;

function post_value(string $key, string $default = ''): string
{
    return trim((string)($_POST[$key] ?? $default));
}

function rating_value(string $key): int
{
    return (int)($_POST[$key] ?? 0);
}

function render_rating_group(string $name): string
{
    return str_replace('__NAME__', $name, rating_options());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $storeAddress = post_value('store_address');
    $visitFrequency = post_value('visit_frequency');
    $mainReason = post_value('main_reason');
    $favoriteDepartment = post_value('favorite_department');
    $comment = post_value('comment');

    $assortmentRating = rating_value('assortment_rating');
    $priceRating = rating_value('price_rating');
    $staffRating = rating_value('staff_rating');
    $cleanlinessRating = rating_value('cleanliness_rating');
    $speedRating = rating_value('speed_rating');
    $wouldRecommend = rating_value('would_recommend');

    if ($storeAddress === '') {
        $errors[] = 'Укажите адрес или название магазина.';
    }

    if ($visitFrequency === '' || $mainReason === '' || $favoriteDepartment === '') {
        $errors[] = 'Заполните все поля с выбором варианта.';
    }

    foreach ([
        'ассортимент' => $assortmentRating,
        'цены' => $priceRating,
        'персонал' => $staffRating,
        'чистота' => $cleanlinessRating,
        'скорость обслуживания' => $speedRating,
        'рекомендация магазина' => $wouldRecommend,
    ] as $label => $rating) {
        if ($rating < 1 || $rating > 5) {
            $errors[] = 'Поставьте оценку за ' . $label . ' от 1 до 5.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO survey_responses
            (user_id, store_address, visit_frequency, main_reason, assortment_rating, price_rating, staff_rating, cleanliness_rating, speed_rating, favorite_department, would_recommend, comment)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $user['id'],
            $storeAddress,
            $visitFrequency,
            $mainReason,
            $assortmentRating,
            $priceRating,
            $staffRating,
            $cleanlinessRating,
            $speedRating,
            $favoriteDepartment,
            $wouldRecommend,
            $comment,
        ]);

        $success = true;
        $_POST = [];
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container page-head">
    <span class="eyebrow">Опрос покупателей</span>
    <h1>Анкета качества магазина</h1>
    <p>Оцените магазин «У дома». Ответы сохранятся в базе данных и появятся в личном кабинете.</p>
</section>

<section class="container survey-layout">
    <form class="survey-form glass-card" method="post">
        <?php if ($success): ?>
            <div class="alert alert-success">Анкета сохранена. Спасибо за обратную связь!</div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?= e($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-grid two">
            <label>
                Адрес магазина
                <input type="text" name="store_address" value="<?= e(post_value('store_address')) ?>" placeholder="Например, ул. Пушкина, 12" required>
            </label>
            <label>
                Как часто вы посещаете магазин?
                <select name="visit_frequency" required>
                    <option value="">Выберите вариант</option>
                    <?php foreach (['Каждый день', 'Несколько раз в неделю', 'Раз в неделю', 'Редко'] as $option): ?>
                        <option value="<?= e($option) ?>" <?= post_value('visit_frequency') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="form-grid two">
            <label>
                Основная причина посещения
                <select name="main_reason" required>
                    <option value="">Выберите вариант</option>
                    <?php foreach (['Близко к дому', 'Хорошие цены', 'Свежие продукты', 'Привычный магазин', 'Быстро купить нужное'] as $option): ?>
                        <option value="<?= e($option) ?>" <?= post_value('main_reason') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Любимый отдел
                <select name="favorite_department" required>
                    <option value="">Выберите вариант</option>
                    <?php foreach (['Молочные продукты', 'Хлеб и выпечка', 'Овощи и фрукты', 'Мясо и полуфабрикаты', 'Напитки', 'Товары для дома'] as $option): ?>
                        <option value="<?= e($option) ?>" <?= post_value('favorite_department') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="rating-list">
            <div class="rating-row">
                <div><strong>Ассортимент</strong><span>Насколько легко найти нужные товары?</span></div>
                <div class="rating-group"><?= render_rating_group('assortment_rating') ?></div>
            </div>
            <div class="rating-row">
                <div><strong>Цены</strong><span>Насколько цены соответствуют ожиданиям?</span></div>
                <div class="rating-group"><?= render_rating_group('price_rating') ?></div>
            </div>
            <div class="rating-row">
                <div><strong>Персонал</strong><span>Оцените вежливость и готовность помочь.</span></div>
                <div class="rating-group"><?= render_rating_group('staff_rating') ?></div>
            </div>
            <div class="rating-row">
                <div><strong>Чистота</strong><span>Насколько чисто в торговом зале?</span></div>
                <div class="rating-group"><?= render_rating_group('cleanliness_rating') ?></div>
            </div>
            <div class="rating-row">
                <div><strong>Скорость обслуживания</strong><span>Оцените кассу и очереди.</span></div>
                <div class="rating-group"><?= render_rating_group('speed_rating') ?></div>
            </div>
            <div class="rating-row accent-row">
                <div><strong>Порекомендовали бы магазин?</strong><span>1 — точно нет, 5 — точно да.</span></div>
                <div class="rating-group"><?= render_rating_group('would_recommend') ?></div>
            </div>
        </div>

        <label>
            Комментарий
            <textarea name="comment" rows="5" placeholder="Что стоит улучшить? Что понравилось?"><?= e(post_value('comment')) ?></textarea>
        </label>

        <button class="btn btn-primary full" type="submit">Отправить анкету</button>
    </form>

    <aside class="tips-card glass-card">
        <h2>Шкала оценок</h2>
        <ul>
            <li><strong>1</strong> — очень плохо</li>
            <li><strong>2</strong> — скорее плохо</li>
            <li><strong>3</strong> — нормально</li>
            <li><strong>4</strong> — хорошо</li>
            <li><strong>5</strong> — отлично</li>
        </ul>
        <p>Эта страница демонстрирует работу формы, проверку данных и запись ответа в MySQL.</p>
    </aside>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
