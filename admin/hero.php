<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Hero-Bereich';
$success = '';
$error = '';

// Hero-Einstellungen speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_hero'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token' && $key !== 'save_hero') {
                    setSetting($key, $value);
                }
            }
            $success = 'Hero-Einstellungen erfolgreich gespeichert!';
            logActivity('hero_update', 'Hero-Bereich wurde aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Hero-Einstellungen laden
$heroSettings = getSettingsByCategory('hero');

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Hero-Bereich
    </div>
    <h1>🎯 Hero-Bereich bearbeiten</h1>
    <p>Gestalten Sie den Kopfbereich Ihrer Startseite</p>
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
            <h2 class="card-title">Grundeinstellungen</h2>
        </div>
        
        <div class="form-group">
            <label for="site_title">Praxisname / Haupttitel</label>
            <input type="text" id="site_title" name="site_title" 
                   value="<?= escape(getSetting('site_title', 'Praxis Dr. Kleiber')) ?>">
        </div>
        
        <div class="form-group">
            <label for="site_subtitle">Untertitel / Slogan</label>
            <input type="text" id="site_subtitle" name="site_subtitle" 
                   value="<?= escape(getSetting('site_subtitle', 'Ihre Gesundheit ist unser Anliegen')) ?>">
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Design & Layout</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($heroSettings as $setting): ?>
                <?php if (in_array($setting['setting_key'], ['site_title', 'site_subtitle'])) continue; ?>
                
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'color'): ?>
                        <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                               id="<?= escape($setting['setting_key']) ?>"
                               value="<?= escape($setting['setting_value']) ?>">
                        <small><?= escape($setting['setting_value']) ?></small>
                    
                    <?php elseif ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               id="<?= escape($setting['setting_key']) ?>"
                               value="<?= escape($setting['setting_value']) ?>" step="any">
                    
                    <?php elseif ($setting['setting_type'] === 'select'): ?>
                        <select name="<?= escape($setting['setting_key']) ?>" 
                                id="<?= escape($setting['setting_key']) ?>">
                            <?php
                            $options = [];
                            if (strpos($setting['setting_key'], 'background_type') !== false) {
                                $options = ['color' => 'Farbe', 'image' => 'Bild', 'gradient' => 'Verlauf'];
                            } elseif (strpos($setting['setting_key'], 'alignment') !== false) {
                                $options = ['left' => 'Links', 'center' => 'Zentriert', 'right' => 'Rechts'];
                            } elseif (strpos($setting['setting_key'], 'animation') !== false) {
                                $options = ['none' => 'Keine', 'fade' => 'Einblenden', 'slide' => 'Einsliden'];
                            }
                            
                            foreach ($options as $value => $label):
                            ?>
                                <option value="<?= $value ?>" <?= $setting['setting_value'] === $value ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               id="<?= escape($setting['setting_key']) ?>"
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" name="save_hero" class="btn btn-primary">
            💾 Hero-Bereich speichern
        </button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
        <a href="../index.php" target="_blank" class="btn btn-secondary">👁️ Vorschau ansehen</a>
    </div>
</form>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Tipps</h2>
    </div>
    
    <ul style="line-height: 2; color: #4A5568; padding: 20px;">
        <li><strong>Praxisname:</strong> Ihr offizieller Praxisname, z.B. "Praxis Dr. Maria Müller"</li>
        <li><strong>Untertitel:</strong> Ein kurzer, einprägsamer Slogan, z.B. "Ihre Gesundheit liegt uns am Herzen"</li>
        <li><strong>Hintergrund-Typ:</strong> Wählen Sie zwischen Volltonfarbe, Bild oder Farbverlauf</li>
        <li><strong>Höhe:</strong> Empfohlen: 300-500px für Desktop</li>
        <li><strong>Ausrichtung:</strong> Zentriert wirkt meist am professionellsten</li>
        <li><strong>Farben:</strong> Achten Sie auf guten Kontrast zwischen Text und Hintergrund</li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
