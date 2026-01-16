<?php
//count how many numbers are bettween A & B using while loop
$a = 3;
$b = 10;

$count = 0;
$i = $a + 1;

while ($i < $b) {
    $count++;
    $i++;
}

echo $count;
?>