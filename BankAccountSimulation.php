<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 9.Bank Account Simulation</title>
</head>
<body>
    <h1>Bank Account</h1>
        <?php
            $balance = 1000;
            $deposit = 500;
            $withdraw = 300;

            $balance = $balance + $deposit - $withdraw;

            echo "<h1>Bank Account Simulation</h1>";
            echo "Current Balance: ₱$balance";
        ?>
</body>
</html>
