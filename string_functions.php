<?php
echo "<h1>String Functions</h1>";

// Task B2: String Source
$hardcodedString = "   Hello PHP World!   ";
$userInputUsername = " john_doe ";
$userInputEmail = "JohnDoe@example.com";
$compareStr1 = "apple";
$compareStr2 = "Apple";
$xssString = "<script>alert('XSS');</script>";
$sqlString = "John's Data";

echo "<h3>Basic String Functions</h3>";
echo "Length of string: " . strlen($hardcodedString) . "<br>";
echo "Word count: " . str_word_count($hardcodedString) . "<br>";
echo "Reverse string: " . strrev($hardcodedString) . "<br>";

echo "<h3>Case Conversion</h3>";
echo "Uppercase: " . strtoupper($userInputUsername) . "<br>";
echo "Lowercase: " . strtolower($userInputEmail) . "<br>";
echo "First letter uppercase: " . ucfirst(trim($userInputUsername)) . "<br>";
echo "Each word uppercase: " . ucwords(trim($userInputUsername)) . "<br>";

echo "<h3>Search & Replace</h3>";
echo "Position of 'PHP': " . strpos($hardcodedString, "PHP") . "<br>";
echo "Replace 'World': " . str_replace("World", "Universe", $hardcodedString) . "<br>";

echo "<h3>Substring & Trimming</h3>";
echo "Substring (0-5): " . substr(trim($hardcodedString), 0, 5) . "<br>";
echo "Trimmed: '" . trim($hardcodedString) . "'<br>";
echo "Left Trimmed: '" . ltrim($hardcodedString) . "'<br>";
echo "Right Trimmed: '" . rtrim($hardcodedString) . "'<br>";

echo "<h3>String Comparison</h3>";
echo "strcmp ('apple' vs 'Apple'): " . strcmp($compareStr1, $compareStr2) . "<br>";
echo "strcasecmp ('apple' vs 'Apple'): " . strcasecmp($compareStr1, $compareStr2) . "<br>";

echo "<h3>Special Characters & Security</h3>";
echo "htmlspecialchars: " . htmlspecialchars($xssString) . "<br>";
echo "addslashes: " . addslashes($sqlString) . "<br>";

?>
