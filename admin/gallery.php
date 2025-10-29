<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Galerie verwalten';
$success = '';
$error = '';

// Bild löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $image = $stmt->fetch();
            
            // Datei löschen
            if ($image && file_exists(BASE_PATH . '/' . $image['image'])) {
                unlink(BASE_PATH . '/' . $image['image']);
            }
            
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Bild erfolgreich gelöscht!';
            logActivity('gallery_delete', 'Bild ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Bild hinzufügen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $category = $_POST['category'] ?? '';
        $sort_order = $_POST['sort_order'] ?? 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Bildupload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = handleFileUpload($_FILES['image']);
            if ($upload['success']) {
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO gallery (title, description, image, category, sort_order, is_active) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$title, $description, $upload['path'], $category, $sort_order, $is_active]);
                    $success = 'Bild erfolgreich hochgeladen!';
                    logActivity('gallery_create', "Bild: $title");
                } catch (PDOException $e) {
                    $error = 'Fehler beim Speichern: ' . $e->getMessage();
                }
            } else {
                $error = $upload['error'];
            }
        } else {
            $error = 'Bitte wählen Sie ein Bild aus.';
        }
    }
}

// Bilder laden
$stmt = $pdo->query("SELECT * FROM gallery ORDER BY sort_order ASC, created_at DESC");
$images = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Galerie
    </div>
    <h1>🖼️ Galerie verwalten</h1>
    <p>Praxisbilder und Impressionen</p>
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
            <h2 class="card-title">Alle Bilder (<?= count($images) ?>)</h2>
        </div>
        
        <?php if (empty($images)): ?>
            <p style="color: #718096; padding: 20px;">Keine Bilder vorhanden. Laden Sie Ihr erstes Bild hoch.</p>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; padding: 20px;">
                <?php foreach ($images as $img): ?>
                    <div style="border: 1px solid #E2E8F0; padding: 10px;">
                        <img src="../<?= escape($img['image']) ?>" 
                             alt="<?= escape($img['title']) ?>" 
                             style="width: 100%; height: 150px; object-fit: cover; margin-bottom: 10px;">
                        <div style="font-weight: 600; margin-bottom: 5px;"><?= escape($img['title']) ?></div>
                        <?php if ($img['category']): ?>
                            <div style="font-size: 12px; color: #718096; margin-bottom: 10px;">
                                <?= escape($img['category']) ?>
                            </div>
                        <?php endif; ?>
                        <div style="display: flex; gap: 5px;">
                            <a href="?delete=<?= $img['id'] ?>&token=<?= generateCsrfToken() ?>" 
                               class="btn btn-sm btn-danger delete-confirm">🗑️ Löschen</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">➕ Neues Bild hochladen</h2>
        </div>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            
            <div class="form-group">
                <label for="image">Bild auswählen *</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <small>Max. 5 MB, JPG, PNG, GIF, WebP</small>
            </div>
            
            <div class="form-group">
                <label for="title">Titel *</label>
                <input type="text" id="title" name="title" required
                       placeholder="z.B. Wartezimmer">
            </div>
            
            <div class="form-group">
                <label for="description">Beschreibung</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Optionale Beschreibung"></textarea>
            </div>
            
            <div class="form-group">
                <label for="category">Kategorie</label>
                <input type="text" id="category" name="category"
                       placeholder="z.B. Praxisräume">
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sortierung</label>
                <input type="number" id="sort_order" name="sort_order" value="0">
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" checked>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">📤 Hochladen</button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Tipps für gute Praxisfotos</h2>
    </div>
    
    <ul style="line-height: 2; color: #4A5568; padding: 20px;">
        <li><strong>Beleuchtung:</strong> Nutzen Sie natürliches Licht oder gute Beleuchtung</li>
        <li><strong>Aufräumen:</strong> Achten Sie auf Ordnung und Sauberkeit</li>
        <li><strong>Perspektive:</strong> Fotografieren Sie aus Patientenperspektive</li>
        <li><strong>Personen:</strong> Holen Sie Einwilligung ein, bevor Sie Personen fotografieren</li>
        <li><strong>Qualität:</strong> Verwenden Sie hochauflösende Bilder</li>
        <li><strong>Vielfalt:</strong> Zeigen Sie verschiedene Bereiche (Wartezimmer, Behandlungsräume, Team)</li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
