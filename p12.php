<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = "GET">
       Name :  <input type="text" name = "name">
       <br>
       age : <input type="text" name="age">
       <br>
       <input type="submit" name="login" value="submit">
    </form>

    <?php
            if(isset($_GET['login'])){
                echo $_GET['name'];
                echo "<br>";
                echo $_GET['age'];
            }
    ?>
</body>
</html>