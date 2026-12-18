<form method="get">

    <table border="1">

        <tr>
            <td>Enter the value of A : </td>
            <td><input type="text" name="a"></td>
        </tr>

        <br> <br>

        <tr>
            <td>Enter the value of B: </td>
            <td><input type="text" name="b"></td>
        </tr>

        <br> <br>
        <tr>
            <td></td>
            <td><input type="submit" name="submit"></td>
        </tr>
    </table>
</form>

<?php

if(isset($_GET['submit'])){
    $a = !empty($_GET['a']) ? $_GET['a'] : 0;
    $b = !empty($_GET['b']) ? $_GET['b'] : 0;
    
    $ans = $a+$b;
    echo "ans is $ans";
}


?>