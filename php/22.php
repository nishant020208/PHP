<?php
//print numbers from one to humbred which are divisible by 3 using while loop
$i = 1;

while ($i <= 100) {
    if ($i % 3 == 0) {
        echo $i . " ";
    }
    $i++;
}
?>
