<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Bewertungen verwalten';
$success = '';
$error = '';

// Bewertung löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Bewertung erfolgreich gelöscht!';
            logActivity('testimonial_delete', 'Bewertung ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Bewertung hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $patient_name = $_POST['patient_name'] ?? '';
        $patient_initials = $_POST['patient_initials'] ?? '';
        $rating = $_POST['rating'] ?? 5;
        $comment = $_POST['comment'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        try {
            if ($id) {
                $stmt = $pdo->prepare("
                    UPDATE testimonials SET patient_name = ?, patient_initials = ?, 
                    rating = ?, comment = ?, is_active = ?, is_featured = ? WHERE id = ?
                ");
                $stmt->execute([$patient_name, $patient_initials, $rating, $comment, $is_active, $is_featured, $id]);
                $success = 'Bewertung erfolgreich aktualisiert!';
                logActivity('testimonial_update', "Bewertung von: $patient_name");
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO testimonials (patient_name, patient_initials, rating, comment, is_active, is_featured) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$patient_name, $patient_initials, $rating, $comment, $is_active, $is_featured]);
                $success = 'Bewertung erfolgreich hinzugefügt!';
                logActivity('testimonial_create', "Bewertung von: $patient_name");
            }
        } catch (PDOException $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Bewertungen laden
$stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC");
$testimonials = $stmt->fetchAll();

// Bearbeiten-Modus
$editTestimonial = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editTestimonial = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Bewertungen
    </div>
    <h1>⭐ Bewertungen verwalten</h1>
    <p>Patientenbewertungen und Testimonials</p>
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
            <h2 class="card-title">Alle Bewertungen (<?= count($testimonials) ?>)</h2>
        </div>
        
        <?php if (empty($testimonials)): ?>
            <p style="color: #718096; padding: 20px;">Keine Bewertungen vorhanden.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Bewertung</th>
                        <th>Kommentar</th>
                        <th>Datum</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $test): ?>
                        <tr>
                            <td>
                                <strong><?= escape($test['patient_name']) ?></strong>
                                <?php if ($test['patient_initials']): ?>
                                    <br><small>(<?= escape($test['patient_initials']) ?>)</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <?= $i < $test['rating'] ? '⭐' : '☆' ?>
                                <?php endfor; ?>
                            </td>
                            <td><?= escape(substr($test['comment'], 0, 50)) ?>...</td>
                            <td><?= formatDate($test['created_at']) ?></td>
                            <td>
                                <?php if ($test['is_active']): ?>
                                    <span class="badge badge-success">Aktiv</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inaktiv</span>
                                <?php endif; ?>
                                <?php if ($test['is_featured']): ?>
                                    <span class="badge badge-warning">Featured</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?= $test['id'] ?>" class="btn btn-sm btn-primary">✏️</a>
                                <a href="?delete=<?= $test['id'] ?>&token=<?= generateCsrfToken() ?>" 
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
                <?= $editTestimonial ? '✏️ Bewertung bearbeiten' : '➕ Neue Bewertung' ?>
            </h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editTestimonial): ?>
                <input type="hidden" name="id" value="<?= $editTestimonial['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="patient_name">Patientenname *</label>
                <input type="text" id="patient_name" name="patient_name" 
                       value="<?= escape($editTestimonial['patient_name'] ?? '') ?>" required>
                <small>Vollständiger Name oder anonym</small>
            </div>
            
            <div class="form-group">
                <label for="patient_initials">Initialen (optional)</label>
                <input type="text" id="patient_initials" name="patient_initials" 
                       value="<?= escape($editTestimonial['patient_initials'] ?? '') ?>"
                       placeholder="z.B. M.M.">
                <small>Für anonymisierte Darstellung</small>
            </div>
            
            <div class="form-group">
                <label for="rating">Bewertung (Sterne)</label>
                <select id="rating" name="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= ($editTestimonial['rating'] ?? 5) == $i ? 'selected' : '' ?>>
                            <?= str_repeat('⭐', $i) ?> (<?= $i ?> Stern<?= $i > 1 ? 'e' : '' ?>)
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="comment">Kommentar *</label>
                <textarea id="comment" name="comment" rows="6" required><?= escape($editTestimonial['comment'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editTestimonial['is_active'] ?? 0) ? 'checked' : '' ?>>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_featured" value="1" 
                           <?= ($editTestimonial['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    Als Featured markieren
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editTestimonial ? '💾 Aktualisieren' : '➕ Hinzufügen' ?>
                </button>
                <?php if ($editTestimonial): ?>
                    <a href="testimonials.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Hinweise</h2>
    </div>
    
    <ul style="line-height: 2; color: #4A5568; padding: 20px;">
        <li><strong>Datenschutz:</strong> Veröffentlichen Sie nur Bewertungen mit Einwilligung der Patienten</li>
        <li><strong>Anonymisierung:</strong> Nutzen Sie Initialen statt vollständiger Namen</li>
        <li><strong>Moderation:</strong> Prüfen Sie Bewertungen vor der Freischaltung</li>
        <li><strong>Featured:</strong> Heben Sie besonders aussagekräftige Bewertungen hervor</li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
