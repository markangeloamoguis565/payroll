<?php

//Input variables
$Item = "Ballpen";
$Quantity = 10;
$Price = 20;
$Fdiscount = 0.1;
$CustomerP = 300;

//Computation of the variables 
$Total = $Quantity * $Price;
$Discount = $Fdiscount * $Total;
$FinalP = $Total - $Discount;
$Change = $CustomerP - $FinalP;

//Ouput the variables 
echo "Purchase Summary";
echo "<br>------------------";
echo "<br>Item: ". $Item;
echo "<br>Quantity: P". $Quantity;
echo "<br>Price per item: P". $Price;
echo "<br>Total before discount: P". $Total;
echo "<br>Discount(10%): P". $Discount;
echo "<br>Total after discount: P". $FinalP;
echo "<br>Amount paid: P". $CustomerP;
echo "<br>Change: P". $Change;

?>