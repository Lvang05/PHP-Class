
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS // Control Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
</head>
<body>

<div class="noise"></div>

<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
    <span></span><span></span><span></span>
</button>

<div class="shell">

    <!-- Side navigation -->
    <aside class="sidenav" id="sidenav">
        <div class="brand">
            <span class="brand-mark">N</span>
            <span class="brand-text">NEXUS<em>OS</em></span>
        </div>

        <nav class="navlinks">
            <a href="/index.php" class="navlink <?= $currentPage === 'dashboard' ? 'active' : '' ?>" data-target="dashboard">
                <svg viewBox="0 0 24 24" class="icon"><path d="M3 13h4v8H3v-8zm7-9h4v17h-4V4zm7 5h4v12h-4V9z"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="/loops/index.php" class="navlink <?= $currentPage === 'loops' ? 'active' : '' ?>" data-target="loops">
                <svg viewBox="0 0 24 24" class="icon"><path d="M12 4V1L8 5l4 4V6a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z"/></svg>
                <span>Loops</span>
            </a>
            <a href="/magic8ball/index.php" class="navlink <?= $currentPage === 'magic8ball' ? 'active' : '' ?>" data-target="magic8ball">
                <svg viewBox="0 0 24 24" class="icon"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 4a6 6 0 0 1 6 6c0 1.5-.5 2.2-1.5 3.2S15 17 15 19h-2c0-2.5.7-3.3 1.8-4.4.8-.8 1.2-1.2 1.2-2.6a4 4 0 1 0-8 0h-2a6 6 0 0 1 6-6z"/></svg>
                <span>Magic 8 Ball</span>
            </a>
            <a href="/diceroller/index.php" class="navlink <?= $currentPage === 'diceroller' ? 'active' : '' ?>" data-target="diceroller">
                <svg viewBox="0 0 24 24" class="icon"><path d="M4 4h16v16H4V4zm4 3a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm8 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-4 4.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm-4 4.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm8 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
                <span>DiceRoller</span>
            </a>
            <a href="/countdown/index.php" class="navlink <?= $currentPage === 'countdown' ? 'active' : '' ?>" data-target="countdown">
                <svg viewBox="0 0 24 24" class="icon"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm1 10.6 4.2 2.5-.8 1.3-5-3V7h1.6z"/></svg>
                <span>Countdown</span>
            </a>
            <a href="#resources" class="navlink " data-target="resources">
                <svg viewBox="0 0 24 24" class="icon"><path d="M4 4h9l3 3v13H4V4zm9 1.5V8h2.5L13 5.5zM7 12h10v1.6H7V12zm0 3.6h10v1.6H7v-1.6z"/></svg>
                <span>Resources</span>
            </a>
        </nav>

        <div class="sidenav-footer">
            <div class="status-pill">
                <span class="dot"></span>
                <span>SYSTEM ONLINE</span>
            </div>
            <div class="operator">
                <span class="operator-avatar">LX</span>
                <div class="operator-meta">
                    <span class="operator-name">Operator_01</span>
                    <span class="operator-role">Level 4 Access</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <main class="main">