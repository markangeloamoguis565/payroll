<?php
 $age = 18;
 $gender = "Female";

 if ($gender == "Male") {
    if ($age == 21) {
        echo "Your age is: $age";
        echo "<br>Your gender is: $gender";
        echo "<br>You are Male Debutant";
    } else {
        echo "You are Male but Not Debutant";
    }
    
 } elseif ($gender == "Female") {
    if ($age == 18) {
        echo "Your age is: $age";
        echo "<br>Your gender is: $gender";
        echo "<br>You are Female Debutant";
    } else {
       echo "You are Female but Not Debutant";
    }
 }
 else {
    echo "Invalid Gender";
 }
?>