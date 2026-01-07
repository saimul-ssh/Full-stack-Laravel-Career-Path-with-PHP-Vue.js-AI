<?php 

// callback function 
// একটা ফাংশন আরেকটা ফাংশনের প্যারামিটার হয়।

function sum($a, $b){
    echo $a+ $b."<br/>";
}

function sub($a, $b){
    echo $a- $b."<br/>";
}

function mul($a, $b){
    echo $a* $b."<br/>";
}

function div($a, $b){
    echo $a/ $b."<br/>";
}


function calculation ($callback1,$callback2,$callback3,$callback4){
    $callback1(4,2);
    $callback2(4,2);
    $callback3(4,2);
    $callback4(4,2);
}

calculation('sum','sub','mul','div');