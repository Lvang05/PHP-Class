<?php
$currentPage = 'magic8ball';
include '../includes/header.php';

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


<?php
include '../includes/footer.php'
?>