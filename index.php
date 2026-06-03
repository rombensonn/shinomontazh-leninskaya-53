<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Europe/Moscow');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$business = [
    'name' => 'Шиномонтаж',
    'brand' => 'Шиномонтаж 53',
    'phone' => '+7 (926) 146-46-96',
    'phone_href' => '+79261464696',
    'address' => 'Ленинская ул., 53, микрорайон Западный, Домодедово',
    'short_address' => 'Ленинская, 53',
    'rating' => '4,8',
    'rating_value' => 4.8,
    'rating_count' => 31,
    'review_count' => 20,
    'hours' => 'Ежедневно 10:00-20:00',
    'map_url' => 'https://yandex.ru/maps/-/CPXUjK7n',
    'price_range' => '1800-6000 ₽',
];

$assets = [
    'hero' => 'assets/img/workshop-hero.jpg',
    'balancing' => 'assets/img/wheel-balancing.jpg',
    'moto' => 'assets/img/moto-tire.jpg',
];

$services = [
    [
        'name' => 'Переобуть все колеса',
        'price' => '1800-6000 ₽',
        'tag' => 'Сезонная замена',
        'text' => 'Комплектная замена шин с уточнением цены по радиусу и типу автомобиля до приезда.',
    ],
    [
        'name' => 'Балансировка',
        'price' => 'по расчету',
        'tag' => 'После замены',
        'text' => 'Нужна после сезонной замены и при вибрации колеса. Услуга указана в карточке.',
    ],
    [
        'name' => 'Ремонт проколов',
        'price' => 'от 1000 ₽',
        'tag' => 'Срочный ремонт',
        'text' => 'Оперативный ремонт проколов и шиномонтажные работы по данным карточки бизнеса.',
    ],
    [
        'name' => 'Вулканизация',
        'price' => 'по расчету',
        'tag' => 'По повреждению',
        'text' => 'Стоимость зависит от повреждения шины. Услуга указана в карточке.',
    ],
    [
        'name' => 'Мотошиномонтаж',
        'price' => 'по расчету',
        'tag' => 'Мото',
        'text' => 'Мотошиномонтаж указан в карточке. В отзывах есть обращения с мотоциклом.',
    ],
    [
        'name' => 'Нестандартные колеса',
        'price' => 'по телефону',
        'tag' => 'Сложные задачи',
        'text' => 'В отзывах упоминают квадроцикл с бедлоками, низкий профиль и 20 диаметр.',
    ],
];

$prices = [
    ['service' => 'Переобуть все колеса', 'price' => '1800-6000 ₽', 'note' => 'общий диапазон из карточки'],
    ['service' => 'Легковые автомобили, R15', 'price' => '2200 ₽', 'note' => 'цена из карточки'],
    ['service' => 'Легковые автомобили, R16', 'price' => '2500 ₽', 'note' => 'цена из карточки'],
    ['service' => 'Джипы и кроссоверы, R18', 'price' => '3500 ₽', 'note' => 'цена из карточки'],
    ['service' => 'Ремонт проколов, шиномонтажные услуги', 'price' => '1000 ₽', 'note' => 'цена из карточки'],
];

$reviews = [
    [
        'author' => 'Вячеслав Яковлев',
        'date' => '22 января',
        'text' => 'Созвонился, договорились и все прошло четко без запинок. Обращался с шиномонтажом на квадроцикл, диски с бедлоками.',
    ],
    [
        'author' => 'Никита Тихомиров',
        'date' => '10 февраля',
        'text' => 'Быстрый качественный сервис по шиномонтажу, цены приятные.',
    ],
    [
        'author' => 'Павел Тришин',
        'date' => '4 ноября 2024',
        'text' => 'Оборудование новое, помещение чистое, ребята опытные. Работа через запись, приехал ко времени.',
    ],
    [
        'author' => 'Ольга Зимнухова',
        'date' => '17 октября 2024',
        'text' => 'Поменяли резину, отбалансировали колеса, выровняли давление, работа была выполнена отлично.',
    ],
    [
        'author' => 'URANDI4',
        'date' => '18 мая',
        'text' => 'Привозил переобуть резину на мотоцикле. После звонка за 20 минут исправили ошибку, ответственно подходят к работе.',
    ],
    [
        'author' => 'Максим Грибков',
        'date' => '1 мая',
        'text' => 'Низкий профиль, 20 диаметр, все отлично отбалансировано.',
    ],
];

