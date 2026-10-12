<?php
$currentPage = 'customers';
include "../includes/db.php";

$customerID = $_GET["id"] ?? $_POST["id"] ?? 0;
$first = $last = $address = $city = $state = $zip = $phone = $email = "";

if (isset($_POST["id"]) && ($_POST["action"] ?? "") == "update") {
    try {
        $customerID = $_POST["id"];
        $first = trim($_POST["first"]);
        $last = trim($_POST["last"]);
        $address = trim($_POST["address"]);
        $city = trim($_POST["city"]);
        $state = trim($_POST["state"]);
        $zip = trim($_POST["zip"]);
        $phone = trim($_POST["phone"]);
        $email = trim($_POST["email"]);

        $sql = "UPDATE customers
                SET first = ?, last = ?, address = ?, city = ?,
                    state = ?, zip = ?, phone = ?, email = ?
                WHERE id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssi",
            $first,
            $last,
            $address,
            $city,
            $state,
            $zip,
            $phone,
            $email,
            $customerID
        );
        mysqli_stmt_execute($stmt);
        header("location:index.php");
        exit;
    } catch (mysqli_sql_exception $ex) {
        echo $ex;
    }
}

if ($customerID) {
    try {
        $stmt = mysqli_prepare($con, "SELECT * FROM customers WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $customerID);
        mysqli_stmt_execute($stmt);
        $results = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_array($results);
        if ($row) {
            $first = $row["first"];
            $last = $row["last"];
            $address = $row["address"];
            $city = $row["city"];
            $state = $row["state"];
            $zip = $row["zip"];
            $phone = $row["phone"];
            $email = $row["email"];
        }
    } catch (mysqli_sql_exception $ex) {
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
    <style>
        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
        }
        input,
        button {
            width: 100%;
            max-width: 420px;
            padding: 10px 12px;
            border: 1px solid #aeb7c4;
            border-radius: 6px;
            font: inherit;
        }
        button {
            width: auto;
            margin-top: 18px;
            border: none;
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
        }
        a {
            margin-left: 12px;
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
        <h3>Edit Customer</h3>
        <form action="" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($customerID) ?>">
            <input type="hidden" name="action" value="update">
            <label for="first">First Name</label>
            <input type="text" id="first" name="first" value="<?= htmlspecialchars($first) ?>" required>
            <label for="last">Last Name</label>
            <input type="text" id="last" name="last" value="<?= htmlspecialchars($last) ?>" required>
            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?= htmlspecialchars($address) ?>" required>
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="<?= htmlspecialchars($city) ?>" required>
            <label for="state">State</label>
            <input type="text" id="state" name="state" value="<?= htmlspecialchars($state) ?>" required maxlength="2">
            <label for="zip">Zip</label>
            <input type="text" id="zip" name="zip" value="<?= htmlspecialchars($zip) ?>" required pattern="[0-9]{5}">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            <button type="submit">Save changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</div>
</body>
</html>