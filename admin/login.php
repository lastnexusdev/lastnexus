<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, redirect to dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: /admin/index.php');
    exit;
}

require_once __DIR__ . '/../db/database.php';

$error = '';
$MAX_ATTEMPTS = 5;
$LOCKOUT_SECONDS = 60;

// Rate limiting via session
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['login_lockout_until'] = 0;
}

$isLocked = $_SESSION['login_lockout_until'] > time();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLocked) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, password_hash FROM admin_users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Success
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $username;
            $_SESSION['login_attempts'] = 0;
            $_SESSION['last_regen'] = time();
            header('Location: /admin/index.php');
            exit;
        } else {
            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= $MAX_ATTEMPTS) {
                $_SESSION['login_lockout_until'] = time() + $LOCKOUT_SECONDS;
                $error = 'Too many failed attempts. Try again in 60 seconds.';
            } else {
                $remaining = $MAX_ATTEMPTS - $_SESSION['login_attempts'];
                $error = 'Invalid credentials. ' . $remaining . ' attempt(s) remaining.';
            }
        }
    }
} elseif ($isLocked) {
    $waitSecs = $_SESSION['login_lockout_until'] - time();
    $error = "Too many failed attempts. Try again in {$waitSecs} seconds.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — LastNexus</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Exo 2', sans-serif;
            background: #0a0e27;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .grid-bg {
            position: fixed; inset: 0;
            background-image: linear-gradient(#4FC3F7 1px, transparent 1px),
                              linear-gradient(90deg, #4FC3F7 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.03;
            pointer-events: none;
        }
        .login-box {
            position: relative;
            background: rgba(19,27,58,0.85);
            border: 1px solid rgba(79,195,247,0.3);
            backdrop-filter: blur(14px);
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 440px;
            border-radius: 8px;
        }
        .login-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            color: #4FC3F7;
            text-align: center;
            margin-bottom: 0.4rem;
            letter-spacing: 0.15em;
        }
        .login-subtitle {
            color: #64748b;
            font-size: 0.85rem;
            text-align: center;
            margin-bottom: 2rem;
            letter-spacing: 0.05em;
        }
        .form-group { margin-bottom: 1.5rem; }
        label {
            display: block;
            font-size: 0.8rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            background: rgba(10,14,39,0.8);
            border: 1px solid rgba(79,195,247,0.3);
            color: #e2e8f0;
            padding: 0.85rem 1rem;
            font-family: 'Exo 2', sans-serif;
            font-size: 1rem;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus { border-color: #4FC3F7; }
        .btn-login {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #4FC3F7, #1E88E5);
            border: none;
            color: white;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 4px;
            transition: opacity 0.2s;
            margin-top: 0.5rem;
        }
        .btn-login:hover { opacity: 0.85; }
        .btn-login:disabled { opacity: 0.5; cursor: not-allowed; }
        .error-msg {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.4);
            color: #f87171;
            padding: 0.75rem 1rem;
            border-radius: 4px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        .back-link a {
            color: #64748b;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .back-link a:hover { color: #4FC3F7; }
    </style>
</head>
<body>
<div class="grid-bg"></div>
<div class="login-box">
    <div class="login-title">ADMIN ACCESS</div>
    <div class="login-subtitle">LastNexus Control Panel</div>

    <?php if ($error): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/admin/login.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                   <?= $isLocked ? 'disabled' : '' ?> required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password"
                   <?= $isLocked ? 'disabled' : '' ?> required>
        </div>
        <button type="submit" class="btn-login" <?= $isLocked ? 'disabled' : '' ?>>
            ENTER
        </button>
    </form>

    <div class="back-link">
        <a href="/">&larr; Return to site</a>
    </div>
</div>
</body>
</html>
