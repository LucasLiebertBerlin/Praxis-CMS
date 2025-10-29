<?php
require_once '../config/config.php';

if (isLoggedIn()) {
    logActivity('logout', 'Benutzer hat sich ausgeloggt');
}

// Session zerstören
session_unset();
session_destroy();

// Neue Session starten für Flash-Message
session_start();
$_SESSION['logout_message'] = 'Sie wurden erfolgreich abgemeldet.';

header('Location: login.php');
exit;
