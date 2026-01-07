<?php

$name = "Sayed Saimul Hossain";

echo strlen($name) ; // length জানার জন্য
echo "<br/>";
echo strrev($name) ; // string reverse করার জন্য
echo "<br/>";
echo strtolower( $name) ; // ছোট হাতের অক্ষরে নেওয়ার জন্য
echo "<br/>";
echo strtoupper( $name) ; // বড় হাতের অক্ষরে নেওয়ার জন্য
echo "<br/>";
echo str_word_count($name) ; // word count করার জন্য
echo "<br/>";
echo strpos($name,"Saimul") ; // কোন পজিশন  থেকে শুরু হয়েছে তা বের করার জন্য
echo "<br/>";
echo substr($name,0,6) ;
echo "<br/>";
echo str_replace("Hossain","Hossain Mojojojo", $name) ;
echo "<br/>";
echo ucfirst( $name) ;
echo "<br/>";
echo ucwords( $name) ;
echo "<br/>";
echo trim( $name) ;// হোয়াইট স্পেস বাদ দেওয়ার জন্য 
echo "<br/>";





