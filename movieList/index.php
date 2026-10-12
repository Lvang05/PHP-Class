<?php
$currentPage = 'movielist';

// db connection
include "../includes/db.php";

// Check to see if the form submitted an action
if(isset($_POST["action"])){

    // check if the add movie button was clicked
    if ($_POST["action"] == "add")
    {
        // Code
        try {
            // Get the movie title entered in the form
            $movieTitle = $_POST["movie_title"];
            // Get the movie rating entered in the form
            $movieRating = $_POST["movie_rating"];
            // Create the INSERT SQL statement
            // The ? characters are placeholders for values we will add later
            $sql = "INSERT INTO movieList (movieTitle,movieRating) 
                    VALUES(?,?)";

            // Prepare the SQL statement before sending values to the db;=
            $stmt = mysqli_prepare($con, $sql);
            // Bind the PHP variables to the ? placeholders
            // "ss" means both values are strings
            mysqli_stmt_bind_param(
                    $stmt,
                "ss",
                $movieTitle,
                $movieRating
            );

            // Execute the prepared INSERT statement
            mysqli_stmt_execute($stmt);

            // Redirect the user back to the movie list
            header("location:index.php");

            // stop running the rest of the php code after redirecting
            exit;

        }catch (mysqli_sql_exception $ex){
            // Display the database error if something goes wrong
            echo $ex;
        }

    }elseif($_POST["action"] == "remove"){
        // Code to remove
        try {
            // Get the movie ID
            $movieID = $_POST["movie_id"];

            // Create the DELETE SQL statement
            // The ? is a placeholder for the movieID
            $sql = "DELETE FROM movieList
                    WHERE movieID = ?";

            // Prepare the sql statement
            $stmt = mysqli_prepare($con, $sql);

            //Bind the movie ID to the ? placeholder
            mysqli_stmt_bind_param(
                    $stmt,
                "i",
                $movieID
            );

            // Execute the prepared DELETE statement
            mysqli_stmt_execute($stmt);

            // Redirect the user back to movie list
            header("location:index.php");

            // Stop running the rest of the PHP after redirecting
            exit;

        }catch (mysqli_sql_exception $ex){
            // Display the database error if something goes wrong
            echo $ex;
        }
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
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
    <style>


        .container {

            max-width: 900px;

            margin: 0 auto;

        }

        h1 {

            margin-bottom: 8px;

            color: #172033;

        }

        .intro {

            margin-top: 0;

            color: #5b6472;

        }

        .card {

            margin-top: 24px;

            padding: 24px;

            border: 1px solid #d9dee7;

            border-radius: 10px;

            background-color: #ffffff;

            box-shadow: 0 4px 12px rgba(23, 32, 51, 0.08);

        }

        h2 {

            margin-top: 0;

            font-size: 1.25rem;

        }

        .form-grid {

            display: grid;

            grid-template-columns: 1fr 2fr 1fr;

            gap: 16px;

        }

        label {

            display: block;

            margin-bottom: 6px;

            font-weight: bold;

        }

        input,
        select,
        button {

            width: 100%;

            padding: 10px 12px;

            border: 1px solid #aeb7c4;

            border-radius: 6px;

            font: inherit;

        }

        input:focus,
        select:focus {

            outline: 3px solid rgba(37, 99, 235, 0.2);

            border-color: #2563eb;

        }

        .add-button {

            width: auto;

            margin-top: 18px;

            border: none;

            background-color: #2563eb;

            color: #ffffff;

            font-weight: bold;

            cursor: pointer;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        th,
        td {

            padding: 14px;

            border-bottom: 1px solid #d9dee7;

            text-align: left;

        }

        th {

            background-color: #eef2f7;

            color: #364153;

        }

        td:last-child,
        th:last-child {

            text-align: right;

        }

        .remove-form {

            display: inline;

        }

        .remove-button {

            width: auto;

            border: 1px solid #dc2626;

            background-color: #ffffff;

            color: #dc2626;

            font-weight: bold;

            cursor: pointer;

        }

        .remove-button:hover {

            background-color: #dc2626;

            color: #ffffff;

        }

        @media (max-width: 650px) {

            .form-grid {

                grid-template-columns: 1fr;

            }

            .card {

                padding: 18px;

                overflow-x: auto;

            }

        }

    </style>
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
        <h3>My Movie List</h3>
        <form action="" method="post">
            <div class="form-grid">

                <div>
                    <label for="movie-title"> Movie Title</label>
                    <input placeholder="Jaws" type="text" id="movie-title" name="movie_title" required>
                </div>

                <div>
                    <label for="movie-rating"> Movie Rating</label>
                    <select name="movie_rating" id="movie-rating">
                        <option value="">Select a rating</option>
                        <option value="G">G</option>
                        <option value="PG">PG</option>
                        <option value="PG-13">PG-13</option>
                        <option value="R">R</option>
                        <option value="NC-17">NC-17</option>
                    </select>
                </div>
                <button class="add-button" type="submit" name="action" value="add">
                    Add Movie
                </button>
            </div>
        </form>

        <table>

            <tr>

                <th>ID</th>

                <th>Title</th>

                <th>Rating</th>

                <th>Action</th>

            </tr>
            <?php
            $rs = mysqli_query($con, "select * from movieList");

            while ($row = mysqli_fetch_array($rs)) {
                $movieID = $row["movieID"];
                $movieTitle = $row["movieTitle"];
                $movieRating = $row["movieRating"];

                echo "<tr>";
                echo "<td>$movieID</td>";
                echo "<td>$movieTitle</td>";
                echo "<td>$movieRating</td>";
                echo "<td>
                      <a class='edit-button' href='movieEdit.php?movie_id=$movieID'>    
                      Edit      
                      </a>
                        
                        <form action='' method='post'>
                        <input type='hidden' name='movie_id' value=$movieID>
                        <button type='submit' name='action' value='remove' class='remove-button'>Remove</button>
                        </form>
                        </td>
                        ";
                echo "</tr>";
            }
            ?>

        </table>

        <a href="movieadd.php">Add Movie</a>
    </main>

</body>
</html>