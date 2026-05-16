<?php

 $n =121;
 $temp = $n;
 $rev = 0;

 while ($n>1){
    $rem = $n % 10;
    $rev = $rev * 10 + $rem;
    $n = $n / 10;
 }

 if ($temp == $rev){
        echo"Yes plandearom";
 }
 else{
    echo"No a plandrome";
 }

?>