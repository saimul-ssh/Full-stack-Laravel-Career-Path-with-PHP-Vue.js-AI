<?php


// foreach loop
$logo=["Dart","JS","Java","PHP","HTML",100,10.99];

foreach ($logo as $item) {// এখানে logo হল array . logo এর value গুলো একটি একটি করে item এর ভিতর চলে আসবে।
    echo $item."<br/>";
}

// যদি নির্দিষ্ট কোন আইটেম কে দেখাতে চাই 


$lan=["BD","ENG","GER","ARG","BRA"];
echo $lan[0];