$proofItems = [
    ['title' => 'Цена до визита', 'text' => 'Стоимость по известным позициям вынесена на сайт, детали подтверждаются по телефону.'],
    ['title' => 'Работа по записи', 'text' => 'Предварительная запись указана в карточке и подтверждается отзывами клиентов.'],
    ['title' => 'Сложные колеса', 'text' => 'В отзывах есть квадроцикл с бедлоками, мотоцикл, низкий профиль и 20 диаметр.'],
    ['title' => 'Ответственность', 'text' => 'Клиент писал, что после звонка ошибку по мотошине исправили за 20 минут.'],
];

$paymentMethods = ['картой', 'наличными', 'банковским переводом'];
$formErrors = [];
$formValues = [
    'name' => '',
    'phone' => '',
    'service' => '',
    'car' => '',
    'visit_time' => '',
    'comment' => '',
];
$success = isset($_GET['sent']) && $_GET['sent'] === '1';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function posted(string $key): string
{
    return trim((string)($_POST[$key] ?? ''));
}

function sendLeadEmail(array $lead): void
{
    $to = getenv('LEAD_EMAIL') ?: '';
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $subject = 'Новая заявка с сайта шиномонтажа';
    $body = "Новая заявка:\n\n"
        . "Имя: {$lead['name']}\n"
        . "Телефон: {$lead['phone']}\n"
        . "Услуга: {$lead['service']}\n"
        . "Авто/радиус: {$lead['car']}\n"
        . "Желаемое время: {$lead['visit_time']}\n"
        . "Комментарий: {$lead['comment']}\n"
        . "Дата: {$lead['created_at']}\n";

    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $headers = "Content-Type: text/plain; charset=UTF-8\r\nFrom: site@{$host}\r\n";
    @mail($to, $subject, $body, $headers);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && posted('form_name') === 'lead') {
    foreach ($formValues as $key => $value) {
        $formValues[$key] = posted($key);
    }

    $token = posted('csrf_token');
    $digits = preg_replace('/\D+/', '', $formValues['phone']);

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $formErrors[] = 'Обновите страницу и отправьте заявку еще раз.';
    }

    if (posted('company_site') !== '') {
        $formErrors[] = 'Заявка не прошла антиспам-проверку.';
    }

    if (strlen($formValues['name']) < 2) {
        $formErrors[] = 'Укажите имя, чтобы мастер мог к вам обратиться.';
    }

    if (strlen((string)$digits) < 10) {
        $formErrors[] = 'Укажите телефон для подтверждения записи.';
    }

    if ($formValues['service'] === '') {
        $formErrors[] = 'Выберите услугу, чтобы быстрее рассчитать стоимость.';
    }

    if (posted('agree') !== '1') {
        $formErrors[] = 'Подтвердите согласие на обратный звонок по заявке.';
    }

    if (!$formErrors) {
        $lead = [
            'created_at' => date('c'),
            'name' => $formValues['name'],
            'phone' => $formValues['phone'],
            'service' => $formValues['service'],
            'car' => $formValues['car'],
            'visit_time' => $formValues['visit_time'],
            'comment' => $formValues['comment'],
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ];

        $storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0775, true);
        }

        $leadFile = $storageDir . DIRECTORY_SEPARATOR . 'leads.csv';
        $isNewFile = !file_exists($leadFile);
        $handle = fopen($leadFile, 'ab');

        if (!$handle) {
            $formErrors[] = 'Не удалось сохранить заявку. Пожалуйста, позвоните по телефону.';
        } else {
            if (flock($handle, LOCK_EX)) {
                if ($isNewFile) {
                    fputcsv($handle, array_keys($lead), ';');
                }
                fputcsv($handle, array_values($lead), ';');
                fflush($handle);
                flock($handle, LOCK_UN);
            }
            fclose($handle);
            sendLeadEmail($lead);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: ' . strtok((string)$_SERVER['REQUEST_URI'], '?') . '?sent=1#lead');
            exit;
        }
    }
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'description' => 'Шиномонтаж в Домодедово: переобуть колеса, балансировка, ремонт проколов, вулканизация и мотошиномонтаж.',
    'telephone' => $business['phone'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Ленинская улица, 53',
        'addressLocality' => 'Домодедово',
        'addressRegion' => 'Московская область',
        'addressCountry' => 'RU',
    ],
    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '10:00',
            'closes' => '20:00',
        ],
    ],
    'image' => $assets['hero'],
    'priceRange' => $business['price_range'],
    'paymentAccepted' => implode(', ', $paymentMethods),
    'hasMap' => $business['map_url'],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $business['rating_value'],
        'ratingCount' => $business['rating_count'],
        'reviewCount' => $business['review_count'],
    ],
    'hasOfferCatalog' => [
        '@type' => 'OfferCatalog',
        'name' => 'Услуги шиномонтажа',
        'itemListElement' => array_map(static function (array $service): array {
            return [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service['name'],
                ],
            ];
        }, $services),
    ],
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Шиномонтаж на Ленинской, 53 в Домодедово - цены и запись</title>
    <meta name="description" content="Индустриальный шиномонтаж на Ленинской ул., 53 в Домодедово. Рейтинг 4,8, 31 оценка. Переобуть колеса, балансировка, ремонт проколов, вулканизация, мотошиномонтаж. Ежедневно 10:00-20:00.">
    <meta name="format-detection" content="telephone=no">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Шиномонтаж на Ленинской, 53">
    <meta property="og:description" content="Цены из карточки, услуги, отзывы и быстрая запись по телефону.">
    <meta property="og:image" content="<?= e($assets['hero']); ?>">
    <meta name="theme-color" content="#101113">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="<?= e($assets['hero']); ?>">
    <link rel="stylesheet" href="assets/css/styles.css?v=industrial-1">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?></script>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="site-header" data-header>
    <div class="container header-inner">
        <a class="brand" href="#top" aria-label="Шиномонтаж 53">
            <span class="brand-mark" aria-hidden="true">53</span>
            <span class="brand-copy">
                <span class="brand-title"><?= e($business['brand']); ?></span>
                <span class="brand-subtitle"><?= e($business['short_address']); ?></span>
            </span>
        </a>
        <nav class="nav" aria-label="Основная навигация">
            <a href="#services">Услуги</a>
            <a href="#prices">Цены</a>
            <a href="#reviews">Отзывы</a>
            <a href="#contacts">Контакты</a>
        </nav>
        <a class="header-phone" href="tel:<?= e($business['phone_href']); ?>"><?= e($business['phone']); ?></a>
    </div>
