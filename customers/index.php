<?php
$currentPage = 'customers';
include "../includes/db.php";
if (isset($_POST["action"])) {
    if ($_POST["action"] == "add") {
        try {
            $first = trim($_POST["first"]);
            $last = trim($_POST["last"]);
            $address = trim($_POST["address"]);
            $city = trim($_POST["city"]);
            $state = trim($_POST["state"]);
            $zip = trim($_POST["zip"]);
            $phone = trim($_POST["phone"]);
            $email = trim($_POST["email"]);
            $password = $_POST["password"];
            $passwordConfirm = $_POST["password_confirm"];
            if ($password !== $passwordConfirm) {
                $formError = "Passwords do not match.";
            } elseif (
                $first === "" || $last === "" || $address === "" || $city === "" ||
                $state === "" || $zip === "" || $phone === "" || $email === "" || $password === ""
            ) {
                $formError = "All fields are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $formError = "Enter a valid email address.";
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO customers
                        (first, last, address, city, state, zip, phone, email, password)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($con, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssssss",
                    $first,
                    $last,
                    $address,
                    $city,
                    $state,
                    $zip,
                    $phone,
                    $email,
                    $passwordHash
                );
                mysqli_stmt_execute($stmt);
                header("location:index.php");
                exit;
            }
        } catch (mysqli_sql_exception $ex) {
            echo $ex;
        }
    } elseif ($_POST["action"] == "remove") {
        try {
            $customerID = $_POST["id"];
            $stmt = mysqli_prepare($con, "DELETE FROM customers WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $customerID);
            mysqli_stmt_execute($stmt);
            header("location:index.php");
            exit;
        } catch (mysqli_sql_exception $ex) {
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
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <link rel="stylesheet" href="/css/8ball.css">
    <style>
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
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
        .form-error {
            margin: 12px 0 0;
            color: #dc2626;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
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
        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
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
        <h3>Customers</h3>
        <form action="" method="post">
            <div class="form-grid">
                <div>
                    <label for="first">First Name</label>
                    <input type="text" id="first" name="first" required maxlength="50">
                </div>
                <div>
                    <label for="last">Last Name</label>
                    <input type="text" id="last" name="last" required maxlength="50">
                </div>
                <div>
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" required maxlength="120">
                </div>
                <div>
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required maxlength="60">
                </div>
                <div>
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" required maxlength="2" minlength="2" pattern="[A-Za-z]{2}" title="2-letter state code">
                </div>
                <div>
                    <label for="zip">Zip</label>
                    <input type="text" id="zip" name="zip" required pattern="[0-9]{5}" maxlength="5" title="5-digit zip">
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" required maxlength="20">
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required maxlength="120">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required minlength="8">
                </div>
                <div>
                    <label for="password_confirm">Confirm Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
                </div>
            </div>
            <?php if (!empty($formError)) { ?>
                <p class="form-error"><?php echo htmlspecialchars($formError); ?></p>
            <?php } ?>
            <button class="add-button" type="submit" name="action" value="add">
                Add Customer
            </button>
        </form>
        <table>
            <tr>
                <th>ID</th>
                <th>First</th>
                <th>Last</th>
                <th>Address</th>
                <th>City</th>
                <th>State</th>
                <th>Zip</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php
            $rs = mysqli_query($con, "SELECT * FROM customers ORDER BY id");
            while ($row = mysqli_fetch_array($rs)) {
                $customerID = $row["id"];
                echo "<tr>";
                echo "<td>" . htmlspecialchars($customerID) . "</td>";
                echo "<td>" . htmlspecialchars($row["first"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["last"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["address"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["city"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["state"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["zip"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                echo "<td>
                        <a href='customerEdit.php?id=$customerID'>Edit</a>
                        <form class='remove-form' action='' method='post' onsubmit=\"return confirm('Delete this customer?');\">
                            <input type='hidden' name='id' value='$customerID'>
                            <button type='submit' name='action' value='remove' class='remove-button'>Delete</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </main>
</div>
</body>
</html>