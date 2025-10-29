<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Termine verwalten';
$success = '';
$error = '';

// Termin löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Termin erfolgreich gelöscht!';
            logActivity('appointment_delete', 'Termin ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Status ändern
if (isset($_GET['status']) && isset($_GET['id']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
            $stmt->execute([$_GET['status'], $_GET['id']]);
            $success = 'Status erfolgreich geändert!';
            logActivity('appointment_status', "Termin ID: {$_GET['id']} → {$_GET['status']}");
        } catch (PDOException $e) {
            $error = 'Fehler beim Ändern: ' . $e->getMessage();
        }
    }
}

// Termine laden
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM appointments";
if ($filter !== 'all') {
    $sql .= " WHERE status = :status";
}
$sql .= " ORDER BY preferred_date DESC, preferred_time DESC";

$stmt = $pdo->prepare($sql);
if ($filter !== 'all') {
    $stmt->execute(['status' => $filter]);
} else {
    $stmt->execute();
}
$appointments = $stmt->fetchAll();

// Statistiken
$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'");
$pendingCount = $stmt->fetch()['count'];

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Termine
    </div>
    <h1>📅 Termine verwalten</h1>
    <p>Terminanfragen und Buchungen</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Alle Termine (<?= count($appointments) ?>)</h2>
        <div style="display: flex; gap: 10px;">
            <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-secondary' ?>">
                Alle
            </a>
            <a href="?filter=pending" class="btn btn-sm <?= $filter === 'pending' ? 'btn-primary' : 'btn-secondary' ?>">
                Offen (<?= $pendingCount ?>)
            </a>
            <a href="?filter=confirmed" class="btn btn-sm <?= $filter === 'confirmed' ? 'btn-primary' : 'btn-secondary' ?>">
                Bestätigt
            </a>
            <a href="?filter=completed" class="btn btn-sm <?= $filter === 'completed' ? 'btn-primary' : 'btn-secondary' ?>">
                Abgeschlossen
            </a>
            <a href="?filter=cancelled" class="btn btn-sm <?= $filter === 'cancelled' ? 'btn-primary' : 'btn-secondary' ?>">
                Abgesagt
            </a>
        </div>
    </div>
    
    <?php if (empty($appointments)): ?>
        <p style="padding: 20px; color: #718096;">Keine Termine vorhanden.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Kontakt</th>
                    <th>Wunschtermin</th>
                    <th>Grund</th>
                    <th>Status</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $apt): ?>
                    <tr style="<?= $apt['status'] === 'pending' ? 'background: #FEF3C7;' : '' ?>">
                        <td><strong><?= escape($apt['patient_name']) ?></strong></td>
                        <td>
                            <?= escape($apt['patient_email']) ?><br>
                            <small>📞 <?= escape($apt['patient_phone']) ?></small>
                        </td>
                        <td>
                            <?= formatDate($apt['preferred_date']) ?>
                            <?php if ($apt['preferred_time']): ?>
                                <br><?= formatTime($apt['preferred_time']) ?> Uhr
                            <?php endif; ?>
                        </td>
                        <td><?= escape(substr($apt['reason'] ?? '-', 0, 50)) ?></td>
                        <td>
                            <?php if ($apt['status'] === 'pending'): ?>
                                <span class="badge badge-warning">Offen</span>
                            <?php elseif ($apt['status'] === 'confirmed'): ?>
                                <span class="badge badge-success">Bestätigt</span>
                            <?php elseif ($apt['status'] === 'completed'): ?>
                                <span class="badge badge-info">Abgeschlossen</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Abgesagt</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <?php if ($apt['status'] === 'pending'): ?>
                                    <a href="?status=confirmed&id=<?= $apt['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       class="btn btn-sm btn-success" title="Bestätigen">✓</a>
                                    <a href="?status=cancelled&id=<?= $apt['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       class="btn btn-sm btn-danger" title="Absagen">✗</a>
                                <?php endif; ?>
                                
                                <?php if ($apt['status'] === 'confirmed'): ?>
                                    <a href="?status=completed&id=<?= $apt['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                       class="btn btn-sm btn-info" title="Abschließen">✓</a>
                                <?php endif; ?>
                                
                                <a href="mailto:<?= escape($apt['patient_email']) ?>?subject=Terminbestätigung" 
                                   class="btn btn-sm btn-primary" title="E-Mail senden">✉️</a>
                                
                                <a href="?delete=<?= $apt['id'] ?>&token=<?= generateCsrfToken() ?>" 
                                   class="btn btn-sm btn-danger delete-confirm" title="Löschen">🗑️</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Hinweise zur Terminverwaltung</h2>
    </div>
    
    <ul style="line-height: 2; color: #4A5568; padding: 20px;">
        <li><strong>Offen:</strong> Neue Terminanfragen, die noch nicht bearbeitet wurden</li>
        <li><strong>Bestätigt:</strong> Termine, die dem Patienten bestätigt wurden</li>
        <li><strong>Abgeschlossen:</strong> Termine, die stattgefunden haben</li>
        <li><strong>Abgesagt:</strong> Termine, die abgesagt wurden</li>
        <li><strong>Tipp:</strong> Senden Sie Bestätigungen per E-Mail direkt über den ✉️-Button</li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
