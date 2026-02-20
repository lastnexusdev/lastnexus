<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// AMP API Configuration
define('AMP_URL', 'https://amp.lastnexus.com'); // Your AMP panel URL
define('AMP_USERNAME', 'api_zomboid '); // Your AMP API username
define('AMP_PASSWORD', 'Guille19!'); // Your AMP API password
define('INSTANCE_NAME', 'LastNexusPZ01'); // Your Zomboid instance name in AMP

class AMPClient {
    private $baseUrl;
    private $sessionId = null;
    
    public function __construct($url) {
        $this->baseUrl = rtrim($url, '/');
    }
    
    public function login($username, $password) {
        $response = $this->makeRequest('/API/Core/Login', [
            'username' => $username,
            'password' => $password,
            'token' => '',
            'rememberMe' => false
        ]);
        
        if ($response && isset($response['sessionID'])) {
            $this->sessionId = $response['sessionID'];
            return true;
        }
        return false;
    }
    
    public function getStatus($instanceName) {
        if (!$this->sessionId) {
            return null;
        }
        
        $response = $this->makeRequest('/API/ADSModule/GetInstances', [
            'SESSIONID' => $this->sessionId
        ]);
        
        if ($response && isset($response['result'])) {
            foreach ($response['result'] as $instance) {
                if ($instance['InstanceName'] === $instanceName) {
                    return [
                        'online' => $instance['Running'],
                        'players' => $instance['Metrics']['Active Users']['RawValue'] ?? 0,
                        'maxPlayers' => $instance['Metrics']['Active Users']['MaxValue'] ?? 0
                    ];
                }
            }
        }
        
        return null;
    }
    
    private function makeRequest($endpoint, $data = []) {
        $url = $this->baseUrl . $endpoint;
        
        $options = [
            'http' => [
                'header'  => "Content-type: application/json\r\n",
                'method'  => 'POST',
                'content' => json_encode($data),
                'timeout' => 5
            ]
        ];
        
        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        
        if ($result === false) {
            return null;
        }
        
        return json_decode($result, true);
    }
}

try {
    $amp = new AMPClient(AMP_URL);
    
    if ($amp->login(AMP_USERNAME, AMP_PASSWORD)) {
        $status = $amp->getStatus(INSTANCE_NAME);
        
        if ($status) {
            echo json_encode([
                'success' => true,
                'online' => $status['online'],
                'players' => $status['players'],
                'maxPlayers' => $status['maxPlayers']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Instance not found'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Authentication failed'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>