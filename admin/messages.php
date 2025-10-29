<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Nachrichten';
$success = '';
$error = '';

// Nachricht löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Nachricht erfolgreich gelöscht!';
            logActivity('message_delete', 'Nachricht ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Status ändern
if (isset($_GET['status']) && isset($_GET['id']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
            $stmt->execute([$_GET['status'], $_GET['id']]);
            $success = 'Status erfolgreich geändert!';
            logActivity('message_status', "Nachricht ID: {$_GET['id']} → {$_GET['status']}");
        } catch (PDOException $e) {
            $error = 'Fehler beim Ändern: ' . $e->getMessage();
        }
    }
}

// Nachrichten laden
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM contact_messages";
if ($filter !== 'all') {
    $sql .= " WHERE status = :status";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
if ($filter !== 'all') {
    $stmt->execute(['status' => $filter]);
} else {
    $stmt->execute();
}
$messages = $stmt->fetchAll();

// Statistiken
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
$newCount = $stmt->fetch()['count'];

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Nachrichten
    </div>
    <h1>💬 Nachrichten</h1>
    <p>Kontaktformular-Anfragen verwalten</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Alle Nachrichten (<?= count($messages) ?>)</h2>
        <div style="display: flex; gap: 10px;">
            <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-secondary' ?>">
                Alle
            </a>
            <a href="?filter=new" class="btn btn-sm <?= $filter === 'new' ? 'btn-primary' : 'btn-secondary' ?>">
                Neu (<?= $newCount ?>)
            </a>
            <a href="?filter=read" class="btn btn-sm <?= $filter === 'read' ? 'btn-primary' : 'btn-secondary' ?>">
                Gelesen
            </a>
            <a href="?filter=replied" class="btn btn-sm <?= $filter === 'replied' ? 'btn-primary' : 'btn-secondary' ?>">
                Beantwortet
            </a>
        </div>
    </div>
    
    <?php if (empty($messages)): ?>
        <p style="padding: 20px; color: #718096;">Keine Nachrichten vorhanden.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Von</th>
                    <th>Betreff</th>
                    <th>Nachricht</th>
                    <th>Datum</th>
                    <th>Status</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $msg): ?>
                    <tr style="<?= $msg['status'] === 'new' ? 'background: #EBF8FF;' : '' ?>">
                        <td>
                            <strong><?= escape($msg['name']) ?></strong><br>
                            <small><?= escape($msg['email']) ?></small>
                            <?php if ($msg['phone']): ?>
                                <br><small>📞 <?= escape($msg['phone']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= escape($msg['subject'] ?: '-') ?></td>
                        <td>
                            <?= escape(substr($msg['message'], 0, 100)) ?>
                            <?= strlen($msg['message']) > 100 ? '...' : '' ?>
                        </td>
                        <td>
                            <?= formatDate($msg['created_at']) ?><br>
                            <small><?= formatTime($msg['created_at']) ?></small>
                        </td>
                        <td>
                            <?php if ($msg['status'] === 'new'): ?>
                                <span class="badge badge-info">Neu</span>
                            <?php elseif ($msg['status'] === 'read'): ?>
                                <span class="badge badge-success">Gelesen</span>
                            <?php elseif ($msg['status'] === 'replied'): ?>
                                <span class="badge badge-success">Beantwortet</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Archiviert</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <?php if ($msg['status'] === 'new'): ?>
                                    <a href="?status=read&id=<?= $msg['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       class="btn btn-sm btn-success" title="Als gelesen markieren">✓</a>
                                <?php endif; ?>
                                
                                <a href="mailto:<?= escape($msg['email']) ?>?subject=Re: <?= escape($msg['subject']) ?>" 
                                   class="btn btn-sm btn-primary" title="Antworten">✉️</a>
                                
                                <?php if ($msg['status'] !== 'replied'): ?>
                                    <a href="?status=replied&id=<?= $msg['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       class="btn btn-sm btn-success" title="Als beantwortet markieren">💬</a>
                                <?php endif; ?>
                                
                                <a href="?delete=<?= $msg['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   class="btn btn-sm btn-danger delete-confirm" title="Löschen">🗑️</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
