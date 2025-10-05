<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 6.Salary Calculator</title>
</head>
<body>
    <h1>Salary Calculator</h1>
        <?php
            $basic_salary = 10000;
            $allowance = 6000;
            $deduction = 2000;

            $net_salary = $basic_salary + $allowance - $deduction;

            echo "<h1>Salary Calculator</h1>";
            echo "Net Salary: ₱$net_salary";
        ?>
</body>
</html>
