<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 7 - BMI Calculator</title>
</head>
<body>
    <h1>BMI Calculator</h1>
        <?php
            $weight = 55; 
            $height = 1.6; 
            $bmi = $weight / ($height * $height);

            echo "<h1>BMI Calculator</h1>";
            echo "Your BMI is: " . round($bmi, 2);
        ?>
</body>
</html>
