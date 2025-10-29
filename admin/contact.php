<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Kontakt-Einstellungen';
$success = '';
$error = '';

// Kontakt-Einstellungen speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token') {
                    setSetting($key, $value);
                }
            }
            $success = 'Kontakt-Einstellungen erfolgreich gespeichert!';
            logActivity('contact_update', 'Kontakt-Einstellungen wurden aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Kontakt
    </div>
    <h1>📧 Kontakt-Einstellungen</h1>
    <p>Verwalten Sie Ihre Kontaktinformationen</p>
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
            <h2 class="card-title">Kontaktdaten</h2>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="contact_phone">Telefon</label>
                <input type="tel" id="contact_phone" name="contact_phone" 
                       value="<?= escape(getSetting('contact_phone', '')) ?>"
                       placeholder="+49 123 456789">
            </div>
            
            <div class="form-group">
                <label for="contact_email">E-Mail</label>
                <input type="email" id="contact_email" name="contact_email" 
                       value="<?= escape(getSetting('contact_email', '')) ?>"
                       placeholder="info@praxis-kleiber.de">
            </div>
            
            <div class="form-group">
                <label for="contact_fax">Fax (optional)</label>
                <input type="tel" id="contact_fax" name="contact_fax" 
                       value="<?= escape(getSetting('contact_fax', '')) ?>"
                       placeholder="+49 123 456790">
            </div>
            
            <div class="form-group">
                <label for="contact_emergency">Notfallnummer (optional)</label>
                <input type="tel" id="contact_emergency" name="contact_emergency" 
                       value="<?= escape(getSetting('contact_emergency', '')) ?>"
                       placeholder="112">
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Adresse</h2>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="contact_address">Straße und Hausnummer</label>
                <input type="text" id="contact_address" name="contact_address" 
                       value="<?= escape(getSetting('contact_address', '')) ?>"
                       placeholder="Musterstraße 123">
            </div>
            
            <div class="form-group">
                <label for="contact_city">PLZ und Stadt</label>
                <input type="text" id="contact_city" name="contact_city" 
                       value="<?= escape(getSetting('contact_city', '')) ?>"
                       placeholder="12345 Musterstadt">
            </div>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-primary">💾 Kontakt-Einstellungen speichern</button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
        <a href="../index.php#kontakt" target="_blank" class="btn btn-secondary">👁️ Vorschau ansehen</a>
    </div>
</form>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Hinweise</h2>
    </div>
    
    <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
        <ul style="margin-left: 20px;">
            <li><strong>Telefon:</strong> Ihre Haupttelefonnummer für Terminvereinbarungen</li>
            <li><strong>E-Mail:</strong> Wird für Kontaktanfragen und im Impressum verwendet</li>
            <li><strong>Fax:</strong> Optional, falls Sie noch Fax nutzen</li>
            <li><strong>Notfallnummer:</strong> Wird prominent angezeigt für Notfälle (z.B. 112 oder ärztlicher Bereitschaftsdienst 116117)</li>
            <li><strong>Adresse:</strong> Wird im Kontaktbereich und für Google Maps verwendet</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
