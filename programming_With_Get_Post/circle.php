<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <form method="get">

    Enter the Radius : <input type="text" name="r"> <br>

    <input type="submit" name="submit" value="submit">
    </form>
</body>
</html>

<?php

if(isset($_GET['submit'])){
    $area = 3.14 * $_GET['r'] * $_GET['r'] ;
    echo $area ;
}

?>