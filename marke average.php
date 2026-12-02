
<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Calculation</title>
</head>
<body>

<h2>Student Mark Calculation</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Average</th>
        <th>Grade</th>
    </tr>

    <tr>
        <td>90 - 100</td>
        <td>A+</td>
    </tr>

    <tr>
        <td>80 - 89</td>
        <td>A</td>
    </tr>

    <tr>
        <td>70 - 79</td>
        <td>B</td>
    </tr>

    <tr>
        <td>60 - 69</td>
        <td>C</td>
    </tr>

    <tr>
        <td>50 - 59</td>
        <td>D</td>
    </tr>

    <tr>
        <td>Below 50</td>
        <td>Fail</td>
    </tr>
</table>

<br>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Subject 1:
    <input type="number" name="m1" min="0" max="100" required>
    <br><br>

    Subject 2:
    <input type="number" name="m2" min="0" max="100" required>
    <br><br>

    Subject 3:
    <input type="number" name="m3" min="0" max="100" required>
    <br><br>

    <button type="submit">Calculate</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = $_POST['name'];
    $m1 = (int)$_POST['m1'];
    $m2 = (int)$_POST['m2'];
    $m3 = (int)$_POST['m3'];

    $total = $m1 + $m2 + $m3;

    $average = $total / 3;

    if ($average >= 90)
    {
        $grade = "A+";
    }
    elseif ($average >= 80)
    {
        $grade = "A";
    }
    elseif ($average >= 70)
    {
        $grade = "B";
    }
    elseif ($average >= 60)
    {
        $grade = "C";
    }
    elseif ($average >= 50)
    {
        $grade = "D";
    }
    else
    {
        $grade = "Fail";
    }

    echo "<br>Name: " . htmlspecialchars($name);
    echo "<br>Total Marks: " . $total;
    echo "<br>Average: " . number_format($average, 2);
    echo "<br>Grade: " . $grade;
}

?>

</body>
</html>
