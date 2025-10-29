<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

requireAdmin(); // Nur Admins dürfen Benutzer verwalten

$pageTitle = 'Benutzer verwalten';
$success = '';
$error = '';

// Benutzer löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        // Verhindere Selbstlöschung
        if ($_GET['delete'] == $_SESSION['user_id']) {
            $error = 'Sie können sich nicht selbst löschen!';
        } else {
            try {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$_GET['delete']]);
                $success = 'Benutzer erfolgreich gelöscht!';
                logActivity('user_delete', 'Benutzer ID: ' . $_GET['delete']);
            } catch (PDOException $e) {
                $error = 'Fehler beim Löschen: ' . $e->getMessage();
            }
        }
    }
}

// Benutzer hinzufügen/bearbeiten
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        $id = $_POST['id'] ?? null;
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'editor';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        try {
            if ($id) {
                // Update
                if ($password) {
                    // Passwort wurde geändert
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("
                        UPDATE users SET username = ?, email = ?, password_hash = ?, 
                        role = ?, is_active = ? WHERE id = ?
                    ");
                    $stmt->execute([$username, $email, $password_hash, $role, $is_active, $id]);
                } else {
                    // Passwort bleibt unverändert
                    $stmt = $pdo->prepare("
                        UPDATE users SET username = ?, email = ?, role = ?, is_active = ? WHERE id = ?
                    ");
                    $stmt->execute([$username, $email, $role, $is_active, $id]);
                }
                $success = 'Benutzer erfolgreich aktualisiert!';
                logActivity('user_update', "Benutzer: $username");
            } else {
                // Insert
                if (!$password) {
                    $error = 'Passwort ist erforderlich für neue Benutzer!';
                } else {
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password_hash, role, is_active) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$username, $email, $password_hash, $role, $is_active]);
                    $success = 'Benutzer erfolgreich hinzugefügt!';
                    logActivity('user_create', "Benutzer: $username");
                }
            }
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $error = 'Benutzername oder E-Mail bereits vergeben!';
            } else {
                $error = 'Fehler beim Speichern: ' . $e->getMessage();
            }
        }
    }
}

// Benutzer laden
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Bearbeiten-Modus
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch();
}

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Benutzer
    </div>
    <h1>👤 Benutzer verwalten</h1>
    <p>Admin-Benutzer und Zugriffsrechte</p>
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
            <h2 class="card-title">Alle Benutzer (<?= count($users) ?>)</h2>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Benutzername</th>
                    <th>E-Mail</th>
                    <th>Rolle</th>
                    <th>Letzter Login</th>
                    <th>Status</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <strong><?= escape($user['username']) ?></strong>
                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                <span class="badge badge-info">Sie</span>
                            <?php endif; ?>
                        </td>
                        <td><?= escape($user['email']) ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge badge-danger">Admin</span>
                            <?php elseif ($user['role'] === 'editor'): ?>
                                <span class="badge badge-success">Editor</span>
                            <?php else: ?>
                                <span class="badge badge-info">Viewer</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['last_login']): ?>
                                <?= formatDate($user['last_login']) ?>
                            <?php else: ?>
                                <span style="color: #A0AEC0;">Nie</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['is_active']): ?>
                                <span class="badge badge-success">Aktiv</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inaktiv</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $user['id'] ?>" class="btn btn-sm btn-primary">✏️ Bearbeiten</a>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $user['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   class="btn btn-sm btn-danger delete-confirm">🗑️ Löschen</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">
                <?= $editUser ? '✏️ Benutzer bearbeiten' : '➕ Neuer Benutzer' ?>
            </h2>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
            <?php if ($editUser): ?>
                <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username">Benutzername *</label>
                <input type="text" id="username" name="username" 
                       value="<?= escape($editUser['username'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">E-Mail *</label>
                <input type="email" id="email" name="email" 
                       value="<?= escape($editUser['email'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Passwort <?= $editUser ? '(leer lassen für keine Änderung)' : '*' ?></label>
                <input type="password" id="password" name="password" 
                       <?= !$editUser ? 'required' : '' ?>>
                <small>Mindestens 8 Zeichen empfohlen</small>
            </div>
            
            <div class="form-group">
                <label for="role">Rolle</label>
                <select id="role" name="role">
                    <option value="admin" <?= ($editUser['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                        Admin (Vollzugriff)
                    </option>
                    <option value="editor" <?= ($editUser['role'] ?? 'editor') === 'editor' ? 'selected' : '' ?>>
                        Editor (Inhalte bearbeiten)
                    </option>
                    <option value="viewer" <?= ($editUser['role'] ?? '') === 'viewer' ? 'selected' : '' ?>>
                        Viewer (Nur ansehen)
                    </option>
                </select>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" 
                           <?= ($editUser['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Aktiv (Benutzer kann sich anmelden)
                </label>
            </div>
            
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">
                    <?= $editUser ? '💾 Aktualisieren' : '➕ Hinzufügen' ?>
                </button>
                <?php if ($editUser): ?>
                    <a href="users.php" class="btn btn-secondary">Abbrechen</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Benutzerrollen</h2>
    </div>
    
    <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
        <h3 style="margin-bottom: 10px;">Admin:</h3>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Vollzugriff auf alle Funktionen</li>
            <li>Kann Benutzer verwalten</li>
            <li>Kann alle Einstellungen ändern</li>
        </ul>
        
        <h3 style="margin-bottom: 10px;">Editor:</h3>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Kann Inhalte erstellen und bearbeiten</li>
            <li>Kann News, Leistungen, Team verwalten</li>
            <li>Keine Benutzerverwaltung</li>
        </ul>
        
        <h3 style="margin-bottom: 10px;">Viewer:</h3>
        <ul style="margin-left: 20px;">
            <li>Nur Lesezugriff</li>
            <li>Kann Statistiken ansehen</li>
            <li>Kann keine Änderungen vornehmen</li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
