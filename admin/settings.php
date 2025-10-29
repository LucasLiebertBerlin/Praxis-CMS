<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Einstellungen';
$success = '';
$error = '';

// Einstellungen speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token' && $key !== 'save_settings') {
                    setSetting($key, $value);
                }
            }
            $success = 'Einstellungen erfolgreich gespeichert!';
            logActivity('settings_update', 'Einstellungen wurden aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Alle Einstellungen nach Kategorie laden
$categories = [
    'general' => 'Allgemein',
    'contact' => 'Kontakt',
    'social' => 'Social Media',
    'maps' => 'Google Maps',
    'features' => 'Funktionen',
    'language' => 'Sprache & Format'
];

$settingsByCategory = [];
foreach (array_keys($categories) as $cat) {
    $settingsByCategory[$cat] = getSettingsByCategory($cat);
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Einstellungen
    </div>
    <h1>⚙️ Einstellungen</h1>
    <p>Konfigurieren Sie Ihre Website-Einstellungen</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <?php foreach ($categories as $catKey => $catName): ?>
        <?php if (!empty($settingsByCategory[$catKey])): ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?= escape($catName) ?></h2>
                </div>
                
                <div class="form-row">
                    <?php foreach ($settingsByCategory[$catKey] as $setting): ?>
                        <div class="form-group">
                            <label for="<?= escape($setting['setting_key']) ?>">
                                <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                            </label>
                            
                            <?php if ($setting['setting_type'] === 'textarea'): ?>
                                <textarea 
                                    name="<?= escape($setting['setting_key']) ?>" 
                                    id="<?= escape($setting['setting_key']) ?>"
                                ><?= escape($setting['setting_value']) ?></textarea>
                            
                            <?php elseif ($setting['setting_type'] === 'boolean'): ?>
                                <label class="toggle-switch">
                                    <input 
                                        type="checkbox" 
                                        name="<?= escape($setting['setting_key']) ?>" 
                                        value="1"
                                        <?= $setting['setting_value'] == '1' ? 'checked' : '' ?>
                                    >
                                    <span class="toggle-slider"></span>
                                </label>
                            
                            <?php elseif ($setting['setting_type'] === 'color'): ?>
                                <input 
                                    type="color" 
                                    name="<?= escape($setting['setting_key']) ?>" 
                                    id="<?= escape($setting['setting_key']) ?>"
                                    value="<?= escape($setting['setting_value']) ?>"
                                >
                            
                            <?php elseif ($setting['setting_type'] === 'number'): ?>
                                <input 
                                    type="number" 
                                    name="<?= escape($setting['setting_key']) ?>" 
                                    id="<?= escape($setting['setting_key']) ?>"
                                    value="<?= escape($setting['setting_value']) ?>"
                                    step="any"
                                >
                            
                            <?php else: ?>
                                <input 
                                    type="<?= $setting['setting_type'] === 'select' ? 'text' : $setting['setting_type'] ?>" 
                                    name="<?= escape($setting['setting_key']) ?>" 
                                    id="<?= escape($setting['setting_key']) ?>"
                                    value="<?= escape($setting['setting_value']) ?>"
                                >
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
    
    <div style="margin-top: 20px;">
        <button type="submit" name="save_settings" class="btn btn-primary">
            💾 Einstellungen speichern
        </button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
