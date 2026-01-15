<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Garden of Jaymee</title>

</head>
<body>

<h2>PHP Built-in Functions Demonstration</h2>

<!-- Jaymee J. Santos-->
<!-- CYB-201 -->
 <!-- Making a php built-in structure project makes a changing the case of the characters where tables are functions and results. -->

<!-- Changing the Case of Characters -->
<table>
    <caption>Changing the Case of Characters</caption>
    <tr><th>Function</th><th>Result</th></tr>
    <?php
        $str = "HOLY ANGEL UNIVERSITY";
        echo "<tr><td>Lowercase</td><td>" . strtolower($str) . "</td></tr>";
        echo "<tr><td>Uppercase</td><td>" . strtoupper($str) . "</td></tr>";
        echo "<tr><td>Capitalize</td><td>" . ucwords(strtolower($str)) . "</td></tr>";
    ?>
</table>

<!--Using a lowerCase, UpperCase and Capitalize with the use of strtolower for lowercase, strtoupper for uppercase and ucwords for capitalize -->

<!-- Counting Characters and Words -->
<table>
    <caption>Counting Characters and Words</caption>
    <tr><th>Function</th><th>Result</th></tr>
    <?php
        $name = "Jaymee Santos";
        echo "<tr><td>Original String</td><td>" 
        . $name . "</td></tr>";
        echo "<tr><td>Number of Characters</td><td>" .
         strlen($name) . "</td></tr>";
        echo "<tr><td>Number of Words</td><td>" . str_word_count($name) . "</td></tr>";
    ?>
</table>

<!-- Counting characters is done using the strlen() function, while counting words is done using str_word_count(). -->

<!-- Removing and Replacing Characters -->
<table>
    <caption>Removing and Replacing Characters</caption>
    <tr><th>Function</th><th>Result</th></tr>
    <?php
        $sample = "  Good Day! ";
        echo "<tr><td>Remove whitespaces from left</td><td>'" . ltrim($sample) . "'</td></tr>";
        echo "<tr><td>Remove whitespaces from right</td><td>'" . rtrim($sample) . "'</td></tr>";
        echo "<tr><td>Remove whitespaces from left and right</td><td>'" . trim($sample) . "'</td></tr>";
        echo "<tr><td>String Replace</td><td>" . str_replace("World", "PHP", $sample) . "</td></tr>";
        echo "<tr><td>String Repeat</td><td>" . str_repeat("Love", 5) . "</td></tr>";
    ?>
</table>

<!-- Trimming whitespaces is done using ltrim(), rtrim(), and trim(). String replacement is done using str_replace(), and string repetition is done using str_repeat(). -->

<!-- Other Built-in Functions -->
<table>
    <caption>Other Built-in Functions</caption>
    <tr><th>Function</th><th>Result</th></tr>
    <?php
        $num = -42.75;
        $array = [1, 5, 2, 10];
        $text = "PHP Built-in Functions";

        echo "<tr><td>Absolute Value (abs)</td><td>" . abs($num) . "</td></tr>";
        echo "<tr><td>Round Number (round)</td><td>" . round($num) . "</td></tr>";
        echo "<tr><td>Get Random Number (rand)</td><td>" . rand(1,100) . "</td></tr>";
        echo "<tr><td>Get Maximum Value (max)</td><td>" . max($array) . "</td></tr>";
        echo "<tr><td>Get Minimum Value (min)</td><td>" . min($array) . "</td></tr>";
        echo "<tr><td>Reverse String (strrev)</td><td>" . strrev($text) . "</td></tr>";
        echo "<tr><td>Convert to MD5 Hash (md5)</td><td>" . md5($text) . "</td></tr>";
        echo "<tr><td>Convert to SHA1 Hash (sha1)</td><td>" . sha1($text) . "</td></tr>";
        echo "<tr><td>Check if Variable is String (is_string)</td><td>" . (is_string($text) ? 'Yes' : 'No') . "</td></tr>";
        echo "<tr><td>Count Array Elements (count)</td><td>" . count($array) . "</td></tr>";
        echo "<tr><td>Implode Array to String</td><td>" . implode(", ", $array) . "</td></tr>";
    ?>
</table>

<!-- Demonstrating various built-in functions such as abs(), round(), rand(), max(), min(), strrev(), md5(), sha1(), is_string(), count(), and implode(). -->

</body>
</html>
