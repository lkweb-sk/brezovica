<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Povolená je iba metóda POST.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['message' => 'Neplatný formát požiadavky.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. Honeypot anti-spam check (bots fill hidden "website" field)
if (!empty(trim((string)($data['website'] ?? '')))) {
    http_response_code(200);
    echo json_encode(['message' => 'Správa bola úspešne odoslaná.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Simple IP-based rate limiting (max 5 requests per 15 minutes)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'zb_mail_rl_' . md5($ip) . '.json';
$now = time();
$window = 900; // 15 minutes
$maxRequests = 5;
$timestamps = [];

if (is_file($rateFile)) {
    $decoded = json_decode((string)@file_get_contents($rateFile), true);
    if (is_array($decoded)) {
        $timestamps = array_values(array_filter($decoded, static fn($ts) => is_int($ts) && ($now - $ts) < $window));
    }
}

if (count($timestamps) >= $maxRequests) {
    http_response_code(429);
    echo json_encode(['message' => 'Príliš veľa požiadaviek. Skúste to prosím o niekoľko minút.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 3. Validate and sanitize inputs (plain-text safe, no HTML entity mangling)
$name    = preg_replace('/[\r\n]+/', ' ', trim((string)($data['name'] ?? '')));
$email   = preg_replace('/[\r\n]+/', '', trim((string)($data['email'] ?? '')));
$message = trim((string)($data['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['message' => 'Prosím, vyplňte všetky povinné polia.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (mb_strlen($name) > 120 || mb_strlen($email) > 180 || mb_strlen($message) > 5000) {
    http_response_code(400);
    echo json_encode(['message' => 'Niektoré pole prekračuje povolenú dĺžku.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['message' => 'Zadajte platnú e-mailovú adresu.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 4. Send plain-text UTF-8 email
$to = 'podnety@zabrezovicu.sk';
$rawSubject = 'Nový podnet z webu od: ' . $name;
$subject = function_exists('mb_encode_mimeheader')
    ? mb_encode_mimeheader($rawSubject, 'UTF-8', 'B')
    : '=?UTF-8?B?' . base64_encode($rawSubject) . '?=';

$body  = "Máte nový podnet z webovej stránky zabrezovicu.sk\n\n";
$body .= "Meno: {$name}\n";
$body .= "E-mail: {$email}\n\n";
$body .= "Správa:\n{$message}\n";

$headers  = "From: Spoločne za Brezovicu <formular@zabrezovicu.sk>\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (@mail($to, $subject, $body, $headers)) {
    $timestamps[] = $now;
    @file_put_contents($rateFile, json_encode($timestamps), LOCK_EX);
    http_response_code(200);
    echo json_encode(['message' => 'Správa bola úspešne odoslaná.'], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Nastala chyba na serveri pri odosielaní e-mailu.'], JSON_UNESCAPED_UNICODE);
}
