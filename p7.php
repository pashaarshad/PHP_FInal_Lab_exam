<?php

 $n = 121;
 $temp = $n;
 $rev=0;
 $sum = 0;

 while($n>1){
    $rem = $n % 10;
    
    $sum = $sum + $rem;

    $rev =$rev * 10 + $rem;
    $n = $n / 10;
 }

 if($temp == $rev){
    echo"Yes, it is the palanraome ";
 }
 else{
    echo"NO, it is not a palnandrome";
 }

 echo"The sum of the numbers is $sum"

?>