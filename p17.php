<?php

$conn  = mysqli_connect("localhost","root","root","std");

if(!$conn){
    die("Not connected");
}
else{
    echo"Conncted";
}
$sql = "create table if not exists stqqd (name varchar(50),class varchar(20))";

if(mysqli_query($conn,$sql)){
    echo" Table created";
}
else{
    echo"Table not created";
}

?>