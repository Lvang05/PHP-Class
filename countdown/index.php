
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

        <?php include
        "../includes/nav.php";
        ?>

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
        <?php
        $currentPage = 'countdown';
        include '../includes/header.php'
        ?>

        <?php
        // My variables
        $secPerMin = 60;
        $secPerHour =60 * $secPerMin;
        $secPerDay = 24 * $secPerHour;
        $secPerYear = 365 * $secPerDay;

        // Current Times
        $now = time();

        // Burning Man Time 2033
        $burningMan = mktime(12, 0, 0, 8, 25, 2033 );

        //Total Number of seconds between now and Burning Man
        $seconds = $burningMan - $now;

        // number of years
        $years = floor($seconds/$secPerYear);
        $seconds = $seconds - ($years * $secPerYear);

        // numbers of days
        $days = floor($seconds/$secPerDay);
        $seconds = $seconds - ($days * $secPerDay);

        // numbers of hours
        $hours = floor($seconds/ $secPerHour);
        $seconds = $seconds - ($hours * $secPerHour);

        // numbers of minutes
        $min = floor($seconds / $secPerMin);
        $seconds = $seconds - ($min * $secPerMin);

        ?>

        <h1>Countdown</h1>

        <h3>Years <?=$years?> | Days <?=$days?> | Hours <?=$hours?> | Minutes <?=$min?> | Seconds <?=$seconds?> </h3>


    </main>

</body>
</html>