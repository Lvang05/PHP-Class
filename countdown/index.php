<?php
$currentPage = 'countdown';
include '../includes/header.php'
?>

<?php
// My variables
$secPerMin = 60;
$secPerHour =60 * $secPerMin;
$secPerDay = 24 * $secPerHour;
$secPerYear = 365 * $secPerDay;

// Current Times
$now = time();

// Burning Man Time 2033
$burningMan = mktime(12, 0, 0, 8, 25, 2033 );

//Total Number of seconds between now and Burning Man
$seconds = $burningMan - $now;

// number of years
$years = floor($seconds/$secPerYear);
$seconds = $seconds - ($years * $secPerYear);

// numbers of days
$days = floor($seconds/$secPerDay);
$seconds = $seconds - ($days * $secPerDay);

// numbers of hours
$hours = floor($seconds/ $secPerHour);
$seconds = $seconds - ($hours * $secPerHour);

// numbers of minutes
$min = floor($seconds / $secPerMin);
$seconds = $seconds - ($min * $secPerMin);

?>

    <h1>Countdown</h1>

<h3>Years <?=$years?> | Days <?=$days?> | Hours <?=$hours?> | Minutes <?=$min?> | Seconds <?=$seconds?> </h3>


<?php
include '../includes/footer.php'
?>