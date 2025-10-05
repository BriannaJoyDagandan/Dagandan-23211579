<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 12.Travel Cost Estimator</title>
</head>
<body>
    <h1>Travel cost estimator</h1>
        <?php
            $distance = 150; // km
            $fuel_consumption = 15; // km per liter
            $fuel_price = 65; // per liter

            $fuel_needed = $distance / $fuel_consumption;
            $travel_cost = $fuel_needed * $fuel_price;

            echo "<h1>Travel Cost Estimator</h1>";
            echo "Estimated travel cost: ₱" . round($travel_cost, 2);
        ?>
</body>
</html>
