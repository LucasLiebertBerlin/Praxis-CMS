<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Design-Einstellungen';
$success = '';
$error = '';

// Design-Einstellungen speichern
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_design'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token' && $key !== 'save_design') {
                    setSetting($key, $value);
                }
            }
            $success = 'Design-Einstellungen erfolgreich gespeichert!';
            logActivity('design_update', 'Design-Einstellungen wurden aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Design-Einstellungen laden
$designCategories = ['hero', 'design', 'typography', 'layout', 'header', 'navigation', 'footer'];
$designSettings = [];
foreach ($designCategories as $cat) {
    $designSettings[$cat] = getSettingsByCategory($cat);
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Design
    </div>
    <h1>🎨 Design-Einstellungen</h1>
    <p>Passen Sie das Aussehen Ihrer Website an</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
    
    <!-- Hero-Bereich -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎯 Hero-Bereich</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['hero'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'color'): ?>
                        <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php elseif ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>" step="any">
                    <?php elseif ($setting['setting_type'] === 'select'): ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Farben -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🎨 Farben</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['design'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                           value="<?= escape($setting['setting_value']) ?>">
                    <small><?= escape($setting['setting_value']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Typografie -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📝 Typografie</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['typography'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>" step="any">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Layout -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📐 Layout</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['layout'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>" step="any">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Header -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📋 Header</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['header'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'boolean'): ?>
                        <label class="toggle-switch">
                            <input type="checkbox" name="<?= escape($setting['setting_key']) ?>" 
                                   value="1" <?= $setting['setting_value'] == '1' ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    <?php elseif ($setting['setting_type'] === 'color'): ?>
                        <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php elseif ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Navigation -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">🧭 Navigation</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['navigation'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'color'): ?>
                        <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📄 Footer</h2>
        </div>
        
        <div class="form-row">
            <?php foreach ($designSettings['footer'] ?? [] as $setting): ?>
                <div class="form-group">
                    <label for="<?= escape($setting['setting_key']) ?>">
                        <?= escape($setting['description'] ?? $setting['setting_key']) ?>
                    </label>
                    
                    <?php if ($setting['setting_type'] === 'boolean'): ?>
                        <label class="toggle-switch">
                            <input type="checkbox" name="<?= escape($setting['setting_key']) ?>" 
                                   value="1" <?= $setting['setting_value'] == '1' ? 'checked' : '' ?>>
                            <span class="toggle-slider"></span>
                        </label>
                    <?php elseif ($setting['setting_type'] === 'color'): ?>
                        <input type="color" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php elseif ($setting['setting_type'] === 'number'): ?>
                        <input type="number" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php else: ?>
                        <input type="text" name="<?= escape($setting['setting_key']) ?>" 
                               value="<?= escape($setting['setting_value']) ?>">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" name="save_design" class="btn btn-primary">
            💾 Design speichern
        </button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
        <a href="../index.php" target="_blank" class="btn btn-secondary">👁️ Vorschau ansehen</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
