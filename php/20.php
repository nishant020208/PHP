<?php
//find numbers between 1 to 50 that are divisible by both 3 and 5 using for loop
for ($i = 1; $i <= 50; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo $i . " ";
    }
}
?>
