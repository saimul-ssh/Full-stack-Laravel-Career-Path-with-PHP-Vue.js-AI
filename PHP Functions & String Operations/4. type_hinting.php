<?php

// multiple type hinting
function multiple_type_hinting(int|float $x,int|float $y ) {
    $sum=$x+$y;
    echo $sum;
}
multiple_type_hinting(400,50.30);