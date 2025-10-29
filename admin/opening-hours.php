<?php
define('ADMIN_PAGE', true);
require_once '../config/config.php';

$pageTitle = 'Öffnungszeiten';
$success = '';
$error = '';

// Öffnungszeiten aktualisieren
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Ungültige Anfrage';
    } else {
        try {
            $pdo->beginTransaction();
            
            for ($i = 0; $i < 7; $i++) {
                $id = $_POST["id_$i"] ?? null;
                $is_closed = isset($_POST["is_closed_$i"]) ? 1 : 0;
                $open_time_1 = $_POST["open_time_1_$i"] ?? null;
                $close_time_1 = $_POST["close_time_1_$i"] ?? null;
                $open_time_2 = $_POST["open_time_2_$i"] ?? null;
                $close_time_2 = $_POST["close_time_2_$i"] ?? null;
                $special_note = $_POST["special_note_$i"] ?? '';
                $icon = $_POST["icon_$i"] ?? '📅';
                $color = $_POST["color_$i"] ?? '';
                
                if ($id) {
                    $stmt = $pdo->prepare("
                        UPDATE opening_hours SET 
                            is_closed = ?, 
                            open_time_1 = ?, 
                            close_time_1 = ?, 
                            open_time_2 = ?, 
                            close_time_2 = ?,
                            special_note = ?,
                            icon = ?,
                            color = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $is_closed, 
                        $is_closed ? null : $open_time_1, 
                        $is_closed ? null : $close_time_1, 
                        $is_closed ? null : $open_time_2, 
                        $is_closed ? null : $close_time_2,
                        $special_note,
                        $icon,
                        $color,
                        $id
                    ]);
                }
            }
            
            $pdo->commit();
            $success = 'Öffnungszeiten erfolgreich aktualisiert!';
            logActivity('opening_hours_update', 'Öffnungszeiten wurden aktualisiert');
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Fehler beim Speichern: ' . $e->getMessage();
        }
    }
}

// Öffnungszeiten laden
$stmt = $pdo->query("SELECT * FROM opening_hours ORDER BY weekday ASC");
$openingHours = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="page-header">
    <div class="breadcrumb">
        <a href="index.php">Dashboard</a> / Öffnungszeiten
    </div>
    <h1>🕐 Öffnungszeiten</h1>
    <p>Verwalten Sie Ihre Praxisöffnungszeiten</p>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= escape($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= escape($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Wochenplan</h2>
    </div>
    
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        
        <table class="table">
            <thead>
                <tr>
                    <th>Wochentag</th>
                    <th>Icon</th>
                    <th>Geschlossen</th>
                    <th>Vormittag</th>
                    <th>Nachmittag</th>
                    <th>Besondere Hinweise</th>
                    <th>Farbe</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($openingHours as $hours): ?>
                    <tr>
                        <td>
                            <strong><?= escape($hours['weekday_name']) ?></strong>
                            <input type="hidden" name="id_<?= $hours['weekday'] ?>" value="<?= $hours['id'] ?>">
                        </td>
                        <td>
                            <input type="text" name="icon_<?= $hours['weekday'] ?>" 
                                   value="<?= escape($hours['icon']) ?>" 
                                   style="width: 60px; text-align: center;">
                        </td>
                        <td>
                            <label class="toggle-switch">
                                <input type="checkbox" 
                                       name="is_closed_<?= $hours['weekday'] ?>" 
                                       value="1"
                                       <?= $hours['is_closed'] ? 'checked' : '' ?>
                                       onchange="toggleDay(<?= $hours['weekday'] ?>)">
                                <span class="toggle-slider"></span>
                            </label>
                        </td>
                        <td>
                            <div id="morning_<?= $hours['weekday'] ?>" style="display: flex; gap: 5px; align-items: center;">
                                <input type="time" name="open_time_1_<?= $hours['weekday'] ?>" 
                                       value="<?= escape($hours['open_time_1']) ?>" 
                                       style="width: 100px;"
                                       <?= $hours['is_closed'] ? 'disabled' : '' ?>>
                                <span>-</span>
                                <input type="time" name="close_time_1_<?= $hours['weekday'] ?>" 
                                       value="<?= escape($hours['close_time_1']) ?>" 
                                       style="width: 100px;"
                                       <?= $hours['is_closed'] ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td>
                            <div id="afternoon_<?= $hours['weekday'] ?>" style="display: flex; gap: 5px; align-items: center;">
                                <input type="time" name="open_time_2_<?= $hours['weekday'] ?>" 
                                       value="<?= escape($hours['open_time_2']) ?>" 
                                       style="width: 100px;"
                                       <?= $hours['is_closed'] ? 'disabled' : '' ?>>
                                <span>-</span>
                                <input type="time" name="close_time_2_<?= $hours['weekday'] ?>" 
                                       value="<?= escape($hours['close_time_2']) ?>" 
                                       style="width: 100px;"
                                       <?= $hours['is_closed'] ? 'disabled' : '' ?>>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="special_note_<?= $hours['weekday'] ?>" 
                                   value="<?= escape($hours['special_note']) ?>" 
                                   placeholder="z.B. Nur Notfälle"
                                   style="width: 150px;">
                        </td>
                        <td>
                            <input type="color" name="color_<?= $hours['weekday'] ?>" 
                                   value="<?= escape($hours['color'] ?: '#2C7A7B') ?>" 
                                   style="width: 50px;">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 20px; padding: 20px; border-top: 1px solid #E2E8F0;">
            <button type="submit" class="btn btn-primary">💾 Öffnungszeiten speichern</button>
            <a href="index.php" class="btn btn-secondary">Abbrechen</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">💡 Hinweise</h2>
    </div>
    
    <ul style="line-height: 2; color: #4A5568;">
        <li>Aktivieren Sie "Geschlossen" für Tage, an denen die Praxis nicht geöffnet ist</li>
        <li>Lassen Sie Nachmittagszeiten leer, wenn nur vormittags geöffnet ist</li>
        <li>Verwenden Sie "Besondere Hinweise" für Urlaubszeiten oder Sonderöffnungszeiten</li>
        <li>Icons können Emojis oder Unicode-Symbole sein (z.B. 📅, 🕐, ⏰)</li>
        <li>Farben werden für die Darstellung auf der Website verwendet</li>
    </ul>
</div>

<script>
function toggleDay(weekday) {
    const checkbox = document.querySelector(`input[name="is_closed_${weekday}"]`);
    const morning = document.getElementById(`morning_${weekday}`);
    const afternoon = document.getElementById(`afternoon_${weekday}`);
    
    const inputs = [...morning.querySelectorAll('input'), ...afternoon.querySelectorAll('input')];
    
    if (checkbox.checked) {
        inputs.forEach(input => input.disabled = true);
    } else {
        inputs.forEach(input => input.disabled = false);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
