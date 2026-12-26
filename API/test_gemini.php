<?php
header('Content-Type: text/html; charset=utf-8');

$key = getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY';
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $key;

$body = json_encode([
    'contents' => [['role' => 'user', 'parts' => [['text' => 'قول مرحبا بالعربي بجملة واحدة']]]],
    'generationConfig' => ['maxOutputTokens' => 50]
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $body,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$response   = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<b>HTTP Code:</b> $http_code<br>";
echo "<b>cURL Error:</b> $curl_error<br>";
echo "<b>Response:</b><pre>" . htmlspecialchars($response) . "</pre>";
