<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'SEO-Einstellungen';
$success = '';
$error = '';

// SEO-Einstellungen speichern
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
            $success = 'SEO-Einstellungen erfolgreich gespeichert!';
            logActivity('seo_update', 'SEO-Einstellungen wurden aktualisiert');
        } catch (Exception $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// SEO-Einstellungen laden
$seoSettings = getSettingsByCategory('seo');

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / SEO
    </div>
    <h1>🔍 SEO-Einstellungen</h1>
    <p>Suchmaschinenoptimierung für Ihre Website</p>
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
            <h2 class="card-title">Meta-Tags</h2>
        </div>
        
        <div class="form-group">
            <label for="meta_description">Meta-Beschreibung</label>
            <textarea id="meta_description" name="meta_description" rows="3"><?= escape(getSetting('meta_description', '')) ?></textarea>
            <small>Empfohlen: 150-160 Zeichen. Wird in Suchergebnissen angezeigt.</small>
        </div>
        
        <div class="form-group">
            <label for="meta_keywords">Meta-Keywords</label>
            <input type="text" id="meta_keywords" name="meta_keywords" 
                   value="<?= escape(getSetting('meta_keywords', '')) ?>"
                   placeholder="Arzt, Praxis, Gesundheit, ...">
            <small>Kommagetrennte Schlüsselwörter (weniger wichtig für moderne Suchmaschinen)</small>
        </div>
        
        <div class="form-group">
            <label for="meta_author">Meta-Author</label>
            <input type="text" id="meta_author" name="meta_author" 
                   value="<?= escape(getSetting('meta_author', '')) ?>">
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Open Graph (Social Media)</h2>
        </div>
        
        <div class="form-group">
            <label for="og_image">Open Graph Bild-URL</label>
            <input type="url" id="og_image" name="og_image" 
                   value="<?= escape(getSetting('og_image', '')) ?>"
                   placeholder="https://ihre-domain.de/images/og-image.jpg">
            <small>Wird angezeigt, wenn Ihre Website auf Social Media geteilt wird. Empfohlen: 1200x630px</small>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Favicon</h2>
        </div>
        
        <div class="form-group">
            <label for="favicon">Favicon-URL</label>
            <input type="url" id="favicon" name="favicon" 
                   value="<?= escape(getSetting('favicon', '')) ?>"
                   placeholder="/favicon.ico">
            <small>Das kleine Icon im Browser-Tab. Format: .ico, .png (32x32px oder 16x16px)</small>
        </div>
    </div>
    
    <div style="margin-top: 20px;">
        <button type="submit" class="btn btn-primary">💾 SEO-Einstellungen speichern</button>
        <a href="index.php" class="btn btn-secondary">Abbrechen</a>
    </div>
</form>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 SEO-Tipps</h2>
    </div>
    
    <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
        <h3 style="margin-bottom: 10px;">Meta-Beschreibung:</h3>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Fassen Sie den Inhalt Ihrer Website in 150-160 Zeichen zusammen</li>
            <li>Verwenden Sie relevante Keywords natürlich</li>
            <li>Machen Sie neugierig und motivieren Sie zum Klicken</li>
            <li>Beispiel: "Praxis Dr. Kleiber in Musterstadt - Ihre Hausarztpraxis für die ganze Familie. Moderne Diagnostik, persönliche Betreuung. Jetzt Termin vereinbaren!"</li>
        </ul>
        
        <h3 style="margin-bottom: 10px;">Open Graph Bild:</h3>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Optimale Größe: 1200x630 Pixel</li>
            <li>Format: JPG oder PNG</li>
            <li>Zeigen Sie Ihr Logo oder ein repräsentatives Praxisbild</li>
            <li>Vermeiden Sie zu viel Text im Bild</li>
        </ul>
        
        <h3 style="margin-bottom: 10px;">Weitere SEO-Maßnahmen:</h3>
        <ul style="margin-left: 20px;">
            <li>Erstellen Sie regelmäßig neue Inhalte (News/Blog)</li>
            <li>Verwenden Sie aussagekräftige Überschriften</li>
            <li>Optimieren Sie Bilder (Dateigröße und Alt-Texte)</li>
            <li>Sorgen Sie für schnelle Ladezeiten</li>
            <li>Stellen Sie sicher, dass Ihre Website mobilfreundlich ist</li>
            <li>Registrieren Sie Ihre Website bei Google Search Console</li>
            <li>Erstellen Sie eine XML-Sitemap</li>
        </ul>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">🔗 Nützliche Tools</h2>
    </div>
    
    <div style="padding: 20px;">
        <ul style="line-height: 2;">
            <li><a href="https://search.google.com/search-console" target="_blank">Google Search Console</a> - Website bei Google registrieren</li>
            <li><a href="https://pagespeed.web.dev/" target="_blank">PageSpeed Insights</a> - Ladegeschwindigkeit testen</li>
            <li><a href="https://search.google.com/test/mobile-friendly" target="_blank">Mobile-Friendly Test</a> - Mobiloptimierung prüfen</li>
            <li><a href="https://www.opengraph.xyz/" target="_blank">Open Graph Preview</a> - Social Media Vorschau testen</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
