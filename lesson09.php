<?php
function isLeapYear($year) {
    if ($year % 400 == 0) {
        return true;
    } elseif ($year % 100 == 0) {
        return false;
    } elseif ($year % 4 == 0) {
        return true;
    } else {
        return false;
    }
}

for ($year = 1980; $year <= 2080; $year++) {
    if (isLeeapYear($year)) {
        echo $year . "年はうるう年です。" . PHP_EOL;
    } else {
        echo $year . PHP_EOL;
    }
}
?>
