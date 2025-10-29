<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'FAQs verwalten';
$success = '';
$error = '';

// FAQ löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'FAQ erfolgreich gelöscht!';
            logActivity('faq_delete', 'FAQ ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// FAQ hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $question = $_POST['question'] ?? '';
        $answer = $_POST['answer'] ?? '';
        $category = $_POST['category'] ?? '';
        $sort_order = $_POST['sort_order'] ?? 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        try {
            if ($id) {
                $stmt = $pdo->prepare("
                    UPDATE faqs SET question = ?, answer = ?, category = ?, 
                    sort_order = ?, is_active = ? WHERE id = ?
                ");
                $stmt->execute([$question, $answer, $category, $sort_order, $is_active, $id]);
                $success = 'FAQ erfolgreich aktualisiert!';
                logActivity('faq_update', "FAQ: $question");
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO faqs (question, answer, category, sort_order, is_active) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$question, $answer, $category, $sort_order, $is_active]);
                $success = 'FAQ erfolgreich hinzugefügt!';
                logActivity('faq_create', "FAQ: $question");
            }
        } catch (PDOException $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// FAQs laden
$stmt = $pdo->query("SELECT * FROM faqs ORDER BY category, sort_order ASC");
$faqs = $stmt->fetchAll();

// Bearbeiten-Modus
$editFaq = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editFaq = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / FAQs
    </div>
    <h1>❓ FAQs verwalten</h1>
    <p>Häufig gestellte Fragen und Antworten</p>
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
            <h2 class="card-title">Alle FAQs (<?= count($faqs) ?>)</h2>
        </div>
        
        <?php if (empty($faqs)): ?>
            <p style="color: #718096; padding: 20px;">Keine FAQs vorhanden. Fügen Sie Ihre erste FAQ hinzu.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Frage</th>
                        <th>Kategorie</th>
                        <th>Reihenfolge</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td><strong><?= escape($faq['question']) ?></strong></td>
                            <td><?= escape($faq['category']) ?></td>
                            <td><?= $faq['sort_order'] ?></td>
                            <td>
                                <?php if ($faq['is_active']): ?>
                                    <span class="badge badge-success">Aktiv</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inaktiv</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?= $faq['id'] ?>" class="btn btn-sm btn-primary">✏️</a>
                                <a href="?delete=<?= $faq['id'] ?>&token=<?= generateCsrfToken() ?>" 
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
                <?= $editFaq ? '✏️ FAQ bearbeiten' : '➕ Neue FAQ' ?>
            </h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editFaq): ?>
                <input type="hidden" name="id" value="<?= $editFaq['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="question">Frage *</label>
                <input type="text" id="question" name="question" 
                       value="<?= escape($editFaq['question'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="answer">Antwort *</label>
                <textarea id="answer" name="answer" rows="6" required><?= escape($editFaq['answer'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="category">Kategorie</label>
                <input type="text" id="category" name="category" 
                       value="<?= escape($editFaq['category'] ?? '') ?>"
                       placeholder="z.B. Termine, Allgemein">
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sortierung</label>
                <input type="number" id="sort_order" name="sort_order" 
                       value="<?= escape($editFaq['sort_order'] ?? 0) ?>">
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editFaq['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editFaq ? '💾 Aktualisieren' : '➕ Hinzufügen' ?>
                </button>
                <?php if ($editFaq): ?>
                    <a href="faqs.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
