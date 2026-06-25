<?php

declare(strict_types=1);

session_start();

$flash = $_SESSION['form_flash'] ?? null;
unset($_SESSION['form_flash']);

$old = is_array($flash['old'] ?? null) ? $flash['old'] : [];
$errors = is_array($flash['errors'] ?? null) ? $flash['errors'] : [];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function old_value(array $old, string $key): string
{
    return e((string)($old[$key] ?? ''));
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$canonical = $scheme . '://' . $host . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');

$businessName = 'Стартеры, генераторы-диагностика, ремонт';
$phoneHuman = '+7 (980) 003-47-96';
$phoneHref = '+79800034796';
$address = 'Московская область, Лосино-Петровский, ул. Кирова, 6А';
$mapUrl = 'https://yandex.ru/maps/-/CTQorL5C';

$services = [
    [
        'title' => 'Диагностика стартера и генератора',
        'for' => 'Когда авто не заводится, стартер щелкает, заряд АКБ пропадает или на панели горит индикатор батареи.',
        'what' => 'Проверяем узел, питание, контакты и характер неисправности, чтобы не менять рабочие детали вслепую.',
        'why' => 'Специализация именно на стартерах и генераторах помогает быстро отделить проблему узла от проводки или аккумулятора.',
    ],
    [
        'title' => 'Ремонт стартера',
        'for' => 'Для машин, где стартер крутит тяжело, срабатывает через раз, шумит или совсем не реагирует на запуск.',
        'what' => 'Разбираем узел, оцениваем износ, меняем неисправные элементы и проверяем работу после сборки.',
        'why' => 'Работаем с легковыми отечественными и импортными автомобилями, удобно обратиться рядом в Лосино-Петровском.',
    ],
    [
        'title' => 'Ремонт генератора',
        'for' => 'Если аккумулятор быстро садится, фары мерцают, появился свист, запах перегрева или нестабильная зарядка.',
        'what' => 'Проверяем генератор на оборудовании, определяем причину просадки или перезаряда и согласуем ремонт после диагностики.',
        'why' => 'На месте есть оборудование для проверки узлов, а график ежедневно до 21:00 удобен для обращения после работы.',
    ],
    [
        'title' => 'Снятие и установка узлов',
        'for' => 'Когда нужно снять стартер или генератор для проверки, ремонта или обратной установки после восстановления.',
        'what' => 'Аккуратно демонтируем узел, проводим диагностику и возвращаем его на автомобиль после ремонта.',
        'why' => 'Один адрес для диагностики и работ с узлом экономит время и снижает риск лишних поездок.',
    ],
    [
        'title' => 'Замена изношенных элементов',
        'for' => 'Подходит при износе щеток, втулок, подшипников, контактов и других элементов стартера или генератора.',
        'what' => 'Меняем только то, что подтверждено диагностикой, и заранее объясняем, какие работы действительно нужны.',
        'why' => 'Стоимость формируется после осмотра, без неподтвержденных обещаний и универсальных цен для разных авто.',
    ],
    [
        'title' => 'Профилактика и проверка перед поездкой',
        'for' => 'Для авто с возрастом, после покупки с пробегом или перед дальней поездкой, когда запуск и заряд должны быть надежными.',
        'what' => 'Проверяем состояние узлов, признаки износа и даем понятную рекомендацию: ездить дальше, обслужить или ремонтировать.',
        'why' => 'Сервис находится в городе, работает каждый день и принимает легковые отечественные и импортные автомобили.',
    ],
];

$schema = [
    '@context' => 'https://schema.org',
    '@type' => ['AutoRepair', 'LocalBusiness'],
    'name' => $businessName,
    'description' => 'Диагностика и ремонт стартеров и генераторов в Лосино-Петровском. Ежедневно с 09:00 до 21:00.',
    'telephone' => $phoneHuman,
    'url' => $canonical,
    'image' => $scheme . '://' . $host . '/images/photo-3.jpg',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'ул. Кирова, 6А',
        'addressLocality' => 'Лосино-Петровский',
        'addressRegion' => 'Московская область',
        'postalCode' => '141150',
        'addressCountry' => 'RU',
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'opens' => '09:00',
        'closes' => '21:00',
    ]],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.1',
        'ratingCount' => '5',
    ],
    'areaServed' => 'Лосино-Петровский',
    'makesOffer' => array_map(static fn(array $service): array => [
        '@type' => 'Offer',
        'name' => $service['title'],
        'description' => $service['what'],
    ], $services),
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ремонт стартеров и генераторов в Лосино-Петровском - диагностика сегодня</title>
    <meta name="description" content="Диагностика и ремонт стартеров и генераторов в Лосино-Петровском, ул. Кирова, 6А. Ежедневно 09:00-21:00. Телефон <?= e($phoneHuman) ?>.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Ремонт стартеров и генераторов в Лосино-Петровском">
    <meta property="og:description" content="Диагностика сегодня, ремонт после проверки, ежедневно 09:00-21:00. Ул. Кирова, 6А.">
    <meta property="og:image" content="./images/photo-3.jpg">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta name="theme-color" content="#116D6E">
    <link rel="preload" as="image" href="./images/photo-3.webp" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/styles.css">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
