<html>
<body>
<form method="post">
    Number 1: <input type="number" name="n1"><br><br>
    Number 2: <input type="number" name="n2"><br><br>
    Number 3: <input type="number" name="n3"><br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if(isset($_POST['submit']))
{
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];

    $avg = ($n1 + $n2 + $n3) / 3;

    echo "Average: $avg";
}
?>
</body>
</html>