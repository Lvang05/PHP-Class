<?php
$currentPage = 'admin';
session_start();
$err = '';

$Username = '';
$Password = '';
$Password2 = '';
$Email = '';
$Role = '';

if($_SESSION["roleID"] != 1) {
    header("Location: index.php");
    exit;
}
else{
    include "../includes/db.php";

    $roles = [];
    $roleQuery = mysqli_query($con, "SELECT roleID, roleValue FROM role ORDER BY roleID");
    if ($roleQuery) {
        while ($row = mysqli_fetch_assoc($roleQuery)) {
            $roles[] = $row;
        }
    }

    if (isset($_POST['btnSubmit'])) {

        if (!empty($_POST['username'])) {
            $Username = trim($_POST['username']);
            if (strlen($Username) < 5) {
                $err = "Username must be at least 5 characters";
            }
        } else {
            $err = "Username is Required";
        }

        if (!empty($_POST['password'])) {
            $Password = $_POST['password'];
            if (strlen($Password) < 5) {
                $err = "Password must be at least 5 characters";
            }
        } else {
            $err = "Password is Required";
        }

        if (!empty($_POST['password2'])) {
            $Password2 = $_POST['password2'];
        } else {
            $err = "Please retype the password";
        }

        if (!empty($_POST['role'])) {
            $Role = $_POST['role'];
        } else {
            $err = "Role is Required";
        }

        if (!empty($_POST['email'])) {
            $Email = trim($_POST['email']);
            $atPos = strpos($Email, '@');
            $dotPos = strrpos($Email, '.');
            if ($atPos === false || $dotPos === false || $dotPos < $atPos) {
                $err = "Email must contain an @ and a period after the @";
            }
        } else {
            $err = "Email is Required";
        }

        if ($err === '' && $Password !== $Password2) {
            $err = "Passwords do not match";
        }

        if ($err === '') {

            $hashedPWD = password_hash($Password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO memberLogin (memberName, memberEmail, memberPassword, roleID) 
                VALUES(?,?,?,?)";
            $stmt = mysqli_prepare($con, $sql);

            if (!$stmt) {
                $err = "Prepare failed: " . mysqli_error($con);
            } else {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssi",
                    $Username,
                    $Email,
                    $hashedPWD,
                    $Role
                );

                if (!mysqli_stmt_execute($stmt)) {
                    $err = "Execute failed: " . mysqli_stmt_error($stmt);
                } else {
                    $Username = '';
                    $Password = '';
                    $Password2 = '';
                    $Email = '';
                    $Role = '';
                    $err = "Member Added To Database";
                }
            }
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
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
    <style>
        .admin-container {
            max-width: 640px;
            margin: 0 auto;
        }
        h1 {
            margin-bottom: 8px;
            color: #172033;
        }
        .card {
            margin-top: 24px;
            border: 1px solid #d9dee7;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(23, 32, 51, 0.08);
            overflow: hidden;
        }
        .card-header {
            background: #f8fafc;
            padding: 16px 24px;
            border-bottom: 1px solid #d9dee7;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        td:first-child {
            width: 160px;
            font-weight: 500;
            color: #364153;
            text-align: right;
            padding-right: 20px;
        }
        input,
        select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #aeb7c4;
            border-radius: 6px;
            font: inherit;
        }
        input:focus,
        select:focus {
            outline: 3px solid rgba(37, 99, 235, 0.2);
            border-color: #2563eb;
        }
        .button-row {
            text-align: center;
            padding: 16px;
        }
        button {
            padding: 8px 20px;
            border: 1px solid #aeb7c4;
            border-radius: 6px;
            background: #ffffff;
            cursor: pointer;
            font: inherit;
        }
        button:hover {
            background: #f1f5f9;
        }
        #err {
            color: red;
            text-align: center;
            margin: 12px 0;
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
        <div class="admin-container">
            <h1>Admin Page</h1>

            <div class="card">
                <div class="card-header">Add New Member</div>
                <h3 id="err"><?= $err ?></h3>
                <form action="" method="post">
                    <table>
                        <tr>
                            <td>Username</td>
                            <td><input type="text" name="username" value="<?= $Username ?>"></td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td><input type="password" name="password" value="<?= $Password ?>"></td>
                        </tr>
                        <tr>
                            <td>Retype Password</td>
                            <td><input type="password" name="password2" value="<?= $Password2 ?>"></td>
                        </tr>
                        <tr>
                            <td>Role</td>
                            <td>
                                <select name="role">
                                    <option value="">Select a role</option>
                                    <?php foreach ($roles as $roleRow): ?>
                                        <option value="<?= $roleRow['roleID'] ?>" <?= $Role == $roleRow['roleID'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($roleRow['roleValue']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><input type="email" name="email" value="<?= $Email ?>"></td>
                        </tr>
                    </table>
                    <div class="button-row">
                        <button type="submit" name="btnSubmit">Create New User</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>