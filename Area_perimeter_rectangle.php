<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 3.Area and Perimeter</title>
</head>
<body>
    <h1>Area and Perimeter of a Rectangle</h1>
        <?php
            $length = 50;
            $width = 30;

            $area = $length * $width;
            $perimeter = 2 * ($length + $width);

            echo "<h1>Area and Perimeter of a Rectangle</h1>";
            echo "Area: $area<br>";
            echo "Perimeter: $perimeter";
        ?>
</body>
</html>