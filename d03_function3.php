<?php
//demo ham co doi so la kieu dc tham chieu (call by reference) trong php

function fn_increment(&$x = 10, &$y= 20, $z= 30) {
    $x++;
    $y *=2;
    $z += 5;

    echo "\t Inside function: x = $x, y = $y, z = $z <br> \n";
}

$n1 = 5;
$n2 = 10;   
$n3 = 15;

echo "Before function call: n1 = $n1, n2 = $n2, n3 = $n3 <br> \n";
fn_increment($n1, $n2, $n3);
echo "After function call: n1 = $n1, n2 = $n2, n3 = $n3 <br> \n";

echo "\nCall function without arguments: <br> \n";
fn_increment();

echo "\nCall function with named arguments: <br> \n";
echo "Before function call: n1 = $n1, n2 = $n2, n3 = $n3 <br> \n";
fn_increment(y: $n2, z: $n3, x: $n1);
echo "After function call: n1 = $n1, n2 = $n2, n3 = $n3 <br> \n";   