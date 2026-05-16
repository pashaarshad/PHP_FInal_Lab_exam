<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = "POST">
       String :  <input type="text" name = "str">
       <br>
      
       <input type="submit" name="login" value="submit">
</body>
<?php

 if(isset($_POST['login'])){
    echo"Your String is : ",$_POST['str'];
 }
?>
</html>