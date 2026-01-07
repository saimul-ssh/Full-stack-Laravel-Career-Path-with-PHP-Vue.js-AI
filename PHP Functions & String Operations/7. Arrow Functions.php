<?php

// arrow function

/*
function add(int $x,int $y ) {
    $sum=$x+$y;
    echo $sum;
}
add(400,50.30);

*/

$sum=fn($x, $y) => $x + $y;
echo $sum(10,20);