<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Info-Box';
$success = '';
$error = '';

// Info-Box-Einstellungen speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            setSetting('infobox_enabled', isset($_POST['infobox_enabled']) ? '1' : '0');
            setSetting('infobox_text', $_POST['infobox_text'] ?? '');
            setSetting('infobox_color', $_POST['infobox_color'] ?? 'blue');
            setSetting('infobox_icon', $_POST['infobox_icon'] ?? '⚕️');
            setSetting('infobox_position', $_POST['infobox_position'] ?? 'top');
            setSetting('infobox_dismissible', isset($_POST['infobox_dismissible']) ? '1' : '0');
            setSetting('infobox_animation', isset($_POST['infobox_animation']) ? '1' : '0');
            
            $success = 'Info-Box erfolgreich gespeichert!';
            logActivity('infobox_update', 'Info-Box wurde aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

$infoboxEnabled = getSetting('infobox_enabled', '1');
$infoboxText = getSetting('infobox_text', '');
$infoboxColor = getSetting('infobox_color', 'blue');
$infoboxIcon = getSetting('infobox_icon', '⚕️');
$infoboxPosition = getSetting('infobox_position', 'top');
$infoboxDismissible = getSetting('infobox_dismissible', '0');
$infoboxAnimation = getSetting('infobox_animation', '1');

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Info-Box
    </div>
    <h1>📢 Info-Box verwalten</h1>
    <p>Wichtige Hinweise für Ihre Besucher</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 400px; gap: 20px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Info-Box Einstellungen</h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="infobox_enabled" value="1" 
                           <?= $infoboxEnabled == '1' ? 'checked' : '' ?>>
                    <strong>Info-Box aktivieren</strong>
                </label>
                <small>Zeigt die Info-Box auf der Startseite an</small>
            </div>
            
            <div class="form-group">
                <label for="infobox_text">Nachricht *</label>
                <textarea id="infobox_text" name="infobox_text" rows="4" required><?= escape($infoboxText) ?></textarea>
                <small>Der Text, der in der Info-Box angezeigt wird</small>
            </div>
            
            <div class="form-group">
                <label for="infobox_icon">Icon/Emoji</label>
                <input type="text" id="infobox_icon" name="infobox_icon" 
                       value="<?= escape($infoboxIcon) ?>" 
                       placeholder="⚕️">
                <small>Emoji oder Unicode-Symbol (z.B. ⚕️, ⚠️, ℹ️, ✓, 📅)</small>
            </div>
            
            <div class="form-group">
                <label for="infobox_color">Farbe</label>
                <select id="infobox_color" name="infobox_color">
                    <option value="blue" <?= $infoboxColor === 'blue' ? 'selected' : '' ?>>Blau (Info)</option>
                    <option value="green" <?= $infoboxColor === 'green' ? 'selected' : '' ?>>Grün (Erfolg)</option>
                    <option value="yellow" <?= $infoboxColor === 'yellow' ? 'selected' : '' ?>>Gelb (Warnung)</option>
                    <option value="red" <?= $infoboxColor === 'red' ? 'selected' : '' ?>>Rot (Wichtig)</option>
                    <option value="orange" <?= $infoboxColor === 'orange' ? 'selected' : '' ?>>Orange</option>
                    <option value="purple" <?= $infoboxColor === 'purple' ? 'selected' : '' ?>>Lila</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="infobox_position">Position</label>
                <select id="infobox_position" name="infobox_position">
                    <option value="top" <?= $infoboxPosition === 'top' ? 'selected' : '' ?>>Oben (nach Header)</option>
                    <option value="bottom" <?= $infoboxPosition === 'bottom' ? 'selected' : '' ?>>Unten (vor Footer)</option>
                    <option value="floating" <?= $infoboxPosition === 'floating' ? 'selected' : '' ?>>Schwebend (fixiert)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="infobox_dismissible" value="1" 
                           <?= $infoboxDismissible == '1' ? 'checked' : '' ?>>
                    Schließbar (Besucher können die Box ausblenden)
                </label>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="infobox_animation" value="1" 
                           <?= $infoboxAnimation == '1' ? 'checked' : '' ?>>
                    Animation aktivieren
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary">💾 Speichern</button>
                <a href="index.php" class="btn btn-secondary">Abbrechen</a>
                <a href="../index.php" target="_blank" class="btn btn-secondary">👁️ Vorschau</a>
            </div>
        </form>
    </div>
    
    <div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Vorschau</h2>
            </div>
            
            <div style="padding: 20px;">
                <div class="infobox <?= escape($infoboxColor) ?>" style="display: flex; align-items: center; gap: 15px; padding: 15px; font-weight: 500;">
                    <div style="font-size: 24px;"><?= escape($infoboxIcon) ?></div>
                    <div><?= escape($infoboxText ?: 'Ihre Nachricht erscheint hier...') ?></div>
                </div>
            </div>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">
                <h2 class="card-title">💡 Verwendungsbeispiele</h2>
            </div>
            
            <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
                <strong>Urlaubshinweis:</strong><br>
                "⚠️ Vom 15.-30. August bleibt unsere Praxis urlaubsbedingt geschlossen."
                
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #E2E8F0;">
                
                <strong>Grippeschutzimpfung:</strong><br>
                "💉 Grippeschutzimpfungen sind jetzt verfügbar. Vereinbaren Sie Ihren Termin!"
                
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #E2E8F0;">
                
                <strong>Sonderöffnungszeiten:</strong><br>
                "📅 Diese Woche Mittwoch nur bis 12 Uhr geöffnet."
                
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #E2E8F0;">
                
                <strong>Wichtiger Hinweis:</strong><br>
                "⚕️ Bei akuten Notfällen wählen Sie bitte die 112."
            </div>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">
                <h2 class="card-title">🎨 Farbbedeutungen</h2>
            </div>
            
            <div style="padding: 20px;">
                <div style="margin-bottom: 10px;">
                    <span class="badge badge-info">Blau</span> Allgemeine Informationen
                </div>
                <div style="margin-bottom: 10px;">
                    <span class="badge badge-success">Grün</span> Positive Nachrichten
                </div>
                <div style="margin-bottom: 10px;">
                    <span class="badge badge-warning">Gelb</span> Warnungen, Hinweise
                </div>
                <div style="margin-bottom: 10px;">
                    <span class="badge badge-danger">Rot</span> Wichtige/dringende Meldungen
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
