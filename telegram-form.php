<?php
/**
 * telegram-form.php
 * Принимает POST JSON { name, phone, email, message }
 * Отправляет заявку в Telegram группу
 * Совместимо с Beget (PHP 5.6+)
 */

// ------------------------------
// ВКЛЮЧАЕМ ОШИБКИ (на время теста)
// ------------------------------
error_reporting(E_ALL);
ini_set('display_errors', '1');

// ------------------------------
// GET — проверка, что файл жив
// ------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "OK: telegram-form.php работает. Ожидаю POST JSON {name, phone, email, message}";
    exit;
}

// ------------------------------
// Разрешаем только POST
// ------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(405);
    echo json_encode(array('ok' => false, 'error' => 'Method Not Allowed'));
    exit;
}

header('Content-Type: application/json; charset=utf-8');

// ------------------------------
// Читаем JSON
// ------------------------------
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode(array('ok' => false, 'error' => 'Invalid JSON'));
    exit;
}

// ------------------------------
// Извлекаем поля (без ?? — PHP 5.6)
// ------------------------------
$name    = isset($data['name'])    ? trim((string)$data['name'])    : '';
$phone   = isset($data['phone'])   ? trim((string)$data['phone'])   : '';
$email   = isset($data['email'])   ? trim((string)$data['email'])   : '';
$message = isset($data['message']) ? trim((string)$data['message']) : '';

// ------------------------------
// Проверка обязательных полей
// ------------------------------
if ($name === '' || $phone === '' || $email === '' || $message === '') {
    echo json_encode(array('ok' => false, 'error' => 'Missing fields'));
    exit;
}

// ------------------------------
// Telegram настройки
// ------------------------------
$BOT_TOKEN = '8530074488:AAECVZGTsuRs0aR5LAQ5fVIndRuMmN9WwI8';
$CHAT_ID  = '-1003161775671';

// ------------------------------
// Формируем сообщение (HTML)
// ------------------------------
$text =
    "<b>📥 Новая заявка с сайта NEONFOX</b>\n\n" .
    "👤 <b>Имя:</b> " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "\n" .
    "📱 <b>Телефон:</b> " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "\n" .
    "📧 <b>Email:</b> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "\n" .
    "💬 <b>Сообщение:</b>\n" . htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// ------------------------------
// Отправка в Telegram
// ------------------------------
$url = 'https://api.telegram.org/bot' . $BOT_TOKEN . '/sendMessage';

$payload = json_encode(array(
    'chat_id'    => $CHAT_ID,
    'text'       => $text,
    'parse_mode' => 'HTML',
    'disable_web_page_preview' => true
));

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$result   = curl_exec($ch);
$curlErr  = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ------------------------------
// Обработка ошибок Telegram
// ------------------------------
if ($result === false) {
    echo json_encode(array('ok' => false, 'error' => 'curl error: ' . $curlErr));
    exit;
}

$tg = json_decode($result, true);

if ($httpCode !== 200 || !is_array($tg) || empty($tg['ok'])) {
    echo json_encode(array(
        'ok'    => false,
        'error' => 'Telegram API error',
        'tg'    => $tg
    ));
    exit;
}

// ------------------------------
// УСПЕХ
// ------------------------------
echo json_encode(array('ok' => true));
