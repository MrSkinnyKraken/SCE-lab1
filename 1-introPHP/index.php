<?php

use src\Car;
use function src\add;

require_once 'src/User.php';
include 'src/add.php';
include 'src/Car.php';


echo "hola <br />";
echo "la suma de 10 i 5 és: ", add(10, 5); echo "<br />";

$user = new src\User();
$user->setName("John Doe");

echo $user->getName();

echo "<br />";

$car = new Car("Toyota Arnau", "2026");
echo "el cotxe creat és diu ". $car->getName() . "\n";
echo "i es del any " . $car->getYear() . "\n";

echo "FIN TEST PHP"
?>
