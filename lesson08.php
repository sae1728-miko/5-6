<?php
$arr = [99, 3, 12, 45, 60, 100, 31, 7, 28];

$len = count($arr);

for ($i = 0; $i < $len - 1; $i++) {
    for ($j = 0; $j < $len - 1 - $i; $j++) {
        if ($arr[$j] > $arr[$j + 1]) {
            $tmp = $arr[$j];
            $arr[$j] = $arr[$j + 1];
            $arr[$j + 1] = $tmp;
        }
    } 
}

for ($i = 0; $i < $len; $i++) {
    echo $arr[$i];
    if ($i < $len - 1) {
        echo ", ";
    }
}
echo PHP_EOL;
?>