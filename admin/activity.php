<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Aktivitätslog';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 50;
$offset = ($page - 1) * $itemsPerPage;

// Gesamtanzahl
$stmt = $pdo->query("SELECT COUNT(*) as count FROM activity_log");
$totalItems = $stmt->fetch()['count'];
$totalPages = ceil($totalItems / $itemsPerPage);

// Aktivitäten laden
$stmt = $pdo->prepare("
    SELECT al.*, u.username 
    FROM activity_log al 
    LEFT JOIN users u ON al.user_id = u.id 
    ORDER BY al.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->execute([$itemsPerPage, $offset]);
$activities = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Aktivitätslog
    </div>
    <h1>📋 Aktivitätslog</h1>
    <p>Alle Systemaktivitäten und Änderungen</p>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Aktivitäten (<?= $totalItems ?> gesamt)</h2>
    </div>
    
    <?php if (empty($activities)): ?>
        <p style="padding: 20px; color: #718096;">Keine Aktivitäten vorhanden.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Datum/Zeit</th>
                    <th>Benutzer</th>
                    <th>Aktion</th>
                    <th>Beschreibung</th>
                    <th>IP-Adresse</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activities as $activity): ?>
                    <tr>
                        <td>
                            <?= formatDate($activity['created_at']) ?><br>
                            <small><?= formatTime($activity['created_at']) ?> Uhr</small>
                        </td>
                        <td>
                            <?php if ($activity['username']): ?>
                                <strong><?= escape($activity['username']) ?></strong>
                            <?php else: ?>
                                <span style="color: #A0AEC0;">System</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $actionBadges = [
                                'login' => 'success',
                                'login_failed' => 'danger',
                                'logout' => 'info',
                                'create' => 'success',
                                'update' => 'warning',
                                'delete' => 'danger',
                            ];
                            
                            $badgeClass = 'info';
                            foreach ($actionBadges as $key => $class) {
                                if (strpos($activity['action'], $key) !== false) {
                                    $badgeClass = $class;
                                    break;
                                }
                            }
                            ?>
                            <span class="badge badge-<?= $badgeClass ?>">
                                <?= escape($activity['action']) ?>
                            </span>
                        </td>
                        <td><?= escape($activity['description'] ?: '-') ?></td>
                        <td><small><?= escape($activity['ip_address']) ?></small></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if ($totalPages > 1): ?>
            <div style="padding: 20px; border-top: 1px solid #E2E8F0; display: flex; justify-content: center; gap: 10px;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>" class="btn btn-secondary">← Zurück</a>
                <?php endif; ?>
                
                <span style="padding: 10px;">Seite <?= $page ?> von <?= $totalPages ?></span>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?>" class="btn btn-secondary">Weiter →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">💡 Über das Aktivitätslog</h2>
    </div>
    
    <div style="padding: 20px; line-height: 1.8; color: #4A5568;">
        <p>Das Aktivitätslog protokolliert alle wichtigen Aktionen im System:</p>
        <ul style="margin: 15px 0 15px 20px;">
            <li><strong>Login/Logout:</strong> Anmeldungen und Abmeldungen von Benutzern</li>
            <li><strong>Inhaltsänderungen:</strong> Erstellen, Bearbeiten und Löschen von Inhalten</li>
            <li><strong>Einstellungen:</strong> Änderungen an System-Einstellungen</li>
            <li><strong>Benutzerverwaltung:</strong> Änderungen an Benutzerkonten</li>
        </ul>
        <p><strong>Hinweis:</strong> Das Log hilft bei der Nachverfolgung von Änderungen und bei der Fehlersuche.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
