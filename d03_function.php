<?php
//demo ve lap trinh ham don gian trong php

function fn_square($x) {
    return $x * $x;
}


//goi ham
$result = fn_square(5);
echo "The square of 5 is: " . $result . "<br \n";

$n = 12;
echo "The square of $n is: " . fn_square($n) . "<br> \n";

echo "The square of ". ($n+5) ." is: " . fn_square($n+5) . "<br> \n";

// loi :
// echo "The square of ". ("hello") ." is: " . fn_square("hello") . "<br> \n";