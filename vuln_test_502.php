<?php
// INTENTIONALLY VULNERABLE TEST SAMPLE FOR SAST VALIDATION ONLY
header('Content-Type: application/json');

class UserPreferences {
    public $theme = 'light';
    public $logFile = '/tmp/prefs.log';

    public function __destruct() {
        // SAST sink: arbitrary file write / manipulation triggered on object destruction
        if (!empty($this->logFile)) {
            file_put_contents($this->logFile, "Preferences loaded\n", FILE_APPEND);
        }
    }
}

// Finding (Critical - CWE-502): Unsanitized user input passed directly to unserialize()
$rawCookie = $_COOKIE['user_prefs'] ?? '';

if ($rawCookie !== '') {
    $decoded = base64_decode($rawCookie);
    $prefs = unserialize($decoded);

    echo json_encode([
        'status' => 'loaded',
        'theme' => $prefs->theme ?? 'default'
    ]);
} else {
    echo json_encode(['status' => 'no_preferences']);
}
