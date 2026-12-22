<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function finish($code) {
    http_response_code($code);
    exit($code === 200 ? '{"ok":true}' : '{"ok":false}');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') finish(405);
if (($_SERVER['HTTP_ORIGIN'] ?? '') !== 'https://mbpopov.ru') finish(403);
if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])) !== 'application/json') finish(415);
$raw = file_get_contents('php://input', false, null, 0, 16385);
if (strlen($raw) > 16384) finish(413);
$data = json_decode($raw, true, 6);
if (!is_array($data) || ($data['consent'] ?? false) !== true || !empty($data['website'])) finish(400);
function field($s, $max, $required = false) {
    if (!is_string($s) || !preg_match('/^.{0,'.$max.'}$/usD', $s)) finish(400);
    $s = trim(preg_replace('/[\p{C}\s]+/u', ' ', $s));
    if ($required && $s === '') finish(400);
    return $s;
}
$name = field($data['name'] ?? '', 100, true);
$contact = field($data['contact'] ?? '', 60, true);
if (!preg_match('/^@[a-zA-Z0-9_]{4,32}$/D', $contact) &&
    !preg_match('/^\+?[0-9]{10,15}$/D', str_replace([' ', '(', ')', '-'], '', $contact))) finish(400);
$tasks = $data['tasks'] ?? [];
if (!is_array($tasks) || count($tasks) > 6) finish(400);
$lines = ['Заявка с mbpopov.ru', 'Имя — '.$name, 'Связь — '.$contact];
$fields = [
    'Компания' => field($data['company'] ?? '', 150),
    'Отрасль' => field($data['industry'] ?? '', 80, true),
    'Выручка за год' => field($data['revenue'] ?? '', 60, true),
    'Задачи' => implode(', ', array_map(function ($s) { return field($s, 60); }, $tasks)),
    'Комментарий' => field($data['comment'] ?? '', 1200)
];
foreach ($fields as $key => $value) if ($value !== '') $lines[] = $key.' — '.$value;
$dir = dirname(__DIR__, 2);
$config = json_decode(@file_get_contents($dir.'/.mbpopov-telegram.json'), true);
if (empty($config['token']) || empty($config['channel']) || !function_exists('curl_init')) finish(503);

// Keep only short-lived counters outside the site, without contacts or raw IP addresses.
umask(0077);
$fp = fopen($dir.'/.mbpopov-rate','c+');
if (!$fp || !flock($fp, LOCK_EX)) finish(503);
$now = time();
$counts = json_decode(stream_get_contents($fp),true) ?: [];
foreach ($counts as $k => $entry) if ($entry[0] <= $now) unset($counts[$k]);
$key = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'], $config['token']);
if (!isset($counts[$key])) $counts[$key] = [$now + 600, 0];
if (++$counts[$key][1] > 5 || count($counts) > 1000) finish(429);
rewind($fp);
ftruncate($fp, 0);
fwrite($fp, json_encode($counts));
fclose($fp);

function telegram($config, $method, $args) {
    $ch = curl_init('https://api.telegram.org/bot'.$config['token'].'/'.$method);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => http_build_query(['chat_id'=>$config['channel']] + $args),
        CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8
    ]);
    $result = json_decode(curl_exec($ch), true);
    if (empty($result['ok'])) finish(502);
    return $result['result'];
}
$chat = telegram($config, 'getChat', []);
if ($chat['type'] !== 'channel' || !empty($chat['username']) || !empty($chat['active_usernames'])) finish(503);
$msg = telegram($config, 'sendMessage', [
    'text'=>implode("\n", $lines), 'protect_content'=>'true', 'disable_web_page_preview'=>'true'
]);
finish(isset($msg['message_id']) && (string)$msg['chat']['id'] === $config['channel'] ? 200 : 502);
