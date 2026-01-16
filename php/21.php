<?php
//print square of even number from 1 to 10 using do while loop
$i = 1;

do {
    if ($i % 2 == 0) {
        echo ($i * $i . " ") ;
    }
    $i++;
} while ($i <= 10);
?>
