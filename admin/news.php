<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Aktuelles verwalten';
$success = '';
$error = '';

// Beitrag löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Beitrag erfolgreich gelöscht!';
            logActivity('news_delete', 'Beitrag ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Beitrag hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $content = $_POST['content'] ?? '';
        $excerpt = $_POST['excerpt'] ?? '';
        $author = $_POST['author'] ?? '';
        $category = $_POST['category'] ?? '';
        $tags = $_POST['tags'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $published_at = $_POST['published_at'] ?? date('Y-m-d H:i:s');
        
        // Bildupload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = handleFileUpload($_FILES['image']);
            if ($upload['success']) {
                $image = $upload['path'];
            } else {
                $error = $upload['error'];
            }
        } elseif ($id) {
            // Bestehendes Bild behalten
            $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            $image = $existing['image'] ?? '';
        }
        
        if (!$error) {
            try {
                if ($id) {
                    // Update
                    $stmt = $pdo->prepare("
                        UPDATE news SET 
                            title = ?, subtitle = ?, content = ?, excerpt = ?,
                            image = ?, author = ?, category = ?, tags = ?,
                            is_active = ?, is_featured = ?, published_at = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $title, $subtitle, $content, $excerpt,
                        $image, $author, $category, $tags,
                        $is_active, $is_featured, $published_at, $id
                    ]);
                    $success = 'Beitrag erfolgreich aktualisiert!';
                    logActivity('news_update', "Beitrag: $title");
                } else {
                    // Insert
                    $stmt = $pdo->prepare("
                        INSERT INTO news (
                            title, subtitle, content, excerpt, image,
                            author, category, tags, is_active, is_featured, published_at
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $title, $subtitle, $content, $excerpt, $image,
                        $author, $category, $tags, $is_active, $is_featured, $published_at
                    ]);
                    $success = 'Beitrag erfolgreich hinzugefügt!';
                    logActivity('news_create', "Beitrag: $title");
                }
            } catch (PDOException $e) {
                $error = 'Fehler beim Speichern: ' . $e->getMessage();
            }
        }
    }
}

// Beiträge laden
$stmt = $pdo->query("SELECT * FROM news ORDER BY published_at DESC");
$newsItems = $stmt->fetchAll();

// Bearbeiten-Modus
$editNews = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editNews = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Aktuelles
    </div>
    <h1>📰 Aktuelles verwalten</h1>
    <p>Verwalten Sie News und Blog-Beiträge</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Alle Beiträge (<?= count($newsItems) ?>)</h2>
        </div>
        
        <?php if (empty($newsItems)): ?>
            <p style="color: #718096;">Keine Beiträge vorhanden. Fügen Sie Ihren ersten Beitrag hinzu.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Titel</th>
                        <th>Kategorie</th>
                        <th>Datum</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($newsItems as $item): ?>
                        <tr>
                            <td>
                                <strong><?= escape($item['title']) ?></strong>
                                <?php if ($item['is_featured']): ?>
                                    <span class="badge badge-warning">Featured</span>
                                <?php endif; ?>
                            </td>
                            <td><?= escape($item['category']) ?></td>
                            <td><?= formatDate($item['published_at']) ?></td>
                            <td>
                                <?php if ($item['is_active']): ?>
                                    <span class="badge badge-success">Aktiv</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inaktiv</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?= $item['id'] ?>" class="btn btn-sm btn-primary">✏️</a>
                                <a href="?delete=<?= $item['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   class="btn btn-sm btn-danger delete-confirm">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <?= $editNews ? '✏️ Beitrag bearbeiten' : '➕ Neuer Beitrag' ?>
            </h2>
        </div>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editNews): ?>
                <input type="hidden" name="id" value="<?= $editNews['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Titel *</label>
                <input type="text" id="title" name="title" 
                       value="<?= escape($editNews['title'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="subtitle">Untertitel</label>
                <input type="text" id="subtitle" name="subtitle" 
                       value="<?= escape($editNews['subtitle'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="content">Inhalt *</label>
                <textarea id="content" name="content" rows="8" required><?= escape($editNews['content'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="excerpt">Kurzfassung</label>
                <textarea id="excerpt" name="excerpt" rows="3"><?= escape($editNews['excerpt'] ?? '') ?></textarea>
                <small>Wird in Übersichten angezeigt</small>
            </div>
            
            <div class="form-group">
                <label for="image">Bild</label>
                <input type="file" id="image" name="image" accept="image/*">
                <?php if ($editNews && $editNews['image']): ?>
                    <small>Aktuelles Bild: <?= escape(basename($editNews['image'])) ?></small>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="author">Autor</label>
                <input type="text" id="author" name="author" 
                       value="<?= escape($editNews['author'] ?? $_SESSION['username']) ?>">
            </div>
            
            <div class="form-group">
                <label for="category">Kategorie</label>
                <input type="text" id="category" name="category" 
                       value="<?= escape($editNews['category'] ?? '') ?>"
                       placeholder="z.B. Gesundheitstipps">
            </div>
            
            <div class="form-group">
                <label for="tags">Tags</label>
                <input type="text" id="tags" name="tags" 
                       value="<?= escape($editNews['tags'] ?? '') ?>"
                       placeholder="Tag1, Tag2, Tag3">
            </div>
            
            <div class="form-group">
                <label for="published_at">Veröffentlichungsdatum</label>
                <input type="datetime-local" id="published_at" name="published_at" 
                       value="<?= $editNews ? date('Y-m-d\TH:i', strtotime($editNews['published_at'])) : date('Y-m-d\TH:i') ?>">
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editNews['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_featured" value="1" 
                           <?= ($editNews['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    Als Featured markieren
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editNews ? '💾 Aktualisieren' : '➕ Veröffentlichen' ?>
                </button>
                <?php if ($editNews): ?>
                    <a href="news.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
