<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Allow preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get POST data
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validate required data
if (!$data || !isset($data['message']) || empty($data['message'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Missing or invalid message data'
    ]);
    exit;
}

$siteKey = $data['site_key'] ?? '';
$message = $data['message'] ?? '';
$isFollowUp = $data['is_follow_up'] ?? false;
$userInfo = $data['user_info'] ?? [];

// Validate site key (add your own validation logic)
if (empty($siteKey)) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid site key'
    ]);
    exit;
}

// CONFIGURE YOUR WHATSAPP API SETTINGS HERE

$whatsappConfig = [
    'api_url' => 'YOUR_WHATSAPP_API_ENDPOINT', // Replace with your API
    'api_key' => 'YOUR_API_KEY',               // Replace with your key
    'phone_number' => '94760319773',           // Your WhatsApp number
    'sender_name' => 'Chat Widget'
];

// Prepare WhatsApp message
$whatsappMessage = $message;

// Prepare API request data
$postData = [
    'key'     => $whatsappConfig['api_key'],
    'number'  => $whatsappConfig['phone_number'],
    'message' => $whatsappMessage,
    'type'    => $isFollowUp ? 'follow_up' : 'inquiry'
];

// Log the request (for debugging)
$logData = [
    'timestamp' => date('Y-m-d H:i:s'),
    'site_key' => $siteKey,
    'is_follow_up' => $isFollowUp,
    'message_length' => strlen($message),
    'user_info' => $userInfo
];

file_put_contents(__DIR__ . '/requests.log', 
    json_encode($logData, JSON_PRETTY_PRINT) . "\n---\n", 
    FILE_APPEND
);

// Send to WhatsApp API
try {
    $ch = curl_init($whatsappConfig['api_url']);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($postData),
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    // Log response
    file_put_contents(__DIR__ . '/api_responses.log', 
        date('Y-m-d H:i:s') . " | HTTP: $httpCode | Response: $response | Error: $curlError\n",
        FILE_APPEND
    );

    if ($curlError) {
        throw new Exception("CURL Error: $curlError");
    }

    if ($httpCode !== 200) {
        throw new Exception("API returned HTTP $httpCode");
    }

    // Parse response
    $responseData = json_decode($response, true);
    
    echo json_encode([
        'success' => true,
        'message' => 'WhatsApp message sent successfully',
        'api_response' => $responseData
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to send WhatsApp message',
        'details' => $e->getMessage()
    ]);
}
?>