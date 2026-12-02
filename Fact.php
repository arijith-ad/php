<html>
<body>
<form method="post">
    Number: <input type="number" name="n"><br><br>
    <input type="submit" name="submit" value="Find Factorial">
</form>

<?php
if(isset($_POST['submit']))
{
    $n = $_POST['n'];
    $fact = 1;

    for($i = 1; $i <= $n; $i++)
    {
        $fact = $fact * $i;
    }

    echo "Factorial of $n is $fact";
}
?>
</body>
</html>