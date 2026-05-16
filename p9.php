<?php
$str1 = "arshad pasha ";
$str2= "Pasha";

echo "The Length function ",strlen($str1);
echo " <br> The Upper Case :  ",strtoupper($str1);
echo "<br> THe lower case : ",strtolower($str2);
echo "<br> The reverse function ",strrev($str1);
echo"<br> The Possiion Function",strpos($str1,"pasha");
echo "<br> The Replace : ",str_replace("pasha","boss",$str1);
echo "<br> The Fisr Upper Letter :",ucfirst($str1);
echo "<br> The Fisr lower Letter :",lcfirst($str2); 
?>