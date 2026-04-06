<?php declare(strict_types=0); 

function fn_square2(int $x) : int {
    return $x * $x;
}

$n1 = 12;
echo "The square of $n1 is: " . fn_square2($n1) . "<br> \n";
echo "The square of ". ($n1+5) ." is: " . fn_square2($n1+5) . "<br> \n";    

$n2 = 5.5;
echo "The square of $n2 is: " . fn_square2($n2) . "<br> \n"; // doi 5.5 => so nguyen (5)

// echo "The square of ". ("hello") ." is: " . fn_square2("hello") . "<br> \n"; // loi vi "hello" khong phai la so nguyen


?>