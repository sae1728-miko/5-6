<?php
for ($i = 0; $i <= 4; $i++) {
    for ($j = 0; $j < 4 - $i; $j++) {
        echo $j;
    }

    for ($j = 1; $j <= $i + 1; $j++) {
        echo $j;
    }

    for ($j = $i; $j >=1; $j--) {
        echo $j;
    }

    echo PHP_EOL;
}

for ($i = 3; $i >= 0; $i--) {
    for ($j = 0; $j < 4 - $i; $j++) {
        echo "*";
    }

    for ($j = 1; $j <= $i + 1; $j++) {
        echo $j;
    }

    for ($j = $i; $j >= 1; $j--) {
        echo $j;
    }

    echo PHP_EOL;
}
?>
