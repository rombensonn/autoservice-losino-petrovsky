<?php

declare(strict_types=1);

session_start();

$defaultConfig = require __DIR__ . '/config.sample.php';
$localConfigPath = __DIR__ . '/config.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
$config = array_merge($defaultConfig, is_array($localConfig) ? $localConfig : []);

function clean_text(string $value, int $maxLength = 500): string
{
    $value = trim(preg_replace('/\s+/u', ' ', strip_tags($value)) ?? '');
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }

    return substr($value, 0, $maxLength);
}

function wants_json(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return str_contains($accept, 'application/json') || strtolower($requestedWith) === 'fetch';
}

function finish(array $payload, int $status = 200): void
{
    if (wants_json()) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    $_SESSION['form_flash'] = $payload;
    $suffix = !empty($payload['ok']) ? '?sent=1#request' : '?error=1#request';
    header('Location: index.php' . $suffix, true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    finish(['ok' => false, 'message' => 'Форма принимает только POST-запросы.'], 405);
}

$old = [
    'name' => clean_text((string)($_POST['name'] ?? ''), 120),
    'phone' => clean_text((string)($_POST['phone'] ?? ''), 80),
    'car' => clean_text((string)($_POST['car'] ?? ''), 160),
    'problem' => clean_text((string)($_POST['problem'] ?? ''), 900),
    'time' => clean_text((string)($_POST['time'] ?? ''), 120),
];

if (clean_text((string)($_POST['company'] ?? ''), 120) !== '') {
    finish([
        'ok' => true,
        'message' => 'Спасибо, заявка отправлена. Мы свяжемся с вами в рабочее время.',
        'old' => [],
    ]);
}

$errors = [];
$phoneDigits = preg_replace('/\D+/', '', $old['phone']) ?? '';

if ($phoneDigits === '' || strlen($phoneDigits) < 10) {
    $errors['phone'] = 'Укажите телефон, чтобы мастер мог перезвонить.';
}

if (empty($_POST['consent'])) {
    $errors['consent'] = 'Подтвердите согласие на обработку данных.';
}

if ($errors !== []) {
    finish([
        'ok' => false,
        'message' => 'Проверьте поля формы.',
        'errors' => $errors,
        'old' => $old,
    ], 422);
}

$lead = [
    'created_at' => date('c'),
    'name' => $old['name'],
    'phone' => $old['phone'],
    'phone_digits' => $phoneDigits,
    'car' => $old['car'],
    'problem' => $old['problem'],
    'time' => $old['time'],
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'user_agent' => clean_text((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 300),
];

$storagePath = (string)($config['lead_storage'] ?? (__DIR__ . '/data/leads.jsonl'));
$storageDir = dirname($storagePath);
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$stored = file_put_contents(
    $storagePath,
    json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
    FILE_APPEND | LOCK_EX
) !== false;

$mailSent = false;
$mailTo = trim((string)($config['mail_to'] ?? ''));
if ($mailTo !== '' && !str_contains($mailTo, 'example.com')) {
    $subject = (string)($config['mail_subject'] ?? 'Новая заявка с сайта');
    $from = trim((string)($config['mail_from'] ?? ''));
    $message = implode(PHP_EOL, [
        'Новая заявка с лендинга',
        '',
        'Имя: ' . ($lead['name'] !== '' ? $lead['name'] : 'не указано'),
        'Телефон: ' . $lead['phone'],
        'Авто: ' . ($lead['car'] !== '' ? $lead['car'] : 'не указано'),
        'Проблема: ' . ($lead['problem'] !== '' ? $lead['problem'] : 'не указано'),
        'Удобное время: ' . ($lead['time'] !== '' ? $lead['time'] : 'не указано'),
        '',
        'Дата: ' . $lead['created_at'],
        'IP: ' . $lead['ip'],
    ]);

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
    ];
    if ($from !== '' && filter_var($from, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'From: ' . $from;
        $headers[] = 'Reply-To: ' . $from;
    }

    $mailSent = @mail($mailTo, '=?UTF-8?B?' . base64_encode($subject) . '?=', $message, implode("\r\n", $headers));
}

if (!$stored) {
    finish([
        'ok' => false,
        'message' => 'Не удалось сохранить заявку. Позвоните нам: +7 (980) 003-47-96.',
        'old' => $old,
    ], 500);
}

finish([
    'ok' => true,
    'message' => 'Спасибо, заявка отправлена. Мы свяжемся с вами в рабочее время.',
    'mailSent' => $mailSent,
    'old' => [],
]);
