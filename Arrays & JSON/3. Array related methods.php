<?php 


$logo=["Dart","JS","Java","PHP","HTML",100,10.99];
echo count($logo);// কত গুলো element আছে তা count করার জন্য ব্যবহার করা হয়।

$number=[3,5,7,8,9];
echo array_sum($number);
echo array_product($number);
echo sort($number);
echo rsort($number);//reverse sort


$summary=[
    "learners"=> "2300",
    "course"=> "20",
    "Active_learners"=> "1500"
];


$keys=array_keys($summary);// Associative array থেকে keys কে আলাদা করবে।
$values=array_values($summary);// Associative array থেকে values কে আলাদা করবে।
print_r($keys);



//array push
$logo=["Dart","JS","Java","PHP","HTML",100,10.99];
array_push( $logo,"200","450","800","950",100,0);
print_r($logo);



// Array pop
$logo=["Dart","JS","Java","PHP","HTML",100,10.99];
array_pop($logo);
print_r( $logo );

// array merged 
$array1=['A','B','C'];
$array2=['B','D','F'];
$merged=array_merge($array1,$array2);
print_r( $merged );




