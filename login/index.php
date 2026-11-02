<?php
session_start();

$currentPage = 'login';
$msg = '';

if (!empty($_POST['email'])) {
    if (!empty($_POST['password'])) {

        $Email = $_POST['email'];
        $Password = $_POST['password'];

        include "../includes/db.php";
        $sql = mysqli_prepare($con, "SELECT memberPassword,roleID,memberID from memberLogin WHERE memberEmail = ?");
        mysqli_stmt_bind_param($sql, "s", $Email);
        mysqli_stmt_execute($sql);
        $result = mysqli_stmt_get_result($sql);
        $row = mysqli_fetch_array($result);

        if($row != null){
            $DBPass = $row["memberPassword"];
            $IsPasswordGood = password_verify($Password, $DBPass);

            if($IsPasswordGood){
                $_SESSION["roleID"] = $row['roleID'];
                $_SESSION["UID"] = $row['memberID'];
                if($row["roleID"] == 1){
                    header("Location: admin.php");
                    exit;

                }else{
                    header("Location: member.php");
                    exit;
                }

            }else{
                $msg = "Sorry, wrong username or password";
            }


        }else{
            $msg = "Email does not exist";
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS // Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
    <style>
        #err {
            color: red;
        }
        .container {
            max-width: 480px;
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
            padding: 32px;
            border: 1px solid #d9dee7;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(23, 32, 51, 0.08);
        }
        h2 {
            margin-top: 0;
            font-size: 1.25rem;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input,
        button {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #aeb7c4;
            border-radius: 6px;
            font: inherit;
            margin-bottom: 16px;
        }
        input:focus {
            outline: 3px solid rgba(37, 99, 235, 0.2);
            border-color: #2563eb;
        }
        .login-button {
            border: none;
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }
        .login-button:hover {
            background-color: #1d4ed8;
        }
        .error {
            color: #dc2626;
            margin-bottom: 16px;
            font-size: 0.95rem;
        }
        @media (max-width: 650px) {
            .card {
                padding: 24px 18px;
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
        <div class="container">
            <h1>Sign In</h1>
            <p class="intro">Enter your credentials to access the system.</p>

            <div class="card">

                <h3 id='err'><?php echo $msg; ?></h3>

                <form action="" method="post">
                    <label for="username">Email</label>
                    <input type="text" id="username" name="email" placeholder="Enter username" required autofocus>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>

                    <button type="submit" name="action" value="login" class="login-button">
                        Sign In
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>