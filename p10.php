<?php

        $n = array(1,2,3,4,5);
        foreach($n as $x){
            echo " $x ,";
        }
        $new_val = 7;
        $pos =3;
        array_splice($n,$pos,0,$new_val);
        echo "<br>";
        foreach($n as $x){
            echo " $x ,";
        }

?>