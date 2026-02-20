<?php
/**
 * Database initializer — run once to create tables and seed the admin user.
 * Access via browser or CLI: php db/init.php
 *
 * Change ADMIN_PASSWORD before running in production!
 */

define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'LastNexus2024!');  // Change this!

require_once __DIR__ . '/database.php';

$db = getDB();

// ── Schema ──────────────────────────────────────────────────────────────────

$db->exec("
CREATE TABLE IF NOT EXISTS admin_users (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    username     TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    title          TEXT NOT NULL,
    content        TEXT NOT NULL,
    excerpt        TEXT,
    featured_image TEXT,
    status         TEXT DEFAULT 'draft',
    published_at   DATETIME,
    created_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS servers (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    name          TEXT NOT NULL,
    game_type     TEXT,
    icon          TEXT DEFAULT '🖥️',
    ip            TEXT,
    description   TEXT,
    max_players   INTEGER DEFAULT 0,
    enabled       INTEGER DEFAULT 1,
    display_order INTEGER DEFAULT 0,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);
");

// ── Seed admin user ──────────────────────────────────────────────────────────

$existing = $db->prepare("SELECT id FROM admin_users WHERE username = ?");
$existing->execute([ADMIN_USERNAME]);

if (!$existing->fetch()) {
    $hash = password_hash(ADMIN_PASSWORD, PASSWORD_BCRYPT);
    $stmt = $db->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
    $stmt->execute([ADMIN_USERNAME, $hash]);
    echo "Admin user created: " . ADMIN_USERNAME . PHP_EOL;
} else {
    echo "Admin user already exists." . PHP_EOL;
}

// ── Seed default servers ─────────────────────────────────────────────────────

$serverCount = $db->query("SELECT COUNT(*) FROM servers")->fetchColumn();
if ($serverCount == 0) {
    $servers = [
        ['Hytale Server',     'hytale',   '⚔️',  null,           'Classic survival experience with mods, quests, and a thriving economy.',               0,  1, 1],
        ['Zomboid Server',    'zomboid',  '🧟',  null,           'Survive the zombie apocalypse with friends. Build, scavenge, and outlast the horde.',  32, 1, 2],
        ['McWrold',           'minecraft','🌍',  null,           'Survival-focused eco server where every action matters. Player-run economy.',          50, 1, 3],
        ['7 Days to Die',     '7days',    '☠️',  null,           'Hardcore modded 7DTD server. Enhanced zombies, custom loot, brutal blood moons.',      16, 1, 4],
    ];
    $stmt = $db->prepare("INSERT INTO servers (name, game_type, icon, ip, description, max_players, enabled, display_order) VALUES (?,?,?,?,?,?,?,?)");
    foreach ($servers as $s) {
        $stmt->execute($s);
    }
    echo "Default servers seeded." . PHP_EOL;
}

echo "Database initialized successfully." . PHP_EOL;
