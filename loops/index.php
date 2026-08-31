<?php
$currentPage = 'loops';
include '../includes/header.php'
?>

<h1>Loops</h1>
<?php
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

?>

<?php
include '../includes/footer.php'
?>