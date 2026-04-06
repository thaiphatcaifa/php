<?php
if (isset($_GET['n1']) && isset($_GET['n2'])) {
    $n1 = $_GET['n1'];
    $n2 = $_GET['n2'];
    $result = "Result [$n1  + $n2 ] = " . ($n1 + $n2);
    echo $result;
}
?>