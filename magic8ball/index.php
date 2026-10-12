<?php
$currentPage = 'magic8ball';
session_start();
if (isset($_POST['question'])) {
    $question = $_POST['question'];
} else {
    $question = "";
}
if (isset($_SESSION["PrevQuest"])) {
    $PrevQuest = $_SESSION["PrevQuest"];
} else {
    $PrevQuest = "";
}
if ($question == "") {
    $answer = "Ask me a question";
}elseif(substr($question, -1) !="?") {
    $answer = "Ask me a question with a question mark";
}elseif($question == $PrevQuest){
    $answer = "Ask me a NEW questions!";
} else {
    $responses = array();
    $responses[0] = "It is certain";
    $responses[1] = "It is decidedly so";
    $responses[2] = "Without a doubt";
    $responses[3] = "Yes definitely";
    $responses[4] = "You may rely on it";
    $responses[5] = "As I see it, yes";
    $responses[6] = "Most likely";
    $responses[7] = "Outlook good";
    $responses[8] = "Yes";
    $responses[9] = "Signs point to yes";
    $responses[10] = "Reply hazy, try again";
    $responses[11] = "Ask again later";
    $responses[12] = "Better not tell you now";
    $responses[13] = "Cannot predict now";
    $responses[14] = "Concentrate and ask again";
    $responses[15] = "Don't count on it";
    $responses[16] = "My reply is no";
    $responses[17] = "My sources say no";
    $responses[18] = "Outlook not so good";
    $responses[19] = "Very doubtful";
    $answer = $responses[mt_rand(0, 19)];
    $_SESSION["PrevQuest"] = $question;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS // Control Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
</head>
<body>
<div class="noise"></div>
<button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
    <span></span><span></span><span></span>
</button>
<div class="shell">
    <aside class="sidenav" id="sidenav">
        <div class="brand">
            <span class="brand-mark">N</span>
            <span class="brand-text">NEXUS<em>OS</em></span>
        </div>
        <?php include "../includes/nav.php"; ?>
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
    <main class="main">
        <h1>Magic 8 Ball</h1>
        <p class="subtitle">Type a yes or no question, then give it a shake</p>
        <form action="" method="post">
            <div class="question-row">
                <input type="text" id="question" name="question" placeholder="Will I pass this assignment?"
                       value="<?= $question ?>">
            </div>
            <button type="submit" id="shakeBtn">Shake</button>
        </form>
        <div class="ball-wrap">
            <div class="ball" id="ball">
                <div class="window">
                <span id="answer">
                <!-- PHP GOES HERE  -->
                <?= $answer ?>
                </span>
                </div>
            </div>
        </div>
        <script>
            const form = document.querySelector('form');
            const ball = document.getElementById('ball');
            form.addEventListener("submit", function () {
                event.preventDefault();
                ball.classList.add('shaking');
                setTimeout(function () {
                    form.submit();
                    ball.classList.remove('shaking')
                }, 600);
            })
        </script>
    </main>
</div>
</body>
</html>