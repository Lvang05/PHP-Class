<?php
$currentPage = 'loops';
session_start();
?>

<h1>Loops</h1>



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
            echo "Welcome, " . $_SESSION["username"];
            // display text
            echo "<p> Echo displays Text</p>";

            // variables
            $name ="Leon";
            $course ="PHP Development";

            echo "<p> Welcome to $course, $name </p>";

            // Simple Math
            $number1 = 5;
            $number2 = 4;
            $total = $number1 + $number2;
            echo "<p>The total is $total</p>";

            // Conditional statements
            if($total > 10){
                echo "The total is greater than 10";
            }
            else echo "The total is less than 10";

            // Loop
            for($num = 1; $num <= 10; $num++)
            {
                echo "<h1>Number: $num</h1>";
            }
            echo $number2 . ' ' . $number1;

            $num1 = '<h3>';
            $num1 .= 100;
            $num1 .='</h3>';

            echo $num1;

            $i = 1;

            while($i<7){
                echo "<h$i> Hello World </h$i>";
                $i++;
            }

            $i = 6;

            while($i>0){
                echo "<h$i> Hello World </h$i>";
                $i--;
            }

            for($i=1;$i<7;$i++) {
                echo "<h$i> Hello World </h$i>";
            }
            echo '<br /><br /><br /><br />';

            // D o u g   S m i t h
            // 0 1 2 3 4 5 6 7 8 9
            $Full_Name = "Doug Smith";

            $Position = strpos($Full_Name, ' ');
            echo $Position;

            echo '<br /><br /><br /><br />';

            $stuff = "My Stuff";

            echo '<h3>$stuff</h3>';

            echo '<br /><br /><br /><br />';

            echo strtoupper($Full_Name) . "<br />";
            echo strtolower($Full_Name). "<br />";
            echo $Full_Name. "<br />";

            echo '<br /><br /><br /><br />';
            $nameParts = explode('', $Full_Name);

            echo $nameParts(0). "<br /><br />";
            echo $nameParts(1);
            echo '<br /><br /><br /><br />';

            ?>
        </main>

    </body>
    </html>
