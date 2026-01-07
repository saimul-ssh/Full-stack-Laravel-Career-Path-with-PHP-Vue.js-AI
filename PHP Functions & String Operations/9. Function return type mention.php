<?php

function add(int $x, int $y, int $z): int|float|string { // : দিয়ে এর পর টাইপ নির্ধারণ করে দিতে হয়।
    return $x + $y + $z;
}

$sam=add(1,2,3)+10; // এখানে ফাংশনটি variable এর মত আচরণ করছে।
echo $sam;