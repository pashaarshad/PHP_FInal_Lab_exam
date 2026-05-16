<?php
  

  class a{
    public $name;
    function __construct($name){
        echo "I Am __construct";
        echo "<br>";
        echo"$name";
    }
    function __destruct(){
        echo"<br> <br>";
        echo"I am __destruct";
    }
  }

  $obj = new a("Arshad");
  


?>