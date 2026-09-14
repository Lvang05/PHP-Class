<?php
$currentPage = 'dashboard';
include 'includes/header.php';
session_start();
$_SESSION["username"] = "Leon";
    ?>

       <h1>Dashboard</h1>

<?php
        include 'includes/footer.php'
?>