<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 5.Swapping Variables</title>
</head>
<body>
    <h1>Swapping Variables</h1>
        <?php
            $x = 10;
            $y = 20;

            echo "<h1>Swapping Variables</h1>";
            echo "Before swap: x = $x, y = $y<br>";

                $temp = $x;
                $x = $y;
                $y = $temp;

                echo "After swap: x = $x, y = $y";
        ?>
</body>
</html>
