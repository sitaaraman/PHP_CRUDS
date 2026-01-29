<?php
// Sorting functions in PHP
$arr = [5, 2, 9, 1, 5, 6, 12, 1, 11, 54, 32, 15, 22, 10];

$n = count($arr);
// Bubble Sort

for ($i = 0; $i < $n - 1;) {

    if ($arr[$i] > $arr[$i + 1]) {
        // swap
        $temp = $arr[$i];
        $arr[$i] = $arr[$i + 1];
        $arr[$i + 1] = $temp;
        // reset i to start checking from the beginning
        $i = 0;
    } else {
        $i++;
    }
}

// echo "Sorted array: ". $arr. "\n";

// print_r($arr);
echo implode(" ", $arr) . "\n";

// foreach ($arr as $value) { 
//     echo $value . " ";
// }

?>