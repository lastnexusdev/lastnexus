<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/layout.php';

$db = getDB();
$message = '';
$messageType = '';
$editServer = null;

// ── Form submission ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'delete' && !empty($_POST['id'])) {
        $stmt = $db->prepare("DELETE FROM servers WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $message = 'Server deleted.';
        $messageType = 'success';

    } elseif ($action === 'toggle' && !empty($_POST['id'])) {
        $stmt = $db->prepare("SELECT enabled FROM servers WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $cur = (int)$stmt->fetchColumn();
        $new = $cur ? 0 : 1;
        $upd = $db->prepare("UPDATE servers SET enabled=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
        $upd->execute([$new, (int)$_POST['id']]);
        $message = 'Server ' . ($new ? 'enabled' : 'disabled') . '.';
        $messageType = 'success';

    } elseif (in_array($action, ['add', 'edit'])) {
        $name    = trim($_POST['name'] ?? '');
        $type    = trim($_POST['game_type'] ?? '');
        $icon    = trim($_POST['icon'] ?? '🖥️');
        $ip      = trim($_POST['ip'] ?? '') ?: null;
        $desc    = trim($_POST['description'] ?? '');
        $maxP    = (int)($_POST['max_players'] ?? 0);
        $order   = (int)($_POST['display_order'] ?? 0);
        $enabled = isset($_POST['enabled']) ? 1 : 0;

        if ($name === '') {
            $message = 'Server name is required.';
            $messageType = 'error';
        } elseif ($action === 'add') {
            $stmt = $db->prepare("INSERT INTO servers (name,game_type,icon,ip,description,max_players,enabled,display_order,updated_at) VALUES (?,?,?,?,?,?,?,?,CURRENT_TIMESTAMP)");
            $stmt->execute([$name,$type,$icon,$ip,$desc,$maxP,$enabled,$order]);
            $message = 'Server added.';
            $messageType = 'success';
        } else {
            $sid = (int)($_POST['id'] ?? 0);
            $stmt = $db->prepare("UPDATE servers SET name=?,game_type=?,icon=?,ip=?,description=?,max_players=?,enabled=?,display_order=?,updated_at=CURRENT_TIMESTAMP WHERE id=?");
            $stmt->execute([$name,$type,$icon,$ip,$desc,$maxP,$enabled,$order,$sid]);
            $message = 'Server updated.';
            $messageType = 'success';
        }
    }
}

// Edit mode: load server for form pre-fill
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editServer = $stmt->fetch();
}

$servers = $db->query("SELECT * FROM servers ORDER BY display_order ASC, id ASC")->fetchAll();

adminHeader('Server Management', 'servers');
?>

<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Server list -->
<div class="panel" style="margin-bottom:2rem;">
    <div class="panel-header">
        <div class="panel-title">Servers</div>
        <a href="#server-form" class="btn btn-primary btn-sm">+ Add Server</a>
    </div>
    <?php if (empty($servers)): ?>
        <div style="padding:2rem; text-align:center; color:#64748b;">No servers configured yet.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Icon</th>
                <th>Name</th>
                <th>Type</th>
                <th>IP</th>
                <th>Max Players</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($servers as $s): ?>
            <tr>
                <td style="font-size:1.5rem;"><?= htmlspecialchars($s['icon']) ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td style="color:#64748b; font-size:0.85rem;"><?= htmlspecialchars($s['game_type'] ?? '') ?></td>
                <td style="color:#64748b; font-size:0.85rem; font-family:monospace;"><?= htmlspecialchars($s['ip'] ?? '—') ?></td>
                <td style="color:#64748b;"><?= $s['max_players'] ?: '—' ?></td>
                <td style="color:#64748b;"><?= $s['display_order'] ?></td>
                <td>
                    <span class="badge badge-<?= $s['enabled'] ? 'enabled' : 'disabled' ?>">
                        <?= $s['enabled'] ? 'Active' : 'Disabled' ?>
                    </span>
                </td>
                <td>
                    <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                        <a href="?edit=<?= $s['id'] ?>#server-form" class="btn btn-secondary btn-sm">Edit</a>

                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-sm <?= $s['enabled'] ? 'btn-danger' : 'btn-success' ?>">
                                <?= $s['enabled'] ? 'Disable' : 'Enable' ?>
                            </button>
                        </form>

                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this server?');">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<!-- Add / Edit form -->
<div class="panel" id="server-form">
    <div class="panel-header">
        <div class="panel-title"><?= $editServer ? 'Edit Server' : 'Add New Server' ?></div>
    </div>
    <div style="padding:1.5rem;">
        <form method="POST" action="/admin/servers.php<?= $editServer ? '?edit='.$editServer['id'] : '' ?>">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="action" value="<?= $editServer ? 'edit' : 'add' ?>">
            <?php if ($editServer): ?>
                <input type="hidden" name="id" value="<?= $editServer['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="sname">Server Name *</label>
                    <input type="text" id="sname" name="name" class="form-control" required
                           value="<?= htmlspecialchars($editServer['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="stype">Game Type</label>
                    <input type="text" id="stype" name="game_type" class="form-control"
                           placeholder="e.g. zomboid, minecraft, hytale"
                           value="<?= htmlspecialchars($editServer['game_type'] ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="sicon">Icon (emoji or text)</label>
                    <input type="text" id="sicon" name="icon" class="form-control"
                           value="<?= htmlspecialchars($editServer['icon'] ?? '🖥️') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="sip">IP Address</label>
                    <input type="text" id="sip" name="ip" class="form-control"
                           placeholder="e.g. play.lastnexus.com"
                           value="<?= htmlspecialchars($editServer['ip'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="sdesc">Description</label>
                <textarea id="sdesc" name="description" class="form-control" rows="3"><?= htmlspecialchars($editServer['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="smaxp">Max Players</label>
                    <input type="number" id="smaxp" name="max_players" class="form-control" min="0"
                           value="<?= (int)($editServer['max_players'] ?? 0) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="sorder">Display Order</label>
                    <input type="number" id="sorder" name="display_order" class="form-control" min="0"
                           value="<?= (int)($editServer['display_order'] ?? 0) ?>">
                </div>
            </div>

            <div class="form-group" style="display:flex; align-items:center; gap:0.75rem;">
                <label class="toggle">
                    <input type="checkbox" name="enabled" <?= ($editServer['enabled'] ?? 1) ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
                <span style="font-size:0.9rem;">Enabled (visible on public site)</span>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $editServer ? 'Update Server' : 'Add Server' ?></button>
                <?php if ($editServer): ?>
                    <a href="/admin/servers.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php adminFooter(); ?>
