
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
        session_start();

        $currentPage = 'diceroller';

        $playerDice = array();
        $computerDice = array();
        $playerTotal = 0;
        $computerTotal = 0;
        $result = "";
        $rolled = false;

        if (isset($_POST['roll'])) {
            $rolled = true;

            for ($i = 0; $i < 2; $i++) {
                $playerDice[$i] = mt_rand(1, 6);
                $playerTotal += $playerDice[$i];
            }

            for ($i = 0; $i < 3; $i++) {
                $computerDice[$i] = mt_rand(1, 6);
                $computerTotal += $computerDice[$i];
            }

            if ($playerTotal > $computerTotal) {
                $result = "You win! ($playerTotal vs $computerTotal)";
            } elseif ($playerTotal < $computerTotal) {
                $result = "Computer wins! ($computerTotal vs $playerTotal)";
            } else {
                $result = "It's a tie! ($playerTotal vs $computerTotal)";
            }
        }
        ?>

        <h1>Dice Roller</h1>
        <p class="subtitle">You roll 2 dice, the computer rolls 3. Highest total wins.</p>

        <form action="" method="post">
            <button type="submit" name="roll" value="1">Roll the Dice</button>
        </form>

        <?php if ($rolled): ?>

            <h2>Your Dice</h2>
            <div class="dice-row">
                <?php foreach ($playerDice as $die): ?>
                    <img src="dice/dice_<?= $die ?>.png" alt="Die showing <?= $die ?>" width="80">
                <?php endforeach; ?>
            </div>
            <p>Your total: <?= $playerTotal ?></p>

            <h2>Computer's Dice</h2>
            <div class="dice-row">
                <?php foreach ($computerDice as $die): ?>
                    <img src="dice/dice_<?= $die ?>.png" alt="Die showing <?= $die ?>" width="80">
                <?php endforeach; ?>
            </div>
            <p>Computer total: <?= $computerTotal ?></p>

            <h2><?= $result ?></h2>

        <?php endif; ?>
    </main>

</body>
</html>