</header>

<main id="main">
    <section class="hero" id="top">
        <div class="hero-media" style="background-image: url('<?= e($assets['hero']); ?>');" aria-hidden="true"></div>
        <div class="container hero-shell">
            <div class="hero-copy">
                <p class="eyebrow">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span data-open-status><?= e($business['hours']); ?></span>
                </p>
                <h1>Шиномонтаж без догадок по цене и времени</h1>
                <p class="hero-lead">Переобуть комплект, отбалансировать колеса, закрыть прокол, сделать вулканизацию или мотошиномонтаж. Перед приездом уточняете радиус и задачу - мастер подтверждает стоимость.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="tel:<?= e($business['phone_href']); ?>">
                        <span>Позвонить сейчас</span>
                    </a>
                    <a class="btn btn-secondary" href="#lead">
                        <span>Записаться</span>
                    </a>
                    <a class="btn btn-ghost" href="<?= e($business['map_url']); ?>" target="_blank" rel="noopener">
                        <span>Маршрут</span>
                    </a>
                </div>
            </div>

            <dl class="hero-specs" aria-label="Ключевая информация">
                <div>
                    <dt><?= e($business['rating']); ?></dt>
                    <dd>рейтинг, <?= e((string)$business['rating_count']); ?> оценка</dd>
                </div>
                <div>
                    <dt><?= e($business['price_range']); ?></dt>
                    <dd>диапазон за комплект</dd>
                </div>
                <div>
                    <dt>10:00-20:00</dt>
                    <dd>каждый день</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="signal-band" aria-label="Что важно перед визитом">
        <div class="container signal-grid">
            <?php foreach ($proofItems as $item): ?>
                <article class="signal-card reveal-item">
                    <span aria-hidden="true"></span>
                    <h2><?= e($item['title']); ?></h2>
                    <p><?= e($item['text']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section service-section" id="services">
        <div class="container">
            <div class="section-kicker">Сервисная карта</div>
            <div class="section-head split-head">
                <h2>Услуги разложены по задачам, а не по сложным терминам</h2>
                <p>В каждой карточке есть цена или причина, почему стоимость нужно уточнить. Это снижает риск переплаты и лишних поездок.</p>
            </div>

            <div class="service-layout">
                <article class="image-panel image-panel-large reveal-item">
                    <img src="<?= e($assets['balancing']); ?>" alt="Балансировка колеса в шиномонтажной мастерской" loading="lazy">
                    <div>
                        <p>Балансировка и точная посадка</p>
                        <span>Клиенты отмечают балансировку, давление и работу с низким профилем.</span>
                    </div>
                </article>

                <div class="service-grid">
                    <?php foreach ($services as $service): ?>
                        <article class="service-card reveal-item">
                            <div class="service-card-top">
                                <span><?= e($service['tag']); ?></span>
                                <strong><?= e($service['price']); ?></strong>
                            </div>
                            <h3><?= e($service['name']); ?></h3>
                            <p><?= e($service['text']); ?></p>
                            <button class="card-action" type="button" data-service="<?= e($service['name']); ?>">Выбрать</button>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section price-section" id="prices">
        <div class="container price-grid">
            <div class="price-copy reveal-item">
                <div class="section-kicker">Прайс без тумана</div>
                <h2>Цены из карточки вынесены на первый план</h2>
                <p>Итоговая стоимость может зависеть от радиуса, типа автомобиля, состояния колес и дополнительных работ. Чтобы не гадать, подтвердите цену до приезда.</p>
                <div class="price-callout">
                    <strong><?= e($business['phone']); ?></strong>
                    <span>быстрее всего уточнить по телефону</span>
                </div>
            </div>

            <div class="price-board reveal-item">
                <table class="price-table">
                    <caption>Прайс по данным карточки</caption>
                    <thead>
                    <tr>
                        <th scope="col">Услуга</th>
                        <th scope="col">Цена</th>
                        <th scope="col">Основание</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($prices as $item): ?>
                        <tr>
                            <td><?= e($item['service']); ?></td>
                            <td><?= e($item['price']); ?></td>
                            <td><?= e($item['note']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="section process-section">
        <div class="container process-shell">
            <div class="section-kicker">Как проходит визит</div>
            <div class="process-grid">
                <div class="process-title reveal-item">
                    <h2>Запись держит время под контролем</h2>
                    <p>Предварительная запись указана в карточке, а в отзывах клиенты пишут, что договорились и приехали ко времени.</p>
                </div>
                <ol class="steps">
                    <li class="reveal-item">
                        <span>01</span>
                        <div>
                            <h3>Сообщаете задачу</h3>
                            <p>Услуга, радиус колес, тип автомобиля и удобное время.</p>
                        </div>
                    </li>
                    <li class="reveal-item">
                        <span>02</span>
                        <div>
                            <h3>Подтверждаете цену</h3>
                            <p>Мастер уточняет детали до приезда, чтобы не было сюрпризов.</p>
                        </div>
                    </li>
                    <li class="reveal-item">
                        <span>03</span>
                        <div>
                            <h3>Приезжаете на Ленинскую, 53</h3>
                            <p><?= e($business['address']); ?>.</p>
                        </div>
                    </li>
                    <li class="reveal-item">
                        <span>04</span>
                        <div>
                            <h3>Получаете работу и оплачиваете</h3>
                            <p>Оплата картой, наличными или банковским переводом.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section proof-section">
        <div class="container proof-layout">
            <article class="image-panel reveal-item">
                <img src="<?= e($assets['moto']); ?>" alt="Мотошиномонтаж и инструменты для ремонта шин" loading="lazy">
                <div>
                    <p>Мото, низкий профиль, сложные диски</p>
                    <span>Факты из отзывов помогают понять, что сервис берется не только за стандартные задачи.</span>
                </div>
            </article>
            <div class="proof-copy reveal-item">
                <div class="section-kicker">Доверие через факты</div>
                <h2>Отзывы говорят о скорости, цене и отношении к ошибкам</h2>
                <p>Важный сигнал качества не только в словах «быстро» и «качественно». Клиенты отдельно отмечают запись, опыт, оборудование, работу с нестандартными колесами и готовность исправить проблему.</p>
                <div class="proof-meter" aria-label="Рейтинг на Яндекс.Картах">
                    <strong><?= e($business['rating']); ?></strong>
                    <span><?= e((string)$business['rating_count']); ?> оценка и <?= e((string)$business['review_count']); ?> отзывов</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section review-section" id="reviews">
        <div class="container">
            <div class="section-kicker">Голоса клиентов</div>
            <div class="section-head split-head">
                <h2>Короткие фрагменты отзывов, которые закрывают сомнения</h2>
                <p>Отзывы взяты из данных карточки. Они показывают, как люди описывают реальный опыт: скорость, качество, цену, запись и сложные колеса.</p>
            </div>
            <div class="reviews-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card reveal-item">
                        <p><?= e($review['text']); ?></p>
                        <footer>
                            <strong><?= e($review['author']); ?></strong>
                            <span><?= e($review['date']); ?></span>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="center-action">
                <a class="btn btn-secondary" href="<?= e($business['map_url']); ?>" target="_blank" rel="noopener">Смотреть карточку на Яндекс.Картах</a>
            </div>
        </div>
    </section>

    <section class="section lead-section" id="lead">
        <div class="container lead-grid">
            <div class="lead-copy reveal-item">
                <div class="section-kicker">Запись</div>
                <h2>Оставьте задачу, мастер подтвердит цену и время</h2>
                <p>Самый быстрый путь - звонок. Форма нужна, если удобнее описать задачу без разговора прямо сейчас.</p>
                <div class="contact-strip">
                    <a class="phone-big" href="tel:<?= e($business['phone_href']); ?>"><?= e($business['phone']); ?></a>
                    <span><?= e($business['hours']); ?></span>
                </div>
            </div>

            <form class="lead-form reveal-item" method="post" action="#lead" novalidate>
                <input type="hidden" name="form_name" value="lead">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']); ?>">
                <div class="hp" aria-hidden="true">
                    <label>Сайт компании <input type="text" name="company_site" tabindex="-1" autocomplete="off"></label>
                </div>

                <?php if ($success): ?>
                    <div class="notice notice-success" role="status">Заявка сохранена. Мастер свяжется с вами для подтверждения времени и стоимости.</div>
                <?php endif; ?>

                <?php if ($formErrors): ?>
                    <div class="notice notice-error" role="alert">
                        <strong>Проверьте заявку:</strong>
                        <ul>
                            <?php foreach ($formErrors as $error): ?>
                                <li><?= e($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <label>
                    <span>Имя</span>
                    <input type="text" name="name" autocomplete="name" value="<?= e($formValues['name']); ?>" required>
                </label>
                <label>
                    <span>Телефон</span>
                    <input type="tel" name="phone" autocomplete="tel" inputmode="tel" placeholder="+7 ___ ___-__-__" value="<?= e($formValues['phone']); ?>" required>
                </label>
                <label>
                    <span>Услуга</span>
                    <select name="service" required>
                        <option value="">Выберите услугу</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= e($service['name']); ?>" <?= $formValues['service'] === $service['name'] ? 'selected' : ''; ?>><?= e($service['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <span>Авто и радиус колес</span>
                    <input type="text" name="car" placeholder="Например: легковой, R16" value="<?= e($formValues['car']); ?>">
                </label>
                <label>
                    <span>Когда удобно</span>
                    <input type="text" name="visit_time" placeholder="Сегодня после 17:00" value="<?= e($formValues['visit_time']); ?>">
                </label>
                <label>
                    <span>Комментарий</span>
                    <textarea name="comment" rows="4" placeholder="Например: прокол, нужна балансировка, мото"><?= e($formValues['comment']); ?></textarea>
                </label>
                <label class="checkbox">
                    <input type="checkbox" name="agree" value="1" required>
                    <span>Согласен на обратный звонок по заявке.</span>
                </label>
                <button class="btn btn-primary btn-full" type="submit">Отправить заявку</button>
            </form>
        </div>
    </section>

    <section class="section contact-section" id="contacts">
        <div class="container contact-grid">
            <div class="contact-copy reveal-item">
                <div class="section-kicker">Контакты</div>
                <h2>Ленинская, 53. Ежедневно до 20:00</h2>
                <dl class="contact-list">
                    <div>
                        <dt>Телефон</dt>
                        <dd><a href="tel:<?= e($business['phone_href']); ?>"><?= e($business['phone']); ?></a></dd>
                    </div>
                    <div>
                        <dt>Адрес</dt>
                        <dd><?= e($business['address']); ?></dd>
                    </div>
                    <div>
                        <dt>Режим работы</dt>
                        <dd><?= e($business['hours']); ?></dd>
                    </div>
                    <div>
                        <dt>Оплата</dt>
                        <dd><?= e(implode(', ', $paymentMethods)); ?></dd>
                    </div>
                </dl>
            </div>
            <div class="map-panel reveal-item">
                <p>Яндекс.Карты</p>
                <h3>Построить маршрут до сервиса</h3>
                <a class="btn btn-primary" href="<?= e($business['map_url']); ?>" target="_blank" rel="noopener">Открыть карту</a>
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container faq-shell">
            <div class="section-kicker">Перед визитом</div>
            <h2>Короткие ответы</h2>
            <div class="faq-list">
                <details>
                    <summary>Сколько стоит переобуть все колеса?</summary>
                    <p>В карточке указан диапазон 1800-6000 ₽. Отдельно указаны R15 легковой - 2200 ₽, R16 легковой - 2500 ₽, R18 джипы и кроссоверы - 3500 ₽.</p>
                </details>
                <details>
                    <summary>Можно ли записаться заранее?</summary>
                    <p>Да. Предварительная запись указана в особенностях, а отзывы подтверждают, что можно договориться и приехать ко времени.</p>
                </details>
                <details>
                    <summary>Есть ли мотошиномонтаж?</summary>
                    <p>Да, мотошиномонтаж указан в карточке. В отзывах есть обращения с мотоциклом.</p>
                </details>
                <details>
                    <summary>Как можно оплатить?</summary>
                    <p>В карточке указана оплата картой, наличными и банковским переводом.</p>
                </details>
                <details>
                    <summary>Есть ли гарантия?</summary>
                    <p>Гарантия указана в карточке. Условия по конкретной работе лучше уточнить до начала ремонта.</p>
                </details>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>© <?= date('Y'); ?> <?= e($business['brand']); ?>, <?= e($business['short_address']); ?></p>
        <a href="<?= e($business['map_url']); ?>" target="_blank" rel="noopener">Карточка на Яндекс.Картах</a>
    </div>
</footer>

<div class="mobile-cta" aria-label="Быстрые действия">
    <a href="tel:<?= e($business['phone_href']); ?>">Позвонить</a>
    <a href="#lead">Записаться</a>
    <a href="<?= e($business['map_url']); ?>" target="_blank" rel="noopener">Маршрут</a>
</div>

<script src="assets/js/main.js?v=industrial-1" defer></script>
</body>
</html>
