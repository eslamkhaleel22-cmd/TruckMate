<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php'; // لو تستخدم Composer لتثبيت openai-php
use OpenAI\Client;

$data = json_decode(file_get_contents('php://input'), true);
$message = $data['message'] ?? '';

if (!$message) {
    echo json_encode(['reply' => "I didn't get your message."]);
    exit;
}

// ضع هنا مفتاح OpenAI الخاص بك
$openai = new Client('YOUR_OPENAI_API_KEY');

try {
    $response = $openai->chat()->create([
        'model' => 'gpt-4o-mini',
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant for truck management.'],
            ['role' => 'user', 'content' => $message]
        ],
    ]);

    $reply = $response['choices'][0]['message']['content'] ?? "Sorry, I couldn't respond.";
    echo json_encode(['reply' => $reply]);

} catch (Exception $e) {
    echo json_encode(['reply' => 'AI Error: '.$e->getMessage()]);
}
