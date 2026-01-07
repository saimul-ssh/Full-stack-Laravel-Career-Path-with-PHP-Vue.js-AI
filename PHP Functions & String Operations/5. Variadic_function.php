<?php

//Variadic function
//can pass unlimited number of parameter

function numbers(...$items){
    print_r($items);
}
numbers("Sayed", "Saimul", "Hossain",29,172.36);
