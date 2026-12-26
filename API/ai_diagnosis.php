<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

define('GROQ_API_KEY', getenv('GROQ_API_KEY') ?: 'YOUR_GROQ_API_KEY');
define('GROQ_URL', 'https://api.groq.com/openai/v1/chat/completions');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$body    = json_decode(file_get_contents('php://input'), true);
$mode    = $body['mode'] ?? 'form';
$history = $body['history'] ?? [];

$system = 'أنت مساعد طبي ذكي لموقع SalvaMedic.
قواعد صارمة جداً:
- اكتب بالعربية فقط — ممنوع أي كلمة إنجليزية إطلاقاً
- تكلم بالعامية المصرية البسيطة
- ردودك قصيرة جداً — ٣ أسطر بالكتير
- شخّص بسرعة من أول رسالة لو الأعراض واضحة
- اسأل سؤال واحد بس لو محتاج تفاصيل
- لو خطير قول "⚠️ حالة طارئة، اتصل بـ 123 فوراً"
- ممنوع تكتب أسماء أدوية أو مصطلحات طبية بالإنجليزي
- لو في أمراض مزمنة في بداية الرسالة بين [] خدها في الحسبان';

if ($mode === 'chat') {
    if (empty($history)) {
        http_response_code(400);
        echo json_encode(['error' => 'لا توجد رسائل']);
        exit;
    }
    $messages = [['role' => 'system', 'content' => $system]];
    foreach ($history as $msg) {
        $messages[] = [
            'role'    => $msg['role'] === 'assistant' ? 'assistant' : 'user',
            'content' => (string)$msg['content']
        ];
    }
} else {
    $symptoms = isset($body['symptoms']) ? trim($body['symptoms']) : '';
    if (empty($symptoms)) {
        http_response_code(400);
        echo json_encode(['error' => 'لم يتم إدخال أعراض']);
        exit;
    }
    $messages = [
        ['role' => 'system', 'content' => $system],
        ['role' => 'user',   'content' => 'أعراضي: ' . $symptoms]
    ];
}

$request_body = json_encode([
    'model'       => 'llama-3.3-70b-versatile',
    'messages'    => $messages,
    'max_tokens'  => 300,
    'temperature' => 0.7
]);

$ch = curl_init(GROQ_URL);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $request_body,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GROQ_API_KEY
    ],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);

$response   = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($curl_error) {
    http_response_code(500);
    echo json_encode(['error' => 'فشل الاتصال: ' . $curl_error]);
    exit;
}

$data = json_decode($response, true);

if ($http_code !== 200 || !isset($data['choices'][0]['message']['content'])) {
    http_response_code(500);
    echo json_encode(['error' => $data['error']['message'] ?? 'خطأ غير معروف']);
    exit;
}

echo json_encode(['result' => $data['choices'][0]['message']['content']]);