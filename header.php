<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isGameStudio = in_array($currentPage, [
    'game-studio.php'
]);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$isAdmin = !empty($_SESSION['admin_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* ================= BASE ================= */
body {
    margin: 0;
    padding-top: 150px;
    background: #0a0e27;
    color: #e2e8f0;
    font-family: "Exo 2", sans-serif;
}

/* ================= HEADER ================= */
#main-nav {
    position: fixed;
    inset: 0 0 auto 0;
    z-index: 1000;
    background: rgba(10,14,39,0.9);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(79,195,247,0.25);
}

/* shared center container (THIS is the fix) */
.menu-center {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: center;
}

/* ================= TOP ROW ================= */
.nav-top {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    padding: 1.2rem 2rem;
}

/* logo */
.logo-wrap {
    justify-self: start;
}

/* main nav */
.main-nav {
    display: flex;
    gap: 3.5rem;
    justify-content: center;
}

.main-nav a {
    color: #e2e8f0;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    position: relative;
}

.main-nav a.active::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -10px;
    width: 100%;
    height: 2px;
    background: #7dd3fc;
}

/* CTA */
.cta {
    justify-self: end;
    margin-left: 2.5rem;
    padding: 0.75rem 2.1rem;
    background: linear-gradient(135deg,#4FC3F7,#1E88E5);
    border: none;
    color: white;
    font-family: "Orbitron";
    font-weight: 700;
    cursor: pointer;
}

/* ================= SUB MENU ================= */
.sub-row {
    border-top: 1px solid rgba(79,195,247,0.25);
    background: linear-gradient(
        180deg,
        rgba(10,14,39,0.85),
        rgba(5,8,20,0.95)
    );
}

.sub-nav {
    display: flex;
    gap: 3rem;
    align-items: center;
    padding: 14px 0;
    font-family: "Orbitron", sans-serif;
}

.sub-nav a {
    color: #cfe6ff;
    font-size: 13px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    text-decoration: none;
}

.sub-nav a:hover {
    color: #7dd3fc;
}

.sub-divider {
    width: 1px;
    height: 22px;
    background: linear-gradient(
        180deg,
        transparent,
        rgba(79,195,247,0.6),
        transparent
    );
}

/* ================= RESPONSIVE ================= */
@media (max-width: 900px) {
    body { padding-top: 170px; }
}
</style>
</head>

<body>

<nav id="main-nav">

    <!-- TOP ROW -->
    <div class="menu-center">
        <div class="nav-top">

            <!-- LOGO (UNCHANGED SVG) -->
            <div class="logo-wrap">
                <a href="index.php">
                                    <svg class="logo-svg" width="360" height="110" viewBox="0 0 720 220" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="nexusGlow" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#4FC3F7">
                                <animate attributeName="stop-color"
                                         values="#4FC3F7;#81D4FA;#4FC3F7"
                                         dur="4s" repeatCount="indefinite"/>
                            </stop>
                            <stop offset="100%" stop-color="#1E88E5">
                                <animate attributeName="stop-color"
                                         values="#1E88E5;#1565C0;#1E88E5"
                                         dur="4s" repeatCount="indefinite"/>
                            </stop>
                        </linearGradient>
                        <filter id="softGlow" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur stdDeviation="4" result="blur"/>
                            <feMerge>
                                <feMergeNode in="blur"/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>
                    </defs>

                    <g transform="translate(80,110)" filter="url(#softGlow)">
                        <circle r="46" stroke="url(#nexusGlow)" stroke-width="4" fill="none"/>
                        <circle r="28" stroke="#4FC3F7" stroke-width="2" fill="none" opacity="0.6"/>
                        <path d="M -40 0 A 40 40 0 0 1 40 0" stroke="#1E88E5" stroke-width="3" fill="none"/>
                        <path d="M 0 -40 A 40 40 0 0 1 0 40" stroke="#1E88E5" stroke-width="3" fill="none"/>
                        <circle r="6" fill="#4FC3F7">
                            <animate attributeName="r" values="6;9;6" dur="2s" repeatCount="indefinite"/>
                            <animate attributeName="opacity" values="0.6;1;0.6" dur="2s" repeatCount="indefinite"/>
                        </circle>
                    </g>

                    <text x="160" y="135" font-size="72"
                          font-family="Segoe UI, Inter, Arial, sans-serif"
                          font-weight="700" letter-spacing="2" fill="#E6ECF2">
                        LAST<tspan fill="url(#nexusGlow)">NEXUS</tspan>
                    </text>
                    <text x="165" y="170" font-size="20"
                          font-family="Segoe UI, Inter, Arial, sans-serif"
                          letter-spacing="3" fill="#4FC3F7">
                        GAMING &amp; GAME STUDIO
                    </text>
                </svg>
                </a>
            </div>

            <!-- MAIN NAV (CENTERED ON SUB MENU) -->
            <nav class="main-nav">
                <a href="index.php">HOME</a>
                <a href="index.php#news">NEWS</a>
                <a href="worlds.php">WORLDS</a>
                <a href="game-studio.php" class="active">GAME STUDIO ▾</a>
                <a href="community.php">COMMUNITY</a>
            </nav>

            <!-- CTA -->
            <div style="display:flex; align-items:center; gap:1rem;">
                <button class="cta">JOIN NOW</button>
                <?php if ($isAdmin): ?>
                <a href="/admin/index.php" style="color:#4FC3F7;font-size:0.75rem;text-decoration:none;font-family:'Orbitron',sans-serif;letter-spacing:0.1em;white-space:nowrap;">ADMIN</a>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- SUB MENU -->
<?php if ($isGameStudio): ?>
<div class="sub-row">
    <div class="menu-center">
        <nav class="sub-nav">
            <a href="#projects">PROJECTS</a>
            <a href="#staff">STAFF</a>
            <a href="#about">ABOUT</a>

            <span class="sub-divider"></span>

            <a href="music.php">MUSIC</a>
            <a href="#images">IMAGES</a>
            <a href="#tools">TOOLS</a>
        </nav>
    </div>
</div>
<?php endif; ?>

</nav>

</body>
</html>
