<?php
header('Content-Type: application/json');

$discordServerId = 'YOUR_SERVER_ID_HERE';
$url = "https://discord.com/api/guilds/576513861864259604/widget.json";

$response = @file_get_contents($url);

if ($response === false) {
    echo json_encode([
        'success' => false,
        'members' => null
    ]);
    exit;
}

$data = json_decode($response, true);

echo json_encode([
    'success' => true,
    'members' => $data['presence_count'] ?? null
]);
