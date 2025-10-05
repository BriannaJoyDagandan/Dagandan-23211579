<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 4 - Temperature Converter</title>
</head>
<body>
    <h1>Temperature Converter</h1>
        <?php
            $celsius = 30;
            $fahrenheit = ($celsius * 9/5) + 32;

            echo "<h1>Temperature Converter</h1>";
            echo "$celsius °C = $fahrenheit °F";
        ?>
</body>
</html>