<?php 
declare(strict_types= 1);

// Procedural code
$x=20;
$y=10;
$sum=$x+$y;

echo $sum;
// end of procedural code

// function
function add(int $x,int $y ) {
    $sum=$x+$y;
    echo $sum;
}
add(400,50.30);

