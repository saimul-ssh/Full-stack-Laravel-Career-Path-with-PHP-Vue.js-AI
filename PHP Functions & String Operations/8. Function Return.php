<?php

// একটি ফাংশন যা রিটার্ন করে, গুনে ও মানে ওই ফাংশন তাহার সমান হয়ে যায়। 

// গুন = ডাটা টাইপ
// মানে = ডাটার ভ্যালু
// এখানে এড ফাংশনটি একটি Variable এর মত হয়েগিয়েছে। 
// int, float, string, boolean, array, object, class ... can return anything.

function add(int $x, int $y, int $z): int {
    return $x + $y + $z;
}

$sam=add(1,2,3)+10; // এখানে ফাংশনটি variable এর মত আচরণ করছে।
echo $sam;
