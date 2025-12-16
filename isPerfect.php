<?php
function isPerfect($n) {
    if ($n <=1) {
        return false;
    }
    $sum = 1;
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i == 0) {
            $sum += $i;
            if ($i != $n / $i) {
                $sum += $n / $i;
            }
        }
    }
    return $sum == $n;
}

function findPerfect($arr) {
    foreach ($arr as $num) {
        if (isPerfect($num)) {
            return $num;
        }
    }
    return null;
}

echo findPerfect([1, 2, 3, 4, 5, 6, 7]);
?>