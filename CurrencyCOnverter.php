<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 11.Currency Converter</title>
</head>
<body>
    <h1>Currency Converter</h1>
        <?php
            $amount_php = 1000;
            $usd_rate = 0.018;
            $eur_rate = 0.016;
            $jpy_rate = 2.68;

            echo "<h1>Currency Converter</h1>";
            echo "PHP $amount_php = USD " . ($amount_php * $usd_rate) . "<br>";
            echo "PHP $amount_php = EUR " . ($amount_php * $eur_rate) . "<br>";
            echo "PHP $amount_php = JPY " . ($amount_php * $jpy_rate) . "<br>";
        ?>
</body>
</html>
