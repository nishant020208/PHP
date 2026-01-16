<?php
//Strings Functions

$stmt = "In Uttrayan, I love to eat Undhiyu.";
echo $stmt . "<br>";
echo "The length of " . "my string is " . strlen($stmt);
echo "<br>";
echo "Total Number of words : " . str_word_count($stmt);
echo "<br>";
echo "Reverse of String : " . strrev($stmt);
echo "<br>";
echo strpos($stmt,"Undhiyu");
echo "<br>";
echo str_repeat($stmt,4);

?>