</head>
<body>
    <div class="top-strip">Ежедневно 09:00-21:00 · Лосино-Петровский · Диагностика стартеров и генераторов</div>
    <header class="site-header">
        <a class="brand" href="#top" aria-label="На первый экран">
            <span class="brand-mark">12V</span>
            <span>
                <strong>Стартеры и генераторы</strong>
                <small>диагностика, ремонт</small>
            </span>
        </a>
        <nav class="nav" aria-label="Основная навигация">
            <a href="#services">Услуги</a>
            <a href="#symptoms">Симптомы</a>
            <a href="#process">Этапы</a>
            <a href="#contacts">Контакты</a>
        </nav>
        <div class="header-actions">
            <a class="phone-link" href="tel:<?= e($phoneHref) ?>"><?= e($phoneHuman) ?></a>
            <a class="button button--small" href="#request">Оставить заявку</a>
        </div>
    </header>

    <main id="top">
        <section class="hero section-dark" data-motion="hero">
            <div class="hero-content">
                <p class="eyebrow">Лосино-Петровский · ул. Кирова, 6А</p>
                <h1>Диагностика стартеров и генераторов сегодня</h1>
                <p class="hero-lead">Проверим причину плохого запуска, пропавшей зарядки или шума узла. Работаем с легковыми отечественными и импортными автомобилями ежедневно с 09:00 до 21:00.</p>
                <div class="hero-actions">
                    <a class="button" href="#request">Оставить заявку</a>
                    <a class="button button--ghost" href="tel:<?= e($phoneHref) ?>">Позвонить</a>
                </div>
                <dl class="hero-facts" aria-label="Ключевые факты">
                    <div>
                        <dt>График</dt>
                        <dd>09:00-21:00, каждый день</dd>
                    </div>
                    <div>
                        <dt>Рейтинг</dt>
                        <dd>4,1 на Яндекс Картах</dd>
                    </div>
                    <div>
                        <dt>Авто</dt>
                        <dd>отечественные и импортные</dd>
                    </div>
                </dl>
            </div>
            <div class="hero-media" aria-label="Оборудование для диагностики генераторов">
                <picture>
                    <source srcset="./images/photo-3.avif" type="image/avif">
                    <source srcset="./images/photo-3.webp" type="image/webp">
                    <img src="./images/photo-3.jpg" width="600" height="600" alt="Диагностика генератора на оборудовании в Лосино-Петровском">
                </picture>
                <div class="media-note">
                    <strong>Проверка на месте</strong>
                    <span>диагностика перед ремонтом</span>
                </div>
            </div>
        </section>

        <section class="services" id="services" data-motion="section">
            <div class="section-heading">
                <p class="eyebrow">Услуги</p>
                <h2>Что можно сделать по стартеру или генератору</h2>
                <p>Вторым блоком сразу показываем работы, чтобы водитель быстро понял, подходит ли сервис под его проблему.</p>
            </div>
            <div class="service-grid">
                <?php foreach ($services as $index => $service): ?>
                    <article class="service-card" data-motion="card">
                        <span class="service-number"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h3><?= e($service['title']) ?></h3>
                        <p><strong>Когда нужно:</strong> <?= e($service['for']) ?></p>
                        <p><strong>Что делаем:</strong> <?= e($service['what']) ?></p>
                        <p><strong>Почему здесь:</strong> <?= e($service['why']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="symptoms-showcase" id="symptoms" data-motion="section">
            <div class="symptoms-heading">
                <p class="eyebrow">Когда обращаться</p>
                <h2>Пять сигналов, что узел просит диагностику</h2>
                <p>Если запуск стал нестабильным или пропала зарядка, лучше проверить стартер и генератор до того, как машина встанет в самый неудобный момент.</p>
            </div>
            <div class="symptoms-board">
                <div class="symptom-list" aria-label="Признаки неисправности стартера или генератора">
                    <article data-motion="card">
                        <span>01</span>
                        <p>Стартер щелкает, но двигатель не запускается.</p>
                    </article>
                    <article data-motion="card">
                        <span>02</span>
                        <p>Запуск стал тяжелым, медленным или с посторонним шумом.</p>
                    </article>
                    <article data-motion="card">
                        <span>03</span>
                        <p>Горит значок аккумулятора или заряд пропадает на ходу.</p>
                    </article>
                    <article data-motion="card">
                        <span>04</span>
                        <p>Фары мерцают, появился свист или запах перегрева.</p>
                    </article>
                    <article data-motion="card">
                        <span>05</span>
                        <p>После стоянки аккумулятор быстро садится.</p>
                    </article>
                </div>
                <div class="symptoms-visual">
                    <picture class="symptoms-photo symptoms-photo--main">
                        <source srcset="./images/photo-4.avif" type="image/avif">
                        <source srcset="./images/photo-4.webp" type="image/webp">
                        <img src="./images/photo-4.jpg" loading="lazy" width="800" height="600" alt="Ремонт генератора легкового автомобиля в мастерской">
                    </picture>
                    <picture class="symptoms-photo symptoms-photo--side">
                        <source srcset="./images/photo-2.avif" type="image/avif">
                        <source srcset="./images/photo-2.webp" type="image/webp">
                        <img src="./images/photo-2.jpg" loading="lazy" width="640" height="426" alt="Стартеры и генераторы для диагностики и ремонта">
                    </picture>
                    <div class="diagnostic-card" data-motion="card">
                        <strong>Не уверены в причине?</strong>
                        <span>Начните с диагностики, а ремонт согласуйте после проверки.</span>
                        <a href="#request">Описать проблему</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="process section-muted" id="process" data-motion="section">
            <div class="section-heading">
                <p class="eyebrow">Как проходит работа</p>
                <h2>Понятный путь от симптома до решения</h2>
            </div>
            <div class="steps">
                <article data-motion="card">
                    <span>1</span>
                    <h3>Заявка или звонок</h3>
                    <p>Вы описываете проблему: не заводится, нет зарядки, шум, свист или ошибка по аккумулятору.</p>
                </article>
                <article data-motion="card">
                    <span>2</span>
                    <h3>Диагностика</h3>
                    <p>Мастер проверяет узел и объясняет, где причина: стартер, генератор, контакты, питание или износ деталей.</p>
                </article>
                <article data-motion="card">
                    <span>3</span>
                    <h3>Согласование ремонта</h3>
                    <p>Стоимость и состав работ обсуждаются после проверки, без неподтвержденных универсальных цен.</p>
                </article>
                <article data-motion="card">
                    <span>4</span>
                    <h3>Проверка результата</h3>
                    <p>После ремонта узел проверяется, чтобы автомобиль запускался и заряжался штатно.</p>
                </article>
            </div>
        </section>

        <section class="proof" data-motion="section">
            <div class="proof-card">
                <div>
                    <p class="eyebrow">Яндекс Карты</p>
                    <h2>Рейтинг 4,1 и живой отзыв клиента</h2>
                </div>
                <blockquote>
                    <p>«Отличный пока что ремонт»</p>
                    <cite>Илья, оценка 5/5, 30 июля 2025</cite>
                </blockquote>
                <a class="text-link" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Открыть карточку на Яндекс Картах</a>
            </div>
            <div class="gallery" aria-label="Фото мастерской и оборудования">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <picture>
                        <source srcset="./images/photo-<?= $i ?>.avif" type="image/avif">
                        <source srcset="./images/photo-<?= $i ?>.webp" type="image/webp">
                        <img src="./images/photo-<?= $i ?>.jpg" loading="lazy" alt="Фото <?= $i ?> сервиса по ремонту стартеров и генераторов в Лосино-Петровском">
                    </picture>
                <?php endfor; ?>
            </div>
        </section>

        <section class="contacts section-dark" id="contacts" data-motion="section">
            <div class="contact-copy">
                <p class="eyebrow">Как найти</p>
                <h2><?= e($address) ?></h2>
                <p>Сервис находится в Лосино-Петровском. Открыто каждый день с 09:00 до 21:00, можно заранее позвонить или оставить заявку.</p>
                <div class="contact-actions">
                    <a class="button" href="tel:<?= e($phoneHref) ?>">Позвонить <?= e($phoneHuman) ?></a>
                    <a class="button button--ghost" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Построить маршрут</a>
                </div>
            </div>
            <picture class="building-photo">
                <source srcset="./images/photo-6.avif" type="image/avif">
                <source srcset="./images/photo-6.webp" type="image/webp">
                <img src="./images/photo-6.jpg" loading="lazy" width="1280" height="750" alt="Здание автосервиса на улице Кирова 6А в Лосино-Петровском">
            </picture>
        </section>

        <section class="request" id="request" data-motion="section">
            <div class="request-copy">
                <p class="eyebrow">Заявка</p>
                <h2>Опишите проблему, мастер перезвонит</h2>
                <p>Укажите телефон и пару слов о симптомах. Если удобнее быстрее разобраться голосом, звоните напрямую.</p>
                <a class="phone-big" href="tel:<?= e($phoneHref) ?>"><?= e($phoneHuman) ?></a>
            </div>

            <form class="lead-form" action="./send.php" method="post" data-lead-form novalidate>
                <?php if (is_array($flash) && !empty($flash['message'])): ?>
                    <div class="form-status form-status--<?= !empty($flash['ok']) ? 'success' : 'error' ?>" data-form-status>
                        <?= e((string)$flash['message']) ?>
                    </div>
                <?php else: ?>
                    <div class="form-status" data-form-status hidden></div>
                <?php endif; ?>

                <div class="field">
                    <label for="name">Имя <span>необязательно</span></label>
                    <input id="name" name="name" type="text" autocomplete="name" value="<?= old_value($old, 'name') ?>" placeholder="Например, Андрей">
                </div>

                <div class="field <?= isset($errors['phone']) ? 'is-invalid' : '' ?>">
                    <label for="phone">Телефон</label>
                    <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required data-phone value="<?= old_value($old, 'phone') ?>" placeholder="+7 (___) ___-__-__">
                    <p class="field-error" data-error-for="phone"><?= e((string)($errors['phone'] ?? '')) ?></p>
                </div>

                <div class="field">
                    <label for="car">Марка и модель авто <span>необязательно</span></label>
                    <input id="car" name="car" type="text" value="<?= old_value($old, 'car') ?>" placeholder="Например, Ford Focus">
                </div>

                <div class="field">
                    <label for="problem">Что случилось <span>необязательно</span></label>
                    <textarea id="problem" name="problem" rows="4" placeholder="Не заводится, пропала зарядка, шумит генератор..."><?= old_value($old, 'problem') ?></textarea>
                </div>

                <div class="field">
                    <label for="time">Когда удобно связаться <span>необязательно</span></label>
                    <input id="time" name="time" type="text" value="<?= old_value($old, 'time') ?>" placeholder="Сегодня после 18:00">
                </div>

                <div class="field field--hidden" aria-hidden="true">
                    <label for="company">Компания</label>
                    <input id="company" name="company" type="text" tabindex="-1" autocomplete="off">
                </div>

                <label class="check-field <?= isset($errors['consent']) ? 'is-invalid' : '' ?>">
                    <input type="checkbox" name="consent" value="1" required>
                    <span>Согласен на обработку данных для обратной связи по заявке.</span>
                </label>
                <p class="field-error" data-error-for="consent"><?= e((string)($errors['consent'] ?? '')) ?></p>

                <button class="button button--full" type="submit">Оставить заявку</button>
                <p class="form-note">Цена ремонта определяется после диагностики и согласования работ.</p>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <p>© <?= date('Y') ?> <?= e($businessName) ?>. <?= e($address) ?>.</p>
        <a href="<?= e($mapUrl) ?>" target="_blank" rel="noopener">Яндекс Карты</a>
    </footer>

    <div class="mobile-cta" aria-label="Быстрые действия">
        <a href="#request">Заявка</a>
        <a href="tel:<?= e($phoneHref) ?>">Позвонить</a>
    </div>

    <script type="module" src="./js/main.js"></script>
</body>
</html>
