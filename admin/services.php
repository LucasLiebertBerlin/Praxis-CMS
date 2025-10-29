<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Leistungen verwalten';
$success = '';
$error = '';

// Leistung löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Leistung erfolgreich gelöscht!';
            logActivity('service_delete', 'Leistung ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Leistung hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $description = $_POST['description'] ?? '';
        $icon = $_POST['icon'] ?? '⚕️';
        $category = $_POST['category'] ?? '';
        $price = $_POST['price'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $color = $_POST['color'] ?? '';
        $link_url = $_POST['link_url'] ?? '';
        $link_text = $_POST['link_text'] ?? '';
        $sort_order = $_POST['sort_order'] ?? 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        try {
            if ($id) {
                // Update
                $stmt = $pdo->prepare("
                    UPDATE services SET 
                        title = ?, subtitle = ?, description = ?, icon = ?, 
                        category = ?, price = ?, duration = ?, color = ?,
                        link_url = ?, link_text = ?, sort_order = ?, is_active = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $title, $subtitle, $description, $icon, 
                    $category, $price, $duration, $color,
                    $link_url, $link_text, $sort_order, $is_active, $id
                ]);
                $success = 'Leistung erfolgreich aktualisiert!';
                logActivity('service_update', "Leistung: $title");
            } else {
                // Insert
                $stmt = $pdo->prepare("
                    INSERT INTO services (
                        title, subtitle, description, icon, category, 
                        price, duration, color, link_url, link_text, 
                        sort_order, is_active
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $title, $subtitle, $description, $icon, $category,
                    $price, $duration, $color, $link_url, $link_text,
                    $sort_order, $is_active
                ]);
                $success = 'Leistung erfolgreich hinzugefügt!';
                logActivity('service_create', "Leistung: $title");
            }
        } catch (PDOException $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Leistungen laden
$stmt = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC, id DESC");
$services = $stmt->fetchAll();

// Bearbeiten-Modus
$editService = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editService = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Leistungen
    </div>
    <h1>⚕️ Leistungen verwalten</h1>
    <p>Verwalten Sie Ihre medizinischen Leistungen und Dienstleistungen</p>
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
            <h2 class="card-title">Alle Leistungen (<?= count($services) ?>)</h2>
        </div>
        
        <?php if (empty($services)): ?>
            <p style="color: #718096;">Keine Leistungen vorhanden. Fügen Sie Ihre erste Leistung hinzu.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Titel</th>
                        <th>Kategorie</th>
                        <th>Reihenfolge</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td style="font-size: 24px;"><?= escape($service['icon']) ?></td>
                            <td>
                                <strong><?= escape($service['title']) ?></strong>
                                <?php if ($service['subtitle']): ?>
                                    <br><small style="color: #718096;"><?= escape($service['subtitle']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= escape($service['category']) ?></td>
                            <td><?= $service['sort_order'] ?></td>
                            <td>
                                <?php if ($service['is_active']): ?>
                                    <span class="badge badge-success">Aktiv</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inaktiv</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?= $service['id'] ?>" class="btn btn-sm btn-primary">✏️ Bearbeiten</a>
                                <a href="?delete=<?= $service['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   class="btn btn-sm btn-danger delete-confirm">🗑️ Löschen</a>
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
                <?= $editService ? '✏️ Leistung bearbeiten' : '➕ Neue Leistung' ?>
            </h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editService): ?>
                <input type="hidden" name="id" value="<?= $editService['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Titel *</label>
                <input type="text" id="title" name="title" 
                       value="<?= escape($editService['title'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="subtitle">Untertitel</label>
                <input type="text" id="subtitle" name="subtitle" 
                       value="<?= escape($editService['subtitle'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Beschreibung</label>
                <textarea id="description" name="description" rows="4"><?= escape($editService['description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="icon">Icon/Emoji</label>
                <input type="text" id="icon" name="icon" 
                       value="<?= escape($editService['icon'] ?? '⚕️') ?>"
                       placeholder="⚕️">
                <small>Emoji oder Unicode-Symbol</small>
            </div>
            
            <div class="form-group">
                <label for="category">Kategorie</label>
                <input type="text" id="category" name="category" 
                       value="<?= escape($editService['category'] ?? '') ?>"
                       placeholder="z.B. Hauptleistungen">
            </div>
            
            <div class="form-group">
                <label for="price">Preis</label>
                <input type="text" id="price" name="price" 
                       value="<?= escape($editService['price'] ?? '') ?>"
                       placeholder="z.B. ab 50€">
            </div>
            
            <div class="form-group">
                <label for="duration">Dauer</label>
                <input type="text" id="duration" name="duration" 
                       value="<?= escape($editService['duration'] ?? '') ?>"
                       placeholder="z.B. 30 Minuten">
            </div>
            
            <div class="form-group">
                <label for="color">Farbe (optional)</label>
                <input type="color" id="color" name="color" 
                       value="<?= escape($editService['color'] ?? '#2C7A7B') ?>">
            </div>
            
            <div class="form-group">
                <label for="link_url">Link-URL</label>
                <input type="url" id="link_url" name="link_url" 
                       value="<?= escape($editService['link_url'] ?? '') ?>"
                       placeholder="https://...">
            </div>
            
            <div class="form-group">
                <label for="link_text">Link-Text</label>
                <input type="text" id="link_text" name="link_text" 
                       value="<?= escape($editService['link_text'] ?? '') ?>"
                       placeholder="Mehr erfahren">
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sortierung</label>
                <input type="number" id="sort_order" name="sort_order" 
                       value="<?= escape($editService['sort_order'] ?? 0) ?>">
                <small>Niedrigere Zahlen erscheinen zuerst</small>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editService['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editService ? '💾 Aktualisieren' : '➕ Hinzufügen' ?>
                </button>
                <?php if ($editService): ?>
                    <a href="services.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
