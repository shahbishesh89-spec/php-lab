<?php
 $str ="Hello World";
 //string Length
 echo "Length:" .strlen($str)."<br>";
 // Word Count
 echo "Words:".str_word_count($str)."<br>";
 // Reverse string
 echo "Reversed:" .strrev($str)."<br>";
 // Replace pspell_save_word
 echo "Replaced:".str_replace("word","PHP",$str)."<br>";
 ?>
