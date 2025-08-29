<?php

$n1 = $_POST['num1'];
$n2 = $_POST['num2'];
$n3 = $_POST['num3'];
$n4 = $_POST['num4'];

$add = $n1 + $n2;
$sub = $n4 - $n3;
$mul = $n1 * $n3;
$div = $n2 / $n3;
$ave = ($n1 + $n2 + $n3 + $n4) / 4;

echo "The sum of $n1 and $n2 is $add <br>";
echo "The diff of $n4 and $n3 is $sub <br>";
echo "The product of $n1 and $n3 is $mul <br>";
echo "The quotient of $n2 and $n3 is ".round($div, 2);
echo "<br>The average of $n1, $n2, $n3 and $n4 is $ave <br>";
?>