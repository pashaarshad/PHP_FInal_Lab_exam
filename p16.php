<?php

$conn = mysqli_connect("localhost","root","root");

if(!$conn){
    die("Unsuffual Connection");
}
else{
    echo"Connection suffuly done ok";
}

$createing = "Create Database if not exists std";

if(mysqli_query($conn,$createing)){
    echo"Databasees created arshad";
}
else{
    echo"Databae creating failed";
}