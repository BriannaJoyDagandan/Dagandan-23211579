<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 10 - Simple Grading System</title>
</head>
<body>
    <h1>Simple Grading System</h1>
        <?php
            $math = 85;
            $english = 90;
            $science = 88;

            $average = ($math + $english + $science) / 3;

                if ($average >= 90) {
                        $grade = "A";
                } elseif ($average >= 80) {
                        $grade = "B";
                } elseif ($average >= 70) {
                        $grade = "C";
                } elseif ($average >= 60) {
                         $grade = "D";
                } else {
                        $grade = "F";
                }

            echo "<h1>Simple Grading System</h1>";
            echo "Average: " . round($average, 2) . "<br>";
            echo "Grade: $grade";
        ?>
</body>
</html>
