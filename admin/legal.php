<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Impressum & Datenschutz';
$success = '';
$error = '';

// Inhalte speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            setSetting('impressum_content', $_POST['impressum_content'] ?? '');
            setSetting('datenschutz_content', $_POST['datenschutz_content'] ?? '');
            setSetting('agb_content', $_POST['agb_content'] ?? '');
            
            $success = 'Rechtliche Inhalte erfolgreich gespeichert!';
            logActivity('legal_update', 'Impressum/Datenschutz aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

$impressum = getSetting('impressum_content', '');
$datenschutz = getSetting('datenschutz_content', '');
$agb = getSetting('agb_content', '');

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Impressum & Datenschutz
    </div>
    <h1>⚖️ Impressum & Datenschutz</h1>
    <p>Verwalten Sie rechtliche Inhalte Ihrer Website</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📄 Impressum</h2>
        </div>
        
        <div class="form-group">
            <label for="impressum_content">Impressum-Inhalt (HTML möglich)</label>
            <textarea name="impressum_content" id="impressum_content" rows="15" style="font-family: monospace;"><?= escape($impressum) ?></textarea>
            <small>Sie können HTML-Tags verwenden für Formatierung</small>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🔒 Datenschutzerklärung</h2>
        </div>
        
        <div class="form-group">
            <label for="datenschutz_content">Datenschutz-Inhalt (HTML möglich)</label>
            <textarea name="datenschutz_content" id="datenschutz_content" rows="15" style="font-family: monospace;"><?= escape($datenschutz) ?></textarea>
            <small>Sie können HTML-Tags verwenden für Formatierung</small>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📋 AGB (Optional)</h2>
        </div>
        
        <div class="form-group">
            <label for="agb_content">AGB-Inhalt (HTML möglich)</label>
            <textarea name="agb_content" id="agb_content" rows="10" style="font-family: monospace;"><?= escape($agb) ?></textarea>
            <small>Lassen Sie dieses Feld leer, wenn Sie keine AGB benötigen</small>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-primary">💾 Inhalte speichern</button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
        <a href="../impressum.php" target="_blank" class="btn btn-secondary">👁️ Impressum ansehen</a>
        <a href="../datenschutz.php" target="_blank" class="btn btn-secondary">👁️ Datenschutz ansehen</a>
    </div>
</form>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Vorlagen & Hinweise</h2>
    </div>
    
    <div style="line-height: 1.8; color: #4A5568;">
        <h3 style="margin-bottom: 10px;">Wichtige Hinweise:</h3>
        <ul style="margin-left: 20px;">
            <li>Ein Impressum ist in Deutschland für gewerbliche Websites gesetzlich vorgeschrieben</li>
            <li>Die Datenschutzerklärung muss DSGVO-konform sein</li>
            <li>Nutzen Sie professionelle Generatoren für rechtssichere Texte</li>
            <li>Empfohlene Generatoren:
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li><a href="https://www.e-recht24.de/impressum-generator.html" target="_blank">eRecht24 Impressum-Generator</a></li>
                    <li><a href="https://www.e-recht24.de/muster-datenschutzerklaerung.html" target="_blank">eRecht24 Datenschutz-Generator</a></li>
                </ul>
            </li>
        </ul>
        
        <h3 style="margin: 20px 0 10px;">Mindestangaben Impressum:</h3>
        <ul style="margin-left: 20px;">
            <li>Name und Anschrift des Praxisinhabers</li>
            <li>Kontaktdaten (Telefon, E-Mail)</li>
            <li>Zuständige Aufsichtsbehörde</li>
            <li>Berufsbezeichnung und Kammer</li>
            <li>Umsatzsteuer-ID (falls vorhanden)</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
