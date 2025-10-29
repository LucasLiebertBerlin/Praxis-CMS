<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Team verwalten';
$success = '';
$error = '';

// Team-Mitglied löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM team_members WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Team-Mitglied erfolgreich gelöscht!';
            logActivity('team_delete', 'Team-Mitglied ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Team-Mitglied hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? '';
        $position = $_POST['position'] ?? '';
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $specializations = $_POST['specializations'] ?? '';
        $qualifications = $_POST['qualifications'] ?? '';
        $sort_order = $_POST['sort_order'] ?? 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $social_linkedin = $_POST['social_linkedin'] ?? '';
        $social_xing = $_POST['social_xing'] ?? '';
        
        try {
            if ($id) {
                // Update
                $stmt = $pdo->prepare("
                    UPDATE team_members SET 
                        name = ?, position = ?, title = ?, description = ?,
                        email = ?, phone = ?, specializations = ?, qualifications = ?,
                        sort_order = ?, is_active = ?, social_linkedin = ?, social_xing = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $name, $position, $title, $description,
                    $email, $phone, $specializations, $qualifications,
                    $sort_order, $is_active, $social_linkedin, $social_xing, $id
                ]);
                $success = 'Team-Mitglied erfolgreich aktualisiert!';
                logActivity('team_update', "Team-Mitglied: $name");
            } else {
                // Insert
                $stmt = $pdo->prepare("
                    INSERT INTO team_members (
                        name, position, title, description, email, phone,
                        specializations, qualifications, sort_order, is_active,
                        social_linkedin, social_xing
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $name, $position, $title, $description, $email, $phone,
                    $specializations, $qualifications, $sort_order, $is_active,
                    $social_linkedin, $social_xing
                ]);
                $success = 'Team-Mitglied erfolgreich hinzugefügt!';
                logActivity('team_create', "Team-Mitglied: $name");
            }
        } catch (PDOException $e) {
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Team-Mitglieder laden
$stmt = $pdo->query("SELECT * FROM team_members ORDER BY sort_order ASC, id DESC");
$teamMembers = $stmt->fetchAll();

// Bearbeiten-Modus
$editMember = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM team_members WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editMember = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Team
    </div>
    <h1>👥 Team verwalten</h1>
    <p>Verwalten Sie Ihre Praxis-Mitarbeiter</p>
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
            <h2 class="card-title">Alle Team-Mitglieder (<?= count($teamMembers) ?>)</h2>
        </div>
        
        <?php if (empty($teamMembers)): ?>
            <p style="color: #718096;">Keine Team-Mitglieder vorhanden. Fügen Sie Ihr erstes Team-Mitglied hinzu.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Kontakt</th>
                        <th>Reihenfolge</th>
                        <th>Status</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($teamMembers as $member): ?>
                        <tr>
                            <td>
                                <strong><?= escape($member['title'] ? $member['title'] . ' ' : '') ?><?= escape($member['name']) ?></strong>
                            </td>
                            <td><?= escape($member['position']) ?></td>
                            <td>
                                <?php if ($member['email']): ?>
                                    <?= escape($member['email']) ?><br>
                                <?php endif; ?>
                                <?php if ($member['phone']): ?>
                                    <?= escape($member['phone']) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= $member['sort_order'] ?></td>
                            <td>
                                <?php if ($member['is_active']): ?>
                                    <span class="badge badge-success">Aktiv</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inaktiv</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="?edit=<?= $member['id'] ?>" class="btn btn-sm btn-primary">✏️ Bearbeiten</a>
                                <a href="?delete=<?= $member['id'] ?>&token=<?= generateCsrfToken() ?>" 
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
                <?= $editMember ? '✏️ Mitglied bearbeiten' : '➕ Neues Mitglied' ?>
            </h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editMember): ?>
                <input type="hidden" name="id" value="<?= $editMember['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="title">Titel (z.B. Dr. med.)</label>
                <input type="text" id="title" name="title" 
                       value="<?= escape($editMember['title'] ?? '') ?>"
                       placeholder="Dr. med.">
            </div>
            
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" 
                       value="<?= escape($editMember['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="position">Position *</label>
                <input type="text" id="position" name="position" 
                       value="<?= escape($editMember['position'] ?? '') ?>" 
                       placeholder="z.B. Fachärztin für Allgemeinmedizin" required>
            </div>
            
            <div class="form-group">
                <label for="description">Beschreibung</label>
                <textarea id="description" name="description" rows="4"><?= escape($editMember['description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="email">E-Mail</label>
                <input type="email" id="email" name="email" 
                       value="<?= escape($editMember['email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="phone">Telefon</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?= escape($editMember['phone'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="specializations">Spezialisierungen</label>
                <textarea id="specializations" name="specializations" rows="3"><?= escape($editMember['specializations'] ?? '') ?></textarea>
                <small>Eine pro Zeile</small>
            </div>
            
            <div class="form-group">
                <label for="qualifications">Qualifikationen</label>
                <textarea id="qualifications" name="qualifications" rows="3"><?= escape($editMember['qualifications'] ?? '') ?></textarea>
                <small>Eine pro Zeile</small>
            </div>
            
            <div class="form-group">
                <label for="social_linkedin">LinkedIn-Profil</label>
                <input type="url" id="social_linkedin" name="social_linkedin" 
                       value="<?= escape($editMember['social_linkedin'] ?? '') ?>"
                       placeholder="https://linkedin.com/in/...">
            </div>
            
            <div class="form-group">
                <label for="social_xing">Xing-Profil</label>
                <input type="url" id="social_xing" name="social_xing" 
                       value="<?= escape($editMember['social_xing'] ?? '') ?>"
                       placeholder="https://xing.com/profile/...">
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sortierung</label>
                <input type="number" id="sort_order" name="sort_order" 
                       value="<?= escape($editMember['sort_order'] ?? 0) ?>">
                <small>Niedrigere Zahlen erscheinen zuerst</small>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editMember['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Aktiv (auf Website anzeigen)
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editMember ? '💾 Aktualisieren' : '➕ Hinzufügen' ?>
                </button>
                <?php if ($editMember): ?>
                    <a href="team.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
