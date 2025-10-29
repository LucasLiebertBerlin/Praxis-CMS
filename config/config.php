<?php
/**
 * Praxis Dr. Kleiber - Hauptkonfiguration
 * Sicherheits- und Datenbankeinstellungen
 */

// Fehlerbehandlung (in Produktion auf 0 setzen)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session-Sicherheit
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Auf 1 setzen bei HTTPS
ini_set('session.cookie_samesite', 'Strict');

// Session starten
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zeitzone
date_default_timezone_set('Europe/Berlin');

// Datenbank-Konfiguration
define('DB_HOST', 'localhost');
define('DB_NAME', 'praxis_kleiber');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Pfade
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('ADMIN_PATH', BASE_PATH . '/admin');

// URLs
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . '://' . $host . dirname($_SERVER['SCRIPT_NAME']));
define('ADMIN_URL', BASE_URL . '/admin');

// Upload-Einstellungen
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Sicherheit
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 Stunde

// Pagination
define('ITEMS_PER_PAGE', 10);

// E-Mail-Einstellungen
define('MAIL_FROM', 'noreply@praxis-kleiber.de');
define('MAIL_FROM_NAME', 'Praxis Dr. Kleiber');
define('ADMIN_EMAIL', 'admin@praxis-kleiber.de');

// Datenbankverbindung
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Datenbankverbindung fehlgeschlagen: " . $e->getMessage());
}

/**
 * CSRF-Token generieren
 */
function generateCsrfToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * CSRF-Token validieren
 */
function validateCsrfToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * XSS-Schutz
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Einstellung aus Datenbank abrufen
 */
function getSetting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

/**
 * Einstellung in Datenbank speichern
 */
function setSetting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = ?
        ");
        return $stmt->execute([$key, $value, $value]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Alle Einstellungen nach Kategorie abrufen
 */
function getSettingsByCategory($category = null) {
    global $pdo;
    try {
        if ($category) {
            $stmt = $pdo->prepare("SELECT * FROM settings WHERE category = ? ORDER BY setting_key");
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->query("SELECT * FROM settings ORDER BY category, setting_key");
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Benutzer-Login prüfen
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Admin-Rechte prüfen
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Login erforderlich
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
}

/**
 * Admin-Rechte erforderlich
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        die('Zugriff verweigert. Admin-Rechte erforderlich.');
    }
}

/**
 * Datei-Upload verarbeiten
 */
function handleFileUpload($file, $targetDir = 'uploads') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload fehlgeschlagen'];
    }
    
    // Dateigröße prüfen
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'Datei zu groß (max. 5MB)'];
    }
    
    // Dateityp prüfen
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'error' => 'Ungültiger Dateityp'];
    }
    
    // Dateiendung prüfen
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Ungültige Dateiendung'];
    }
    
    // Zielverzeichnis erstellen
    $uploadDir = BASE_PATH . '/' . $targetDir;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Eindeutigen Dateinamen generieren
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = $uploadDir . '/' . $filename;
    
    // Datei verschieben
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return [
            'success' => true, 
            'filename' => $filename,
            'path' => $targetDir . '/' . $filename
        ];
    }
    
    return ['success' => false, 'error' => 'Fehler beim Speichern'];
}

/**
 * Aktivität protokollieren
 */
function logActivity($action, $description = '', $userId = null) {
    global $pdo;
    try {
        $userId = $userId ?? ($_SESSION['user_id'] ?? null);
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $stmt = $pdo->prepare("
            INSERT INTO activity_log (user_id, action, description, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $description, $ipAddress, $userAgent]);
    } catch (PDOException $e) {
        // Fehler ignorieren, um Hauptfunktion nicht zu beeinträchtigen
    }
}

/**
 * Datum formatieren
 */
function formatDate($date, $format = null) {
    if (!$format) {
        $format = getSetting('date_format', 'd.m.Y');
    }
    return date($format, strtotime($date));
}

/**
 * Zeit formatieren
 */
function formatTime($time, $format = null) {
    if (!$format) {
        $format = getSetting('time_format', 'H:i');
    }
    return date($format, strtotime($time));
}

/**
 * Wartungsmodus prüfen
 */
function isMaintenanceMode() {
    return getSetting('maintenance_mode', '0') === '1';
}

/**
 * Slug generieren
 */
function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Pagination berechnen
 */
function getPagination($totalItems, $currentPage = 1, $itemsPerPage = ITEMS_PER_PAGE) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;
    
    return [
        'total_items' => $totalItems,
        'total_pages' => $totalPages,
        'current_page' => $currentPage,
        'items_per_page' => $itemsPerPage,
        'offset' => $offset,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}

/**
 * E-Mail senden (einfache Version)
 */
function sendEmail($to, $subject, $message, $headers = []) {
    $defaultHeaders = [
        'From' => MAIL_FROM_NAME . ' <' . MAIL_FROM . '>',
        'Reply-To' => MAIL_FROM,
        'X-Mailer' => 'PHP/' . phpversion(),
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/html; charset=UTF-8'
    ];
    
    $headers = array_merge($defaultHeaders, $headers);
    $headerString = '';
    foreach ($headers as $key => $value) {
        $headerString .= "$key: $value\r\n";
    }
    
    return mail($to, $subject, $message, $headerString);
}
