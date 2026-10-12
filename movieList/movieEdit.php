<?php

include "../includes/db.php";
// Load the movie
if(isset($_GET["movie_id"])){
    try{
        $movieID = $_GET["movie_id"];
// Incorrect way to set up sql... SQL Injection prone
//        $sql = "SELECT * FROM movieList
//                WHERE movieID = $movieID";
        // Proper way
        $sql = mysqli_prepare($con, "SELECT * FROM movieList WHERE movieID = ?");

        // Bind params
        mysqli_stmt_bind_param($sql, "i", $movieID);

        // Execute it
        mysqli_stmt_bind_param($sql);

        // Get entire record set
        $results = mysqli_stmt_more_results($sql);

        // Get the specific row
        $row = mysqli_fetch_array($results);

        $movieTitle = $row["movieTitle"];
        $movieRating = $row["movieRating"];
    }catch(mysqli_sql_exception $ex){
        echo $ex;
    }
}

// SAVE CHANGES
if(isset($_POST["movie_id"])){
    try{
        $movieID = $_POST["movie_id"];
        $movieTitle = $_POST["movie_title"];
        $movieRating = $_POST["movie_rating"];

        $sql = "UPDATE movieList
                SET movieTitle = '$movieTitle',
                    movieRating = '$movieRating'
                WHERE movieID = $movieID";

        mysqli_query($con, $sql);

        header("location:index.php");

    }catch(mysqli_sql_exception $ex){
        echo $ex;
    }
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
            "nav.php";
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
        <form action="" method="post">
            <input type="hidden" name="movie_id" value="<?= $movieID?>">

            <label for="movie-title">Movie Title</label>
            <input type="text" id="movie-title" name="movie_title" value="<?=$movieTitle?>" required>

            <label for="movie-rating">Movie Rating</label>
            <select name="movie_rating" id="movie-rating" required>
                <option value="G"
                <?= $movieRating == "G" ? "selected" : "" ?>>
                    G
                </option>
                <option value="PG"
                    <?= $movieRating == "PG" ? "selected" : "" ?>>
                    PG
                </option>
                <option value="PG-13"
                    <?= $movieRating == "PG-13" ? "selected" : "" ?>>
                    PG-13
                </option>
                <option value="R"
                    <?= $movieRating == "R" ? "selected" : "" ?>>
                    R
                </option>
                <option value="NC-17"
                    <?= $movieRating == "NC-17" ? "selected" : "" ?>>
                    NC-17
                </option>
            </select>
            <button type="submit">
                Save changes
            </button>
            <a href="index.php">Cancel</a>
        </form>
    </main>

</body>
</html>