<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 8.String Manipulation</title>
</head>
<body>
    <h1>String Manipulation</h1>
        <?php
            $sentence = "Tung Tung Tung sahurr.";

            echo "<h1>String Manipulation</h1>";
            echo "Sentence: $sentence<br>";
            echo "Number of characters: " . strlen($sentence) . "<br>";
            echo "Number of words: " . str_word_count($sentence) . "<br>";
            echo "Uppercase: " . strtoupper($sentence) . "<br>";
            echo "Lowercase: " . strtolower($sentence);
        ?>
</body>
</html>
