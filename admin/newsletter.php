<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Newsletter';
$success = '';
$error = '';

// Abonnent löschen
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (validateCsrfToken($_GET['token'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $success = 'Abonnent erfolgreich gelöscht!';
            logActivity('newsletter_delete', 'Abonnent ID: ' . $_GET['delete']);
        } catch (PDOException $e) {
            $error = 'Fehler beim Löschen: ' . $e->getMessage();
        }
    }
}

// Abonnenten laden
$stmt = $pdo->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
$subscribers = $stmt->fetchAll();

// Statistiken
$stmt = $pdo->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE is_active = 1");
$activeCount = $stmt->fetch()['count'];

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Newsletter
    </div>
    <h1>📬 Newsletter-Abonnenten</h1>
    <p>Verwalten Sie Ihre Newsletter-Empfänger</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Alle Abonnenten (<?= count($subscribers) ?>)</h2>
        <div>
            <span class="badge badge-success"><?= $activeCount ?> Aktiv</span>
        </div>
    </div>
    
    <?php if (empty($subscribers)): ?>
        <p style="padding: 20px; color: #718096;">Keine Newsletter-Abonnenten vorhanden.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>E-Mail</th>
                    <th>Name</th>
                    <th>Anmeldedatum</th>
                    <th>Verifiziert</th>
                    <th>Status</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscribers as $sub): ?>
                    <tr>
                        <td><?= escape($sub['email']) ?></td>
                        <td><?= escape($sub['name'] ?: '-') ?></td>
                        <td><?= formatDate($sub['subscribed_at']) ?></td>
                        <td>
                            <?php if ($sub['verified_at']): ?>
                                <span class="badge badge-success">✓ Verifiziert</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Ausstehend</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sub['is_active']): ?>
                                <span class="badge badge-success">Aktiv</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inaktiv</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?delete=<?= $sub['id'] ?>&token=<?= generateCsrfToken() ?>" 
                               class="btn btn-sm btn-danger delete-confirm">🗑️ Löschen</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="padding: 20px; border-top: 1px solid #E2E8F0;">
            <button onclick="exportEmails()" class="btn btn-primary">📥 E-Mails exportieren</button>
        </div>
    <?php endif; ?>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Newsletter-Verwaltung</h2>
    </div>
    
    <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
        <h3 style="margin-bottom: 10px;">E-Mail-Liste exportieren:</h3>
        <p>Klicken Sie auf "E-Mails exportieren", um alle aktiven E-Mail-Adressen zu kopieren.</p>
        
        <h3 style="margin: 20px 0 10px;">Newsletter versenden:</h3>
        <p>Nutzen Sie einen E-Mail-Marketing-Dienst wie:</p>
        <ul style="margin-left: 20px;">
            <li>Mailchimp</li>
            <li>Sendinblue</li>
            <li>CleverReach</li>
            <li>Newsletter2Go</li>
        </ul>
        
        <h3 style="margin: 20px 0 10px;">DSGVO-Hinweise:</h3>
        <ul style="margin-left: 20px;">
            <li>Double-Opt-In verwenden (Verifizierung erforderlich)</li>
            <li>Abmeldelink in jedem Newsletter</li>
            <li>Datenschutzerklärung verlinken</li>
            <li>Einwilligungen dokumentieren</li>
        </ul>
    </div>
</div>

<script>
function exportEmails() {
    const emails = [
        <?php 
        $activeEmails = array_filter($subscribers, fn($s) => $s['is_active']);
        echo implode(',', array_map(fn($s) => '"' . $s['email'] . '"', $activeEmails));
        ?>
    ];
    
    const emailList = emails.join(', ');
    
    // In Zwischenablage kopieren
    navigator.clipboard.writeText(emailList).then(() => {
        alert('E-Mail-Adressen wurden in die Zwischenablage kopiert!\n\nAnzahl: ' + emails.length);
    }).catch(() => {
        // Fallback: Anzeigen in Alert
        prompt('E-Mail-Adressen (Strg+C zum Kopieren):', emailList);
    });
}
</script>

<?php include 'includes/footer.php'; ?>
