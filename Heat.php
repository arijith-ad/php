<html>
<body>
<form method="post">
    Celsius: <input type="number" name="c"><br><br>
    <input type="submit" name="submit" value="Convert">
</form>

<?php
if(isset($_POST['submit']))
{
    $c = $_POST['c'];
    $f = ($c * 9 / 5) + 32;

    echo "Celsius: $c <br>";
    echo "Fahrenheit: $f";
}
?>
</body>
</html>