<?php

// anonymous function
// A function without any name, without any variable assign [IIF]
// IIF = Immediately invocable function -> Auto call hobe

// Example >>>
(function(){
    echo "Anonymous function | Auto Call | Mostly uses in Frontend ";
})();

$anonymous = function(){
    echo "Another example of anonymous function using variable";
};

$anonymous();


// using parameter 
$anonymous1 = function($msg){
    echo $msg;
};

$anonymous1("Example of anonymous function");

