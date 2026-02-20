<?php
/**
 * Admin layout helpers.
 * Call adminHeader($title) to open the page, adminFooter() to close it.
 */

function adminHeader(string $title, string $activePage = ''): void {
    $username = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin');
    $nav = [
        'index'   => ['Dashboard',       '/admin/index.php'],
        'news'    => ['News',             '/admin/news.php'],
        'servers' => ['Servers',          '/admin/servers.php'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — LastNexus Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Exo 2', sans-serif; background: #060912; color: #e2e8f0; min-height: 100vh; display: flex; }

        /* Sidebar */
        .sidebar {
            width: 230px; min-height: 100vh; background: rgba(19,27,58,0.95);
            border-right: 1px solid rgba(79,195,247,0.2);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
        }
        .sidebar-logo {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid rgba(79,195,247,0.15);
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            color: #4FC3F7;
            letter-spacing: 0.12em;
        }
        .sidebar-logo span { color: #64748b; font-size: 0.7rem; display: block; margin-top: 0.2rem; letter-spacing: 0.1em; font-family: 'Exo 2', sans-serif; }
        .sidebar-nav { flex: 1; padding: 1rem 0; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.8rem 1.2rem;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover { color: #e2e8f0; background: rgba(79,195,247,0.05); }
        .sidebar-nav a.active { color: #4FC3F7; border-left-color: #4FC3F7; background: rgba(79,195,247,0.08); }
        .sidebar-footer {
            padding: 1rem 1.2rem;
            border-top: 1px solid rgba(79,195,247,0.15);
            font-size: 0.8rem; color: #64748b;
        }
        .sidebar-footer a { color: #64748b; text-decoration: none; display: block; padding: 0.3rem 0; }
        .sidebar-footer a:hover { color: #ef4444; }

        /* Main content */
        .main { margin-left: 230px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            background: rgba(10,14,39,0.9);
            border-bottom: 1px solid rgba(79,195,247,0.15);
            padding: 1rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar-title { font-family: 'Orbitron', sans-serif; font-size: 1rem; color: #e2e8f0; letter-spacing: 0.1em; }
        .topbar-user { color: #64748b; font-size: 0.85rem; }
        .topbar-user strong { color: #4FC3F7; }
        .content { padding: 2rem; flex: 1; }

        /* Cards */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(19,27,58,0.7); border: 1px solid rgba(79,195,247,0.2); padding: 1.5rem; border-radius: 6px; text-align: center; }
        .stat-num { font-family: 'Orbitron', sans-serif; font-size: 2rem; color: #4FC3F7; margin-bottom: 0.5rem; }
        .stat-lbl { color: #64748b; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; }

        /* Table */
        .panel { background: rgba(19,27,58,0.7); border: 1px solid rgba(79,195,247,0.2); border-radius: 6px; overflow: hidden; margin-bottom: 2rem; }
        .panel-header { padding: 1rem 1.5rem; border-bottom: 1px solid rgba(79,195,247,0.15); display: flex; align-items: center; justify-content: space-between; }
        .panel-title { font-family: 'Orbitron', sans-serif; font-size: 0.85rem; color: #4FC3F7; letter-spacing: 0.1em; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 0.75rem 1rem; text-align: left; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: #64748b; border-bottom: 1px solid rgba(79,195,247,0.1); }
        td { padding: 0.85rem 1rem; font-size: 0.9rem; border-bottom: 1px solid rgba(79,195,247,0.06); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(79,195,247,0.04); }

        /* Badges */
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
        .badge-published { background: rgba(16,185,129,0.2); color: #10b981; border: 1px solid #10b981; }
        .badge-draft     { background: rgba(251,191,36,0.2); color: #fbbf24; border: 1px solid #fbbf24; }
        .badge-enabled   { background: rgba(16,185,129,0.2); color: #10b981; border: 1px solid #10b981; }
        .badge-disabled  { background: rgba(100,116,139,0.2); color: #64748b; border: 1px solid #64748b; }

        /* Buttons */
        .btn { display: inline-block; padding: 0.5rem 1.1rem; border: none; border-radius: 4px; font-family: 'Exo 2', sans-serif; font-size: 0.85rem; cursor: pointer; text-decoration: none; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.8; }
        .btn-primary { background: linear-gradient(135deg,#4FC3F7,#1E88E5); color: white; }
        .btn-secondary { background: rgba(79,195,247,0.1); color: #4FC3F7; border: 1px solid rgba(79,195,247,0.3); }
        .btn-danger { background: rgba(239,68,68,0.15); color: #ef4444; border: 1px solid rgba(239,68,68,0.3); }
        .btn-sm { padding: 0.3rem 0.7rem; font-size: 0.8rem; }
        .btn-success { background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3); }

        /* Forms */
        .form-group { margin-bottom: 1.4rem; }
        .form-label { display: block; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; color: #94a3b8; margin-bottom: 0.5rem; }
        .form-control {
            width: 100%; background: rgba(10,14,39,0.8);
            border: 1px solid rgba(79,195,247,0.25); color: #e2e8f0;
            padding: 0.7rem 0.9rem; font-family: 'Exo 2', sans-serif; font-size: 0.9rem;
            border-radius: 4px; outline: none; transition: border-color 0.2s;
        }
        .form-control:focus { border-color: #4FC3F7; }
        textarea.form-control { resize: vertical; min-height: 200px; }
        select.form-control { cursor: pointer; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .form-actions { display: flex; gap: 1rem; margin-top: 1.5rem; }

        /* Alerts */
        .alert { padding: 0.85rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem; }
        .alert-success { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); color: #10b981; }
        .alert-error   { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #ef4444; }

        /* Editor toolbar */
        .editor-toolbar { display: flex; gap: 0.5rem; padding: 0.5rem; background: rgba(10,14,39,0.6); border: 1px solid rgba(79,195,247,0.2); border-bottom: none; border-radius: 4px 4px 0 0; flex-wrap: wrap; }
        .editor-toolbar button { background: rgba(79,195,247,0.1); border: 1px solid rgba(79,195,247,0.2); color: #94a3b8; padding: 0.3rem 0.7rem; cursor: pointer; border-radius: 3px; font-size: 0.85rem; transition: all 0.2s; }
        .editor-toolbar button:hover { background: rgba(79,195,247,0.2); color: #e2e8f0; }
        .editor-content { border-radius: 0 0 4px 4px !important; }

        /* Toggle switch */
        .toggle { position: relative; display: inline-block; width: 44px; height: 22px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; inset: 0; background: rgba(100,116,139,0.4); border-radius: 22px; transition: 0.3s; border: 1px solid rgba(79,195,247,0.2); }
        .slider:before { position: absolute; content: ''; height: 16px; width: 16px; left: 2px; bottom: 2px; background: #94a3b8; border-radius: 50%; transition: 0.3s; }
        input:checked + .slider { background: rgba(16,185,129,0.3); border-color: #10b981; }
        input:checked + .slider:before { transform: translateX(22px); background: #10b981; }

        @media (max-width: 768px) { .sidebar { display: none; } .main { margin-left: 0; } .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-logo">
        LASTNEXUS
        <span>Control Panel</span>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($nav as $key => [$label, $href]): ?>
            <a href="<?= $href ?>" class="<?= $activePage === $key ? 'active' : '' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        Logged in as <strong><?= $username ?></strong><br>
        <a href="/admin/logout.php">Logout</a>
        <a href="/" style="margin-top:0.3rem;">← View Site</a>
    </div>
</div>
<div class="main">
    <div class="topbar">
        <div class="topbar-title"><?= htmlspecialchars($title) ?></div>
        <div class="topbar-user">Logged in as <strong><?= $username ?></strong></div>
    </div>
    <div class="content">
<?php
}

function adminFooter(): void {
    echo '</div></div></body></html>';
}
