<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/layout.php';

$db = getDB();

$totalNews      = $db->query("SELECT COUNT(*) FROM news")->fetchColumn();
$publishedNews  = $db->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
$draftNews      = $db->query("SELECT COUNT(*) FROM news WHERE status='draft'")->fetchColumn();
$totalServers   = $db->query("SELECT COUNT(*) FROM servers")->fetchColumn();
$enabledServers = $db->query("SELECT COUNT(*) FROM servers WHERE enabled=1")->fetchColumn();

$recentNews = $db->query("SELECT id, title, status, published_at, created_at FROM news ORDER BY created_at DESC LIMIT 8")->fetchAll();

adminHeader('Dashboard', 'index');
?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-num"><?= $totalNews ?></div>
        <div class="stat-lbl">Total Articles</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $publishedNews ?></div>
        <div class="stat-lbl">Published</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $draftNews ?></div>
        <div class="stat-lbl">Drafts</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= $enabledServers ?>/<?= $totalServers ?></div>
        <div class="stat-lbl">Servers Active</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">Recent Articles</div>
        <a href="/admin/news-edit.php" class="btn btn-primary btn-sm">+ New Article</a>
    </div>
    <?php if (empty($recentNews)): ?>
        <div style="padding:2rem; text-align:center; color:#64748b;">No articles yet. <a href="/admin/news-edit.php" style="color:#4FC3F7;">Create one</a>.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentNews as $article): ?>
            <tr>
                <td><?= htmlspecialchars($article['title']) ?></td>
                <td><span class="badge badge-<?= $article['status'] ?>"><?= $article['status'] ?></span></td>
                <td style="color:#64748b; font-size:0.85rem;">
                    <?= $article['published_at'] ? htmlspecialchars(substr($article['published_at'], 0, 10)) : htmlspecialchars(substr($article['created_at'], 0, 10)) ?>
                </td>
                <td>
                    <a href="/admin/news-edit.php?id=<?= $article['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div style="display:flex; gap:1rem;">
    <a href="/admin/news.php" class="btn btn-secondary">Manage All News &rarr;</a>
    <a href="/admin/servers.php" class="btn btn-secondary">Manage Servers &rarr;</a>
</div>

<?php adminFooter(); ?>
