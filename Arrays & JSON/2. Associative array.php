<?php

// Associative array ---> JSON | Data fetch from database | API -> Request -> Response | Single dimension | 
// Multi Dimension -> JSON Array
// PHP তে JSON নেই। Associative array ই হচ্ছে JSON


// key=> value | Property => value এদের কে একত্রে key-value pair বলা হয়।
// Single dimension associative array হলে JSON object পাওয়া যাবে।
$summary=[
    "learners"=> "2300",
    "course"=> "20",
    "Active_learners"=> "1500"
];

foreach ($summary as $key => $value) {//$key => $value মানে হল একটি আইটেম। 
    echo "". $key ."=>". $value ."<br/>";
}

// Associative array কে JSON এ রুপান্তর
// json_encode
echo json_encode($summary);
echo "<br/>";


// Multi dimension associative array হলে JSON Array পাওয়া যাবে।
//Multi dimension array

$marks=[
    ["Subject"=>"Bangla","Marks"=> "89"],
    ["Subject"=>"English","Marks"=> "88"],
    ["Subject"=>"Math","Marks"=> "98"]
];
//print_r($marks);
// convert in json
echo json_encode($marks);
echo "<br/>";

foreach($marks as $items){
    foreach($items as $key => $value){
        echo $key." ".$value."<br/>";
    }
}

