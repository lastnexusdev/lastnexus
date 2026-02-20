<?php
header('Content-Type: application/json');

// Path to your music directory - adjust this to your actual music folder location
$musicDir = __DIR__ . '/../Music';

// Supported audio formats
$audioFormats = ['mp3', 'wav', 'ogg', 'flac', 'm4a', 'aac', 'wma'];

function scanMusicLibrary($directory, $audioFormats) {
    $library = [];
    
    // Check if directory exists
    if (!is_dir($directory)) {
        return $library;
    }
    
    // Get all subdirectories (folders)
    $folders = array_diff(scandir($directory), ['.', '..']);
    
    foreach ($folders as $folder) {
        $folderPath = $directory . '/' . $folder;
        
        // Only process directories
        if (is_dir($folderPath)) {
            $tracks = [];
            
            // Scan for audio files in this folder
            $files = array_diff(scandir($folderPath), ['.', '..']);
            
            foreach ($files as $file) {
                $filePath = $folderPath . '/' . $file;
                
                // Check if it's a file and has an audio extension
                if (is_file($filePath)) {
                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    
                    if (in_array($extension, $audioFormats)) {
                        // Get file name without extension
                        $trackName = pathinfo($file, PATHINFO_FILENAME);
                        
                        // Create web-accessible path
                        $webPath = '/Music/' . rawurlencode($folder) . '/' . rawurlencode($file);
                        
                        $tracks[] = [
                            'name' => $trackName,
                            'filename' => $file,
                            'path' => $webPath,
                            'extension' => $extension
                        ];
                    }
                }
            }
            
            // Only add folder if it has tracks
            if (!empty($tracks)) {
                // Sort tracks alphabetically
                usort($tracks, function($a, $b) {
                    return strcasecmp($a['name'], $b['name']);
                });
                
                $library[$folder] = $tracks;
            }
        }
    }
    
    // Sort folders alphabetically
    ksort($library);
    
    return $library;
}

try {
    $library = scanMusicLibrary($musicDir, $audioFormats);
    
    echo json_encode([
        'success' => true,
        'library' => $library,
        'folderCount' => count($library),
        'totalTracks' => array_sum(array_map('count', $library))
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to scan music library',
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}