
<!DOCTYPE html>
<html>
<head>
    <title>Income Tax</title>
</head>
<body>

<h2>Income Tax Calculation</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Annual Income</th>
        <th>Tax Calculation</th>
    </tr>

    <tr>
        <td>Up to 250000</td>
        <td>No Tax</td>
    </tr>

    <tr>
        <td>250001 - 500000</td>
        <td>Income * 5%</td>
    </tr>

    <tr>
        <td>500001 - 1000000</td>
        <td>Income * 20%</td>
    </tr>

    <tr>
        <td>Above 1000000</td>
        <td>Income * 30%</td>
    </tr>
</table>

<br>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Annual Income:
    <input type="number" name="income" min="0" required>
    <br><br>

    <button type="submit">Calculate</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = $_POST['name'];
    $income = (int)$_POST['income'];

    echo "<br>Name: " . htmlspecialchars($name);

    if ($income <= 250000)
    {
        $tax = 0;
    }
    elseif ($income <= 500000)
    {
        $tax = $income * 0.05;
    }
    elseif ($income <= 1000000)
    {
        $tax = $income * 0.20;
    }
    else
    {
        $tax = $income * 0.30;
    }

    echo "<br>Annual Income: Rs. " . $income;
    echo "<br>Income Tax: Rs. " . number_format($tax, 2);
}

?>

</body>
</html>
