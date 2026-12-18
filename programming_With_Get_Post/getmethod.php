<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<form>

    Enter the name : <input type="text" name="Firstname"> <br>
    Enter Phone Number : <input type="text" name="Number"> <br>
    <input type="submit" name="submit" value="submit">
</form>
</body>
</html>

<?php


if(isset($_GET['submit'])){
    echo $_GET['Firstname'];
    echo $_GET['Number'];
}
?>