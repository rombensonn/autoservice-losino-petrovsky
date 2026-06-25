# Лендинг «Стартеры, генераторы-диагностика, ремонт»

Одностраничный PHP-лендинг для локального автосервиса в Лосино-Петровском.

## Запуск локально

```bash
php -S localhost:8000
```

Откройте `http://localhost:8000`.

## Настройка заявок

1. Скопируйте `config.sample.php` в `config.php`.
2. Укажите рабочие значения:

```php
return [
    'mail_to' => 'your-email@example.com',
    'mail_subject' => 'Новая заявка с сайта',
    'mail_from' => 'site@your-domain.ru',
    'lead_storage' => __DIR__ . '/data/leads.jsonl',
];
```

Заявки сохраняются в `data/leads.jsonl` как резерв. На хостинге папка `data` должна быть доступна PHP для записи.

## Проверка

```bash
php -l index.php
php -l send.php
php -l config.sample.php
```
