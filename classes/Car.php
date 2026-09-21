<?php

namespace classes;

class Car
{
    public $make;

    public $model;

    public $year;

    public $color;

public $status;

    function moveForward()
    {
        echo 'The car is moving forward';
        $this->status = 'forward';
}
    function moveReverse()
    {
        echo 'The car is moving in reverse';
        $this->status = 'R=reverse';
    }
}

$myCar = new Car();

$myCar->make = "Tesla";
$myCar->model= "Y";
$myCar->year= 2023;
$myCar->color= "Gray";

//echo "My car is a" . " " . $myCar->color . " " . $myCar->make . " " . "Model" . " " . $myCar->model;
echo $myCar->moveForward();
echo $myCar->status;