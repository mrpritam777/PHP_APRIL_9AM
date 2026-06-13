<?php
function findLargest($arr) {
    $largest = $arr[0];

    foreach ($arr as $num) {
        if ($num > $largest) {
            $largest = $num;
        }
    }

    return $largest;
}




// function reverseString($str) {
//     return strrev($str);
// }

// echo reverseString("Hello");




function isPrime($num) {
    if ($num <= 1) {
        return false;
    }

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return false;
        }
    }

    return true;
}




function fibonacci($n) {
    if ($n == 0) return 0;
    if ($n == 1) return 1;

    return fibonacci($n - 1) + fibonacci($n - 2);
}



function countVowels($str) {
    $count = 0;
    $vowels = ['a','e','i','o','u'];

    $str = strtolower($str);

    for($i = 0; $i < strlen($str); $i++) {
        if(in_array($str[$i], $vowels)) {
            $count++;
        }
    }

    return $count;
}








function removeDuplicates($arr) {
    return array_unique($arr);
}

$numbers = [1,2,2,3,4,4,5];





?>