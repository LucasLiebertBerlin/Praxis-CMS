<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Dashboard';

// Statistiken abrufen
try {
    // Anzahl Leistungen
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM services WHERE is_active = 1");
    $servicesCount = $stmt->fetch()['count'];
    
    // Anzahl News
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM news WHERE is_active = 1");
    $newsCount = $stmt->fetch()['count'];
    
    // Anzahl Team-Mitglieder
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM team_members WHERE is_active = 1");
    $teamCount = $stmt->fetch()['count'];
    
    // Anzahl ungelesene Nachrichten
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
    $messagesCount = $stmt->fetch()['count'];
    
    // Anzahl offene Termine
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'");
    $appointmentsCount = $stmt->fetch()['count'];
    
    // Anzahl Newsletter-Abonnenten
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE is_active = 1");
    $subscribersCount = $stmt->fetch()['count'];
    
    // Letzte Aktivitäten
    $stmt = $pdo->query("
        SELECT al.*, u.username 
        FROM activity_log al 
        LEFT JOIN users u ON al.user_id = u.id 
        ORDER BY al.created_at DESC 
        LIMIT 10
    ");
    $recentActivities = $stmt->fetchAll();
    
    // Neueste Nachrichten
    $stmt = $pdo->query("
        SELECT * FROM contact_messages 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $recentMessages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Fehler beim Laden der Statistiken: " . $e->getMessage();
}

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Willkommen zurück, <?= escape($_SESSION['username']) ?>!</p>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon">⚕️</div>
        <div class="stat-card-value"><?= $servicesCount ?></div>
        <div class="stat-card-label">Aktive Leistungen</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon">📰</div>
        <div class="stat-card-value"><?= $newsCount ?></div>
        <div class="stat-card-label">Aktuelle Beiträge</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon">👥</div>
        <div class="stat-card-value"><?= $teamCount ?></div>
        <div class="stat-card-label">Team-Mitglieder</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon">💬</div>
        <div class="stat-card-value"><?= $messagesCount ?></div>
        <div class="stat-card-label">Neue Nachrichten</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon">📅</div>
        <div class="stat-card-value"><?= $appointmentsCount ?></div>
        <div class="stat-card-label">Offene Termine</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon">📬</div>
        <div class="stat-card-value"><?= $subscribersCount ?></div>
        <div class="stat-card-label">Newsletter-Abonnenten</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Neueste Nachrichten</h2>
            <a href="messages.php" class="btn btn-sm btn-primary">Alle anzeigen</a>
        </div>
        
        <?php if (empty($recentMessages)): ?>
            <p style="color: #718096;">Keine Nachrichten vorhanden.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Betreff</th>
                        <th>Datum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr>
                            <td><?= escape($msg['name']) ?></td>
                            <td><?= escape(substr($msg['message'], 0, 50)) ?>...</td>
                            <td><?= formatDate($msg['created_at']) ?></td>
                            <td>
                                <?php if ($msg['status'] === 'new'): ?>
                                    <span class="badge badge-info">Neu</span>
                                <?php elseif ($msg['status'] === 'read'): ?>
                                    <span class="badge badge-success">Gelesen</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Letzte Aktivitäten</h2>
            <a href="activity.php" class="btn btn-sm btn-primary">Alle anzeigen</a>
        </div>
        
        <?php if (empty($recentActivities)): ?>
            <p style="color: #718096;">Keine Aktivitäten vorhanden.</p>
        <?php else: ?>
            <div style="max-height: 400px; overflow-y: auto;">
                <?php foreach ($recentActivities as $activity): ?>
                    <div style="padding: 10px; border-bottom: 1px solid #E2E8F0;">
                        <div style="font-weight: 500; color: #2D3748;">
                            <?= escape($activity['username'] ?? 'System') ?>
                        </div>
                        <div style="font-size: 13px; color: #718096;">
                            <?= escape($activity['action']) ?>
                            <?php if ($activity['description']): ?>
                                - <?= escape($activity['description']) ?>
                            <?php endif; ?>
                        </div>
                        <div style="font-size: 11px; color: #A0AEC0; margin-top: 5px;">
                            <?= formatDate($activity['created_at']) ?> <?= formatTime($activity['created_at']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h2 class="card-title">Schnellzugriff</h2>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <a href="hero.php" class="btn btn-primary">🎯 Hero bearbeiten</a>
        <a href="services.php" class="btn btn-primary">⚕️ Leistungen verwalten</a>
        <a href="news.php" class="btn btn-primary">📰 Aktuelles verwalten</a>
        <a href="opening-hours.php" class="btn btn-primary">🕐 Öffnungszeiten</a>
        <a href="design.php" class="btn btn-primary">🎨 Design anpassen</a>
        <a href="settings.php" class="btn btn-primary">⚙️ Einstellungen</a>
        <a href="../index.php" target="_blank" class="btn btn-secondary">👁️ Website ansehen</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
