<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/layout.php';

$db = getDB();
$message = '';
$messageType = '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    verifyCsrf();
    if ($_POST['action'] === 'delete' && !empty($_POST['id'])) {
        $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $message = 'Article deleted.';
        $messageType = 'success';
    } elseif ($_POST['action'] === 'toggle_status' && !empty($_POST['id'])) {
        $stmt = $db->prepare("SELECT status FROM news WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $current = $stmt->fetchColumn();
        $newStatus = $current === 'published' ? 'draft' : 'published';
        $pubAt = $newStatus === 'published' ? date('Y-m-d H:i:s') : null;
        $upd = $db->prepare("UPDATE news SET status=?, published_at=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
        $upd->execute([$newStatus, $pubAt, (int)$_POST['id']]);
        $message = 'Article status updated to ' . $newStatus . '.';
        $messageType = 'success';
    }
}

$filter = $_GET['filter'] ?? 'all';
$where = match($filter) {
    'published' => "WHERE status='published'",
    'draft'     => "WHERE status='draft'",
    default     => '',
};
$articles = $db->query("SELECT * FROM news $where ORDER BY created_at DESC")->fetchAll();

adminHeader('News Management', 'news');
?>

<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="panel">
    <div class="panel-header">
        <div style="display:flex; gap:1rem; align-items:center;">
            <div class="panel-title">Articles</div>
            <div style="display:flex; gap:0.5rem;">
                <a href="?filter=all" class="btn btn-sm <?= $filter==='all' ? 'btn-primary' : 'btn-secondary' ?>">All</a>
                <a href="?filter=published" class="btn btn-sm <?= $filter==='published' ? 'btn-primary' : 'btn-secondary' ?>">Published</a>
                <a href="?filter=draft" class="btn btn-sm <?= $filter==='draft' ? 'btn-primary' : 'btn-secondary' ?>">Drafts</a>
            </div>
        </div>
        <a href="/admin/news-edit.php" class="btn btn-primary btn-sm">+ New Article</a>
    </div>

    <?php if (empty($articles)): ?>
        <div style="padding:2rem; text-align:center; color:#64748b;">No articles found.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Published</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $a): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($a['title']) ?>
                    <?php if ($a['featured_image']): ?>
                        <span style="color:#64748b; font-size:0.8rem; margin-left:0.5rem;">📷</span>
                    <?php endif; ?>
                </td>
                <td><span class="badge badge-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
                <td style="color:#64748b; font-size:0.85rem;">
                    <?= $a['published_at'] ? htmlspecialchars(substr($a['published_at'], 0, 16)) : '—' ?>
                </td>
                <td style="color:#64748b; font-size:0.85rem;"><?= htmlspecialchars(substr($a['created_at'], 0, 10)) ?></td>
                <td>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <a href="/admin/news-edit.php?id=<?= $a['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>

                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <button type="submit" class="btn btn-sm <?= $a['status']==='published' ? 'btn-danger' : 'btn-success' ?>">
                                <?= $a['status']==='published' ? 'Unpublish' : 'Publish' ?>
                            </button>
                        </form>

                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this article? This cannot be undone.');">
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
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

<?php adminFooter(); ?>
