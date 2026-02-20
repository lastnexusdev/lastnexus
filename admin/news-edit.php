<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../db/database.php';
require_once __DIR__ . '/layout.php';

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$article = null;
$message = '';
$messageType = '';

if ($id) {
    $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) {
        header('Location: /admin/news.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $image   = trim($_POST['featured_image'] ?? '');
    $status  = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';
    $pubAt   = trim($_POST['published_at'] ?? '');

    if ($pubAt) {
        $pubAt = date('Y-m-d H:i:s', strtotime($pubAt));
    } elseif ($status === 'published') {
        $pubAt = date('Y-m-d H:i:s');
    } else {
        $pubAt = null;
    }

    if ($excerpt === '' && $content !== '') {
        $excerpt = mb_substr(strip_tags($content), 0, 200);
        if (mb_strlen(strip_tags($content)) > 200) $excerpt .= '…';
    }

    if ($title === '' || $content === '') {
        $message = 'Title and content are required.';
        $messageType = 'error';
    } else {
        if ($id) {
            $stmt = $db->prepare("
                UPDATE news SET title=?, content=?, excerpt=?, featured_image=?, status=?, published_at=?, updated_at=CURRENT_TIMESTAMP
                WHERE id=?
            ");
            $stmt->execute([$title, $content, $excerpt, $image ?: null, $status, $pubAt, $id]);
            $message = 'Article updated.';
        } else {
            $stmt = $db->prepare("
                INSERT INTO news (title, content, excerpt, featured_image, status, published_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)
            ");
            $stmt->execute([$title, $content, $excerpt, $image ?: null, $status, $pubAt]);
            $id = (int)$db->lastInsertId();
            header('Location: /admin/news-edit.php?id=' . $id . '&saved=1');
            exit;
        }
        $messageType = 'success';
        // Reload
        $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch();
    }
}

if (isset($_GET['saved'])) {
    $message = 'Article saved.';
    $messageType = 'success';
}

$pageTitle = $id ? 'Edit Article' : 'New Article';
adminHeader($pageTitle, 'news');
?>

<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div style="display:flex; gap:1rem; margin-bottom:1.5rem;">
    <a href="/admin/news.php" class="btn btn-secondary btn-sm">&larr; Back to News</a>
</div>

<form method="POST" action="/admin/news-edit.php<?= $id ? "?id=$id" : '' ?>" id="articleForm">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="featured_image" id="featuredImagePath" value="<?= htmlspecialchars($article['featured_image'] ?? '') ?>">

    <div style="display:grid; grid-template-columns: 1fr 320px; gap:2rem;">

        <!-- Left: main content -->
        <div>
            <div class="form-group">
                <label class="form-label" for="title">Title *</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="<?= htmlspecialchars($article['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Content *</label>
                <div class="editor-toolbar">
                    <button type="button" onclick="fmt('bold')"><b>B</b></button>
                    <button type="button" onclick="fmt('italic')"><i>I</i></button>
                    <button type="button" onclick="fmt('underline')"><u>U</u></button>
                    <button type="button" onclick="insertLink()">🔗 Link</button>
                    <button type="button" onclick="fmt('insertUnorderedList')">• List</button>
                    <button type="button" onclick="fmt('insertOrderedList')">1. List</button>
                    <button type="button" onclick="fmt('formatBlock','<h2>')">H2</button>
                    <button type="button" onclick="fmt('formatBlock','<h3>')">H3</button>
                    <button type="button" onclick="fmt('formatBlock','<p>')">¶</button>
                </div>
                <div id="editor" class="form-control editor-content" contenteditable="true"
                     style="min-height:300px; overflow-y:auto;"><?= $article['content'] ?? '' ?></div>
                <textarea name="content" id="contentHidden" style="display:none;"><?= htmlspecialchars($article['content'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="excerpt">Excerpt <span style="color:#64748b;">(auto-generated if empty)</span></label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="3"
                          placeholder="Short description shown in news listings..."><?= htmlspecialchars($article['excerpt'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Right: settings -->
        <div>
            <div class="panel" style="margin-bottom:1.5rem;">
                <div class="panel-header"><div class="panel-title">Publish Settings</div></div>
                <div style="padding:1.2rem;">
                    <div class="form-group">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="draft"     <?= ($article['status'] ?? 'draft') === 'draft'     ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= ($article['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="published_at">Publish Date</label>
                        <input type="datetime-local" id="published_at" name="published_at" class="form-control"
                               value="<?= $article['published_at'] ? htmlspecialchars(str_replace(' ','T',substr($article['published_at'],0,16))) : '' ?>">
                    </div>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" onclick="openPreview()">Preview</button>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><div class="panel-title">Featured Image</div></div>
                <div style="padding:1.2rem;">
                    <div id="imagePreview" style="margin-bottom:1rem;">
                        <?php if (!empty($article['featured_image'])): ?>
                            <img src="<?= htmlspecialchars($article['featured_image']) ?>"
                                 style="width:100%; border-radius:4px; border:1px solid rgba(79,195,247,0.2);" alt="">
                        <?php else: ?>
                            <div style="width:100%; height:120px; background:rgba(10,14,39,0.5); border:1px dashed rgba(79,195,247,0.2); border-radius:4px; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:0.85rem;">
                                No image
                            </div>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif"
                           style="display:none;" onchange="uploadImage(this)">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('imageInput').click()">
                        Upload Image
                    </button>
                    <?php if (!empty($article['featured_image'])): ?>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeImage()">Remove</button>
                    <?php endif; ?>
                    <div id="uploadStatus" style="font-size:0.8rem; margin-top:0.5rem; color:#64748b;"></div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Preview Modal -->
<div id="previewModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:9999; overflow-y:auto; padding:2rem;">
    <div style="max-width:900px; margin:0 auto; background:#0a0e27; border:1px solid rgba(79,195,247,0.3); border-radius:8px; padding:3rem;">
        <div style="display:flex; justify-content:space-between; margin-bottom:2rem;">
            <h2 id="previewTitle" style="font-family:'Orbitron',sans-serif; color:#4FC3F7;"></h2>
            <button onclick="document.getElementById('previewModal').style.display='none'"
                    style="background:none; border:none; color:#94a3b8; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <div id="previewImg" style="margin-bottom:1.5rem;"></div>
        <div id="previewContent" style="color:#94a3b8; line-height:1.8;"></div>
    </div>
</div>

<script>
function fmt(cmd, val) {
    document.getElementById('editor').focus();
    document.execCommand(cmd, false, val || null);
}

function insertLink() {
    const url = prompt('Enter URL:');
    if (url) {
        document.getElementById('editor').focus();
        document.execCommand('createLink', false, url);
    }
}

// Sync editor content to hidden textarea before submit
document.getElementById('articleForm').addEventListener('submit', function() {
    document.getElementById('contentHidden').value = document.getElementById('editor').innerHTML;
});

function openPreview() {
    document.getElementById('previewTitle').textContent = document.getElementById('title').value;
    document.getElementById('previewContent').innerHTML = document.getElementById('editor').innerHTML;
    const img = document.getElementById('featuredImagePath').value;
    document.getElementById('previewImg').innerHTML = img
        ? `<img src="${img}" style="width:100%;border-radius:4px;" alt="">`
        : '';
    document.getElementById('previewModal').style.display = 'block';
}

function uploadImage(input) {
    const file = input.files[0];
    if (!file) return;
    const status = document.getElementById('uploadStatus');
    status.textContent = 'Uploading...';
    const fd = new FormData();
    fd.append('image', file);
    fetch('/api/upload.php', { method: 'POST', body: fd,
        headers: { 'X-CSRF-Token': '<?= csrfToken() ?>' } })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('featuredImagePath').value = data.path;
                document.getElementById('imagePreview').innerHTML =
                    `<img src="${data.path}" style="width:100%;border-radius:4px;border:1px solid rgba(79,195,247,0.2);" alt="">`;
                status.textContent = 'Uploaded.';
            } else {
                status.textContent = 'Error: ' + (data.error || 'Upload failed');
            }
        }).catch(() => { status.textContent = 'Upload failed.'; });
}

function removeImage() {
    document.getElementById('featuredImagePath').value = '';
    document.getElementById('imagePreview').innerHTML =
        '<div style="width:100%;height:120px;background:rgba(10,14,39,0.5);border:1px dashed rgba(79,195,247,0.2);border-radius:4px;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:0.85rem;">No image</div>';
}
</script>

<?php adminFooter(); ?